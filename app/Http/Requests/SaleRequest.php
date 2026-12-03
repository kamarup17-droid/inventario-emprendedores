<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // El acceso ya lo controla el middleware de roles
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['nullable', 'string', 'max:150'],
            'payment_method' => ['required', Rule::in(['efectivo', 'transferencia', 'tarjeta'])],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where('active', true),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'in' => 'El :attribute seleccionado no es válido.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'exists' => 'El :attribute seleccionado no es válido o está inactivo.',
            'max.string' => 'El campo :attribute no puede superar los :max caracteres.',
            'min.numeric' => 'La :attribute debe ser al menos :min.',
            'items.required' => 'Agrega al menos un producto a la venta.',
            'items.min' => 'Agrega al menos un producto a la venta.',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name' => 'nombre del cliente',
            'payment_method' => 'método de pago',
            'items.*.product_id' => 'producto',
            'items.*.quantity' => 'cantidad',
        ];
    }
}