<?php

namespace App\Http\Controllers;

use App\Models\Hoodie;
use App\Models\HoodieOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Response;

class OrderController extends Controller
{
    public function index()
    {
        if (!Gate::allows('admin')) {
            abort(403);
        }

        $orders = HoodieOrder::with('hoodie')->latest()->paginate(20);
        return view('orders.index', compact('orders'));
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
                'hoodie_id' => $hoodie->id,
                'status' => 'PENDING',
                // 'qr_token' => Str::uuid()->toString(), // Removed as per request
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
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getPathname(), 'r');
        $header = fgetcsv($handle); // Skip header

        DB::beginTransaction();
        try {
            $count = 0;
            while (($row = fgetcsv($handle)) !== false) {
                // Expected CSV: Name, Mobile, Color, Size, Length, Width, PrintedName
                if (count($row) < 4) continue;

                $data = [
                    'full_name' => $row[0],
                    'mobile_number' => $row[1],
                    'color' => $row[2],
                    'size' => $row[3],
                ];

                $hoodie = Hoodie::firstOrCreate(
                    ['color' => $data['color'], 'size' => $data['size']],
                    ['stock_quantity' => 0]
                );

                HoodieOrder::create([
                    'full_name' => $data['full_name'],
                    'mobile_number' => $data['mobile_number'],
                    'hoodie_id' => $hoodie->id,
                    'status' => 'PENDING',
                    // 'qr_token' => Str::uuid()->toString(), // Removed
                    'custom_size_length' => !empty($row[4]) ? $row[4] : null,
                    'custom_size_width' => !empty($row[5]) ? $row[5] : null,
                    'printed_name' => !empty($row[6]) ? $row[6] : null,
                ]);
                $count++;
            }

            DB::commit();
            fclose($handle);
            return back()->with('success', "$count orders imported successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\OrdersTemplateExport, 'orders_template.xlsx');
    }
}
