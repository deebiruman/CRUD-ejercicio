<?php

namespace App\Http\Requests;

use App\Models\Empleado;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class UpdateEmpleadoRequest extends StoreEmpleadoRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'eliminar_foto' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Ignore the current employee record when validating email uniqueness.
     */
    protected function emailUniqueRule(): Unique
    {
        $empleado = $this->route('empleado');
        $empleadoId = $empleado instanceof Empleado ? $empleado->idempleado : $empleado;

        return Rule::unique('empleados', 'email')->ignore($empleadoId, 'idempleado');
    }
}
