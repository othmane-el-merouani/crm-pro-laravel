<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users',
            'password'    => 'required|min:6',
            'phone'       => 'nullable|string|max:20',
            'company'     => 'nullable|string|max:255',
            'notes'       => 'nullable|string',
            'pays'        => 'nullable|string|max:100',
            'ville'       => 'nullable|string|max:100',
            'quartier'    => 'nullable|string|max:100',
            'rue'         => 'nullable|string|max:255',
            'code_postal' => 'nullable|string|max:20',
        ];
    }
}
