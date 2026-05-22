<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SalaryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'employee_id'               => 'required|exists:employees,id',
            'gaji_pokok'                => 'required|numeric|min:0',
            'tunjangan_makan'            => 'nullable|numeric|min:0',
            'tunjangan_transportasi'    => 'nullable|numeric|min:0',
            'potongan'                  => 'nullable|numeric|min:0',
            'gaji_bersih'               => 'required|numeric|min:0',
            'bulan'                     => 'required|integer|min:1|max:12',
            'tahun'                     => 'required|integer|min:2020|max:2030'
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required'  => 'Employee wajib ada',
            'gaji_pokok.required'   => 'Gaji pokok wajib ada',
            'gaji_pokok.numeric'    => 'Gaji pokok wajib numeric',
            'gaji_bersih.required'  => 'Gaji bersih wajib ada',
            'gaji_bersih.numeric'   => 'Gaji bersih wajib numeric',
            'bulan.required'        => 'Bulan wajib diisi',
            'bulan.integer'         => 'Bulan wajib angka',
            'tahun.required'        => 'Tahun wajib diisi',
            'tahun.integer'         => 'Tahun wajib angka',
        ];
    }
}
