<?php

namespace App\Http\Requests;

use App\Models\Record;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:150',
                'regex:/^[a-zA-Z0-9\s\-_]+$/',
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'value' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999999',
            ],
            'status' => [
                'required',
                Rule::in(Record::STATUSES),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.regex' => 'Nama hanya boleh mengandung huruf, angka, spasi, tanda hubung, dan underscore.',
            'value.required' => 'Nilai wajib diisi.',
            'value.numeric' => 'Nilai harus berupa angka.',
            'value.min' => 'Nilai tidak boleh kurang dari 0.',
            'status.required' => 'Status wajib dipilih.',
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'status' => $this->input('status', 'active'),
        ]);
    }
}
