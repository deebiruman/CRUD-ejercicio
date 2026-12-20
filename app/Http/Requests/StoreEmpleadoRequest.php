<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class StoreEmpleadoRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $nameRules = ['required', 'string', 'max:255', 'regex:/^[\p{L}\s]+$/u'];

        return [
            'nombre' => $nameRules,
            'primer_apellido' => $nameRules,
            'segundo_apellido' => $nameRules,
            'email' => [
                'required',
                'string',
                'email:rfc',
                'regex:/^[^\s@]+@(?:[^\s@.]+\.)+[A-Za-z]{2,}$/',
                'max:255',
                $this->emailUniqueRule(),
            ],
            'idcargo' => ['required', 'integer', 'exists:cargos,idcargo'],
            'idnivel' => ['required', 'integer', 'exists:niveles,idnivel'],
            'fecha_contraracion' => ['required', 'date', 'before_or_equal:today'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.regex' => 'El nombre solo puede contener letras y espacios.',
            'primer_apellido.regex' => 'El primer apellido solo puede contener letras y espacios.',
            'segundo_apellido.regex' => 'El segundo apellido solo puede contener letras y espacios.',
            'email.regex' => 'El correo electrónico debe incluir un dominio válido (por ejemplo, usuario@dominio.com).',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'fecha_contraracion.before_or_equal' => 'La fecha de contratación no puede ser posterior a la fecha actual.',
            'foto.image' => 'El archivo debe ser una imagen válida.',
            'foto.mimes' => 'La foto debe ser de tipo JPG, PNG o WEBP.',
            'foto.max' => 'La foto no debe superar los 2 MB.',
            'foto.uploaded' => 'La foto no debe superar los 2 MB.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'primer_apellido' => 'primer apellido',
            'segundo_apellido' => 'segundo apellido',
            'email' => 'correo electrónico',
            'idcargo' => 'cargo',
            'idnivel' => 'nivel',
            'fecha_contraracion' => 'fecha de contratación',
            'foto' => 'foto',
        ];
    }

    /**
     * Build the uniqueness rule for the employee email.
     */
    protected function emailUniqueRule(): Unique
    {
        return Rule::unique('empleados', 'email');
    }
}
