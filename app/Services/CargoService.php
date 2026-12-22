<?php

namespace App\Services;

use App\Models\Cargo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CargoService
{
    /**
     * Paginate roles with their active employee count.
     *
     * @return LengthAwarePaginator<int, Cargo>
     */
    public function paginateWithEmployeeCount(int $perPage = 10): LengthAwarePaginator
    {
        return Cargo::query()
            ->withCount('empleados')
            ->orderBy('idcargo')
            ->paginate($perPage);
    }

    /**
     * Retrieve all roles ordered for form select inputs.
     *
     * @return Collection<int, Cargo>
     */
    public function listForSelect(): Collection
    {
        return Cargo::query()
            ->orderBy('nombre_cargo')
            ->get();
    }

    /**
     * Create a new role record.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Cargo
    {
        return Cargo::create($data);
    }

    /**
     * Load related employees and their salary levels for a role.
     */
    public function loadDetails(Cargo $cargo): Cargo
    {
        return $cargo->load(['empleados.nivel']);
    }

    /**
     * Update an existing role record.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Cargo $cargo, array $data): Cargo
    {
        $cargo->update($data);

        return $cargo;
    }

    /**
     * Delete a role only if no employees (including soft-deleted) reference it.
     */
    public function delete(Cargo $cargo): bool
    {
        if ($cargo->empleados()->withTrashed()->exists()) {
            return false;
        }

        $cargo->delete();

        return true;
    }
}
