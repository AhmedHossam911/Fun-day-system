<?php

namespace App\Http\Controllers;

use App\Models\Hoodie;
use App\Models\HoodieOrder;
use App\Models\DeliveryLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class HoodieController extends Controller
{
    public function index()
    {
        // Dashboard Stats
        $stats = [
            'total_orders' => HoodieOrder::count(),
            'delivered' => HoodieOrder::where('status', 'DELIVERED')->count(),
            'pending' => HoodieOrder::where('status', 'PENDING')->count(),
        ];

        // Inventory by Size/Color
        $inventory = Hoodie::select('size', 'color', 'stock_quantity')
            ->get()
            ->groupBy('size');

        // Recent Logs
        $logs = DeliveryLog::with(['order', 'user'])->latest()->take(10)->get();

        return view('hoodie.dashboard', compact('stats', 'inventory', 'logs'));
    }

    public function scanView()
    {
        return view('hoodie.scan');
    }

    public function scan(Request $request)
    {
        $request->validate([
            'id' => 'required', // Can be ID, Token (id|name), Name, or Mobile
        ]);

        $input = trim($request->id);
        $order = null;

        // 1. Try to parse as Token (ID|Name) or (Name - ID)
        if (str_contains($input, '|')) {
            // New Format: id|name
            $parts = explode('|', $input);
            $possibleId = $parts[0];
            if (is_numeric($possibleId)) {
                $order = HoodieOrder::find($possibleId);
            }
        } elseif (str_contains($input, ' - ')) {
            // Old Format: Name - ID
            $parts = explode(' - ', $input);
            $possibleId = end($parts);
            if (is_numeric($possibleId)) {
                $order = HoodieOrder::find($possibleId);
            }
        } elseif (is_numeric($input)) {
            // 2. Try as direct Order ID
            $order = HoodieOrder::find($input);
        }

        // 3. Fallback: Search by Name or Mobile
        if (!$order) {
            $orders = HoodieOrder::where('full_name', 'LIKE', "%{$input}%")
                ->orWhere('mobile_number', 'LIKE', "%{$input}%")
                ->get();

            if ($orders->count() > 1) {
                // Return list of matches for the user to select
                return response()->json([
                    'success' => true,
                    'multiple' => true,
                    'matches' => $orders->load('hoodie')
                ]);
            }

            $order = $orders->first();
        }

        if (!$order) {
            return response()->json(['error' => 'Order not found for input: ' . $input], 404);
        }

        if ($order->hoodie && $order->hoodie->stock_quantity <= 0) {
            return response()->json(['error' => 'No Stock Available!', 'order' => $order], 400);
        }

        if ($order->status === 'DELIVERED') {
            return response()->json(['error' => 'Warning: Order #' . $order->id . ' (' . $order->full_name . ') has ALREADY been delivered!', 'order' => $order->load('hoodie')], 400);
        }

        // Return order details for confirmation
        return response()->json([
            'success' => true,
            'order' => $order->load('hoodie'),
        ]);
    }

    public function deliver(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:hoodie_orders,id',
        ]);

        $order = HoodieOrder::with('hoodie')->findOrFail($request->order_id);

        if ($order->status === 'DELIVERED') {
            return response()->json(['error' => 'Already delivered.'], 400);
        }

        // Check Stock
        if ($order->hoodie->stock_quantity <= 0) {
            return response()->json(['error' => 'Out of stock for this item!'], 400);
        }

        // Transaction for atomicity
        DB::beginTransaction();
        try {
            // Deduct Stock
            $order->hoodie->decrement('stock_quantity');

            // Update Order
            $order->update([
                'status' => 'DELIVERED',
                'delivered_at' => now(),
                'delivered_by' => Auth::id(),
            ]);

            // Log Delivery
            DeliveryLog::create([
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'action' => 'DELIVERED',
                'ip_address' => $request->ip(),
                'device_info' => $request->userAgent(),
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Delivery confirmed!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'System Error: ' . $e->getMessage()], 500);
        }
    }

    public function undo(Request $request)
    {
        if (!Gate::allows('admin')) {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }

        $request->validate([
            'order_id' => 'required|exists:hoodie_orders,id',
        ]);

        $order = HoodieOrder::with('hoodie')->findOrFail($request->order_id);

        if ($order->status !== 'DELIVERED') {
            return response()->json(['error' => 'Order is not delivered.'], 400);
        }

        DB::beginTransaction();
        try {
            // Restore Stock
            $order->hoodie->increment('stock_quantity');

            // Update Order
            $order->update([
                'status' => 'PENDING',
                'delivered_at' => null,
                'delivered_by' => null,
            ]);

            // Log Undo
            DeliveryLog::create([
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'action' => 'UNDO_DELIVERY',
                'ip_address' => $request->ip(),
                'device_info' => $request->userAgent(),
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Delivery access undone!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'System Error: ' . $e->getMessage()], 500);
        }
    }

    public function import(Request $request)
    {
        if (!Gate::allows('admin')) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getPathname(), 'r');
        $header = fgetcsv($handle); // Assuming first row is header

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle)) !== false) {
                // Expected CSV: Name, Mobile, Email, Color, Size, ...
                // Re-mapped based on user confirmation that email is available
                // Let's assume Email is the 3rd column (index 2)

                $data = [
                    'full_name' => $row[0],
                    'mobile_number' => $row[1],
                    'email' => !empty($row[2]) ? $row[2] : null, // Added Email
                    'color' => $row[3],
                    'size' => $row[4],
                ];

                // Find or Create Hoodie (Inventory)
                $hoodie = Hoodie::firstOrCreate(
                    ['color' => $data['color'], 'size' => $data['size']],
                    ['stock_quantity' => 0]
                );

                HoodieOrder::create([
                    'full_name' => $data['full_name'],
                    'mobile_number' => $data['mobile_number'],
                    'email' => $data['email'],
                    'hoodie_id' => $hoodie->id,
                    'status' => 'PENDING',
                    'qr_token' => Str::uuid()->toString(),
                    'custom_size_length' => $row[5] ?? null,
                    'custom_size_width' => $row[6] ?? null,
                    'printed_name' => $row[7] ?? null,
                ]);
            }

            DB::commit();
            fclose($handle);
            return back()->with('success', 'Orders imported successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    public function emailView()
    {
        if (!Gate::allows('admin')) {
            abort(403, 'Unauthorized action.');
        }

        $customers = HoodieOrder::select('id', 'full_name', 'mobile_number', 'email')
            ->whereNotNull('email')
            ->orderBy('full_name')
            ->get();

        return view('orders.email_form', compact('customers'));
    }

    public function sendEmail(Request $request)
    {
        if (!Gate::allows('admin')) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'recipient_type' => 'required|in:all,specific',
            'order_id' => 'required_if:recipient_type,specific|nullable|exists:hoodie_orders,id',
        ]);

        $count = 0;

        if ($request->recipient_type === 'specific') {
            $order = HoodieOrder::findOrFail($request->order_id);
            if ($order->email && filter_var($order->email, FILTER_VALIDATE_EMAIL)) {
                \App\Jobs\SendOrderAnnouncementJob::dispatch($order->email, $request->subject, $request->content, $order);
                $count = 1;
            } else {
                return back()->with('error', "Selected customer does not have a valid email.");
            }
        } else {
            // Send to ALL
            $orders = HoodieOrder::whereNotNull('email')->get();
            foreach ($orders as $order) {
                if (filter_var($order->email, FILTER_VALIDATE_EMAIL)) {
                    \App\Jobs\SendOrderAnnouncementJob::dispatch($order->email, $request->subject, $request->content, $order);
                    $count++;
                }
            }
        }

        return back()->with('success', "Email dispatch started for $count recipient(s)!");
    }
}
