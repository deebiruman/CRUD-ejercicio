<?php

namespace App\Services;

use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\Nivel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EmpleadoService
{
    public function __construct(
        private readonly CargoService $cargoService,
        private readonly NivelService $nivelService,
    ) {}

    /**
     * Paginate employees filtered by trashed state and name/role search.
     *
     * @return LengthAwarePaginator<int, Empleado>
     */
    public function paginate(bool $showingTrashed = false, string $search = '', int $perPage = 10): LengthAwarePaginator
    {
        $query = Empleado::query()->with(['cargo', 'nivel']);

        if ($showingTrashed) {
            $query->onlyTrashed();
        }

        $trimmedSearch = trim($search);

        if ($trimmedSearch !== '') {
            $operator = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $term = '%'.$trimmedSearch.'%';

            $query->where(function (Builder $searchQuery) use ($operator, $term): void {
                $searchQuery
                    ->whereAny(['nombre', 'primer_apellido', 'segundo_apellido'], $operator, $term)
                    ->orWhereRaw("CONCAT(nombre, ' ', primer_apellido, ' ', segundo_apellido) {$operator} ?", [$term])
                    ->orWhereHas('cargo', function (Builder $cargoQuery) use ($operator, $term): void {
                        $cargoQuery->where('nombre_cargo', $operator, $term);
                    });
            });
        }

        return $query
            ->orderBy('idempleado')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Retrieve select options shared by employee create and edit forms.
     *
     * @return array{cargos: Collection<int, Cargo>, niveles: Collection<int, Nivel>}
     */
    public function formSelectOptions(): array
    {
        return [
            'cargos' => $this->cargoService->listForSelect(),
            'niveles' => $this->nivelService->listForSelect(),
        ];
    }

    /**
     * Create a new employee record and store an optional photo.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?UploadedFile $photo = null): Empleado
    {
        if ($photo !== null) {
            $data['foto'] = $photo->store('empleados', 'public');
        }

        return Empleado::create($data);
    }

    /**
     * Load role and level relations for an employee.
     */
    public function loadDetails(Empleado $empleado): Empleado
    {
        return $empleado->load(['cargo', 'nivel']);
    }

    /**
     * Update an existing employee record and manage photo replacement or removal.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(
        Empleado $empleado,
        array $data,
        ?UploadedFile $photo = null,
        bool $removePhoto = false,
    ): Empleado {
        unset($data['eliminar_foto'], $data['foto']);

        if ($photo !== null) {
            $this->deletePhotoIfExists($empleado->foto);
            $data['foto'] = $photo->store('empleados', 'public');
        } elseif ($removePhoto) {
            $this->deletePhotoIfExists($empleado->foto);
            $data['foto'] = null;
        }

        $empleado->update($data);

        return $empleado;
    }

    /**
     * Soft delete the specified employee.
     */
    public function softDelete(Empleado $empleado): void
    {
        $empleado->delete();
    }

    /**
     * Restore a soft-deleted employee.
     */
    public function restore(int $idempleado): Empleado
    {
        $empleado = Empleado::onlyTrashed()->findOrFail($idempleado);
        $empleado->restore();

        return $empleado;
    }

    /**
     * Permanently delete a soft-deleted employee and its stored photo.
     */
    public function forceDelete(int $idempleado): void
    {
        $empleado = Empleado::onlyTrashed()->findOrFail($idempleado);
        $this->deletePhotoIfExists($empleado->foto);
        $empleado->forceDelete();
    }

    /**
     * Delete an employee photo from the public disk if it exists.
     */
    private function deletePhotoIfExists(?string $photoPath): void
    {
        if ($photoPath !== null && Storage::disk('public')->exists($photoPath)) {
            Storage::disk('public')->delete($photoPath);
        }
    }
}
