<?php

namespace App\Http\Controllers;

use App\Models\Hoodie;
use App\Models\HoodieOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\OrdersImport;
use App\Exports\OrdersTemplateExport;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        $query = HoodieOrder::with('hoodie')->orderBy('id', 'asc');

        // Search (ID, Name, Mobile)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%");
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Email Status Filter
        if ($request->filled('email_status')) {
            $query->where('email_status', $request->email_status);
        }

        // Has Email Filter
        if ($request->filled('has_email')) {
            if ($request->has_email === 'yes') {
                $query->whereNotNull('email')->where('email', '!=', '');
            } elseif ($request->has_email === 'no') {
                $query->where(function ($q) {
                    $q->whereNull('email')->orWhere('email', '');
                });
            }
        }

        // Size Filter
        if ($request->filled('size')) {
            $query->whereHas('hoodie', function ($q) use ($request) {
                $q->where('size', $request->size);
            });
        }

        // Color Filter
        if ($request->filled('color')) {
            $query->whereHas('hoodie', function ($q) use ($request) {
                $q->where('color', $request->color);
            });
        }

        $orders = $query->paginate(20)->withQueryString();

        // Filter Options
        $sizes = Hoodie::select('size')->distinct()->whereNotNull('size')->orderBy('size')->pluck('size');
        $colors = Hoodie::select('color')->distinct()->whereNotNull('color')->orderBy('color')->pluck('color');

        return view('orders.index', compact('orders', 'sizes', 'colors'));
    }

    public function create()
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        // Get unique sizes and colors for dropdowns
        $sizes = Hoodie::select('size')->distinct()->pluck('size');
        $colors = Hoodie::select('color')->distinct()->pluck('color');

        return view('orders.create', compact('sizes', 'colors'));
    }

    public function store(Request $request)
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'mobile_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'size' => 'required|string',
            'color' => 'required|string',
            'custom_size_length' => 'nullable|numeric',
            'custom_size_width' => 'nullable|numeric',
            'printed_name' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // Find or Create Hoodie (Inventory)
            $hoodie = Hoodie::firstOrCreate(
                ['color' => $request->color, 'size' => $request->size],
                ['stock_quantity' => 0]
            );

            HoodieOrder::create([
                'full_name' => $request->full_name,
                'mobile_number' => $request->mobile_number,
                'email' => $request->email,
                'hoodie_id' => $hoodie->id,
                'status' => 'PENDING',
                'custom_size_length' => $request->custom_size_length,
                'custom_size_width' => $request->custom_size_width,
                'printed_name' => $request->printed_name,
            ]);

            DB::commit();
            return redirect()->route('orders.index')->with('success', 'Order created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create order: ' . $e->getMessage())->withInput();
        }
    }

    public function import(Request $request)
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls',
        ]);

        try {
            Log::info('Starting Excel Import');
            $import = new OrdersImport;
            Excel::import($import, $request->file('file'));

            Log::info('Excel Import Finished');

            if ($import->failures()->isNotEmpty()) {
                $failures = $import->failures()->sortBy(function ($failure) {
                    return $failure->values()['full_name'] ?? '';
                });
                return back()->with('success', 'Orders processed with some skips.')->with('import_errors', $failures);
            }

            return back()->with('success', 'Orders imported successfully!');
        } catch (\Exception $e) {
            Log::error('Import Error: ' . $e->getMessage());
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new OrdersTemplateExport, 'orders_template.xlsx');
    }

    public function exportQrs()
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        $orders = HoodieOrder::with('hoodie')->get();

        $zipFileName = 'orders-qrs.zip';
        $zip = new \ZipArchive;
        $zipPath = storage_path('app/' . $zipFileName);

        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            foreach ($orders as $order) {
                $html = view('orders.qrs', compact('order'))->render();

                // Sanitize filename allowing Arabic characters
                // Remove illegal filename characters: \ / : * ? " < > |
                $cleanName = preg_replace('/[\\/:*?"<>|]/', '', $order->full_name);
                // Fallback to ID if name becomes empty or just whitespace
                if (trim($cleanName) === '') {
                    $cleanName = 'Order';
                }

                $filename = $cleanName . '_' . $order->id . '.html';
                $zip->addFromString($filename, $html);
            }
            $zip->close();
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    public function edit(HoodieOrder $order)
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        if ($order->status === 'DELIVERED') {
            // return redirect()->route('orders.index')->with('error', 'Cannot edit a delivered order.');
        }

        $sizes = Hoodie::select('size')->distinct()->pluck('size');
        $colors = Hoodie::select('color')->distinct()->pluck('color');

        return view('orders.edit', compact('order', 'sizes', 'colors'));
    }

    public function update(Request $request, HoodieOrder $order)
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        if ($order->status === 'DELIVERED') {
            return redirect()->route('orders.index')->with('error', 'Cannot update a delivered order.');
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'mobile_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'size' => 'required|string',
            'color' => 'required|string',
            'custom_size_length' => 'nullable|numeric',
            'custom_size_width' => 'nullable|numeric',
            'printed_name' => 'nullable|string|max:255',
            'payment_proof_url' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Find or Create Hoodie (Inventory) - Handle potential changes
            $hoodie = Hoodie::firstOrCreate(
                ['color' => $request->color, 'size' => $request->size],
                ['stock_quantity' => 0]
            );

            $order->update([
                'full_name' => $request->full_name,
                'mobile_number' => $request->mobile_number,
                'email' => $request->email,
                'hoodie_id' => $hoodie->id,
                'custom_size_length' => $request->custom_size_length,
                'custom_size_width' => $request->custom_size_width,
                'printed_name' => $request->printed_name,
                'payment_proof_url' => $request->payment_proof_url,
            ]);

            DB::commit();
            return redirect()->route('orders.index')->with('success', 'Order updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update order: ' . $e->getMessage())->withInput();
        }
    }
    public function showQr(HoodieOrder $order)
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        return view('orders.qrs', compact('order'));
    }
}
