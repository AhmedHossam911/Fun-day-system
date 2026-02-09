<?php

namespace App\Http\Controllers;

use App\Models\Hoodie;
use App\Models\HoodieOrder;
use App\Models\DeliveryLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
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

    public function scan(Request $request)
    {
        $request->validate([
            'qr_token' => 'required|string',
        ]);

        // Decoded QR JSON should be { "id": "uuid", ... } or the token itself as UUID.
        // Assuming the QR contains the token directly or a JSON with token.
        // Implementing search by the unique qr_token column.

        $order = HoodieOrder::where('qr_token', $request->qr_token)->first();

        if (!$order) {
            return response()->json(['error' => 'Invalid QR Code.'], 404);
        }

        if ($order->status === 'DELIVERED') {
            return response()->json(['error' => 'Warning: This hoodie has already been delivered!', 'order' => $order], 400);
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

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getPathname(), 'r');
        $header = fgetcsv($handle); // Assuming first row is header

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle)) !== false) {
                // Expected CSV: Name, Mobile, Color, Size, ...

                $data = [
                    'full_name' => $row[0],
                    'mobile_number' => $row[1],
                    'color' => $row[2],
                    'size' => $row[3],
                ];

                // Find or Create Hoodie (Inventory)
                $hoodie = Hoodie::firstOrCreate(
                    ['color' => $data['color'], 'size' => $data['size']],
                    ['stock_quantity' => 0]
                );

                HoodieOrder::create([
                    'full_name' => $data['full_name'],
                    'mobile_number' => $data['mobile_number'],
                    'hoodie_id' => $hoodie->id,
                    'status' => 'PENDING',
                    'qr_token' => Str::uuid()->toString(),
                    'custom_size_length' => $row[4] ?? null,
                    'custom_size_width' => $row[5] ?? null,
                    'printed_name' => $row[6] ?? null,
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
}
