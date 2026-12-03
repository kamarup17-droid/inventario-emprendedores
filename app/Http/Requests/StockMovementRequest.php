<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockMovementRequest extends FormRequest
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
            'product_id' => [
                'required',
                Rule :: exists ('products', 'id') -> where('active', true)
            ],

            'type' => ['required', Rule :: in (['entrada', 'salida', 'ajuste'])],
            'quantity' => [
                'required',
                'integer',
                
                // En un ajuste la cantidad es el stock contado, que puede ser 0
                $this->input('type') === 'ajuste' ? 'min:0' : 'min:1',
                
            ],
            'reason' => [
                'required_if:type,ajuste',
                'nullable',
                'string',
                'max:255',
            ],

        ];
    }
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'exists' => 'El :attribute seleccionado no es válido o está inactivo.',
            'in' => 'El :attribute seleccionado no es válido.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'min.numeric' => 'El campo :attribute debe ser mayor o igual a :min.',
            'max.string' => 'El campo :attribute no puede superar los :max caracteres.',
            'reason.required_if' => 'Debes indicar el motivo del ajuste.',
        ];
    }
    public function attributes(): array
    {
        return [
            'product_id' => 'producto',
            'type' => 'tipo de movimiento',
            'quantity' => 'cantidad',
            'reason' => 'motivo del ajuste',
        ];
    }
}
