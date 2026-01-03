<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UsuarioUpdateRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome_completo' => 'required|string|max:150',
            'email' => 'sometimes|email|max:150|unique:users,email',//Neste caso eu sou obrigado a mudar de email
            'password' => 'sometimes|string|min:6|max:255',//neste caso também sou obrigado a trocar a senha
            'telefone' => 'nullable|string|max:20',
        ];
    }
}
