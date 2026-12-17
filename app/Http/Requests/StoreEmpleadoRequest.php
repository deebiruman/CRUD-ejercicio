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
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'primer_apellido' => ['required', 'string', 'max:255'],
            'segundo_apellido' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', $this->emailUniqueRule()],
            'idcargo' => ['required', 'integer', 'exists:cargos,idcargo'],
            'idnivel' => ['required', 'integer', 'exists:niveles,idnivel'],
            'fecha_contraracion' => ['required', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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
