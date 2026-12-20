<?php

namespace App\Http\Requests;

use App\Models\Cargo;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;

class CargoRequest extends FormRequest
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
        $cargo = $this->route('cargo');
        $cargoId = $cargo instanceof Cargo ? $cargo->idcargo : $cargo;

        return [
            'nombre_cargo' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\p{L}\s]+$/u',
                function (string $attribute, mixed $value, Closure $fail) use ($cargoId): void {
                    $exists = Cargo::query()
                        ->whereRaw('LOWER(nombre_cargo) = LOWER(?)', [(string) $value])
                        ->when($cargoId !== null, fn (Builder $query): Builder => $query->where('idcargo', '!=', $cargoId))
                        ->exists();

                    if ($exists) {
                        $fail('Este cargo ya está registrado.');
                    }
                },
            ],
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
            'nombre_cargo.regex' => 'El nombre del cargo solo puede contener letras y espacios.',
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
            'nombre_cargo' => 'nombre del cargo',
        ];
    }
}
