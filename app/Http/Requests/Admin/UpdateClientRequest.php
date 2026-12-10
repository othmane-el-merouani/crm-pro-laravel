<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clientId = $this->route('client')->user_id;

        return [
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $clientId,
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
