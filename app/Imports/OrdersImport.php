<?php

namespace App\Imports;

use App\Models\Hoodie;
use App\Models\HoodieOrder;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Validators\Failure;

class OrdersImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Expected columns: full_name, mobile_number, color, size, custom_length, custom_width, printed_name
        // Maatwebsite sanitizes headers to snake_case automatically.

        \Illuminate\Support\Facades\Log::info('Import Row:', $row);

        $hoodie = Hoodie::firstOrCreate(
            ['color' => $row['color'], 'size' => $row['size']],
            ['stock_quantity' => 0]
        );

        return new HoodieOrder([
            'full_name' => $row['full_name'],
            'mobile_number' => $row['mobile_number'],
            'email' => $row['email'] ?? null,
            'hoodie_id' => $hoodie->id,
            'status' => 'PENDING',
            'custom_size_length' => $row['custom_length'] ?? null,
            'custom_size_width' => $row['custom_width'] ?? null,
            'printed_name' => $row['printed_name'] ?? null,
            'payment_proof_url' => $row['payment_link'] ?? $row['drive_link'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'full_name' => 'required',
            'mobile_number' => 'required',
            'email' => 'nullable|email',
            'color' => 'required',
            'size' => 'required',
            'payment_link' => 'nullable|url',
        ];
    }
}
