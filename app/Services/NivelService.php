<?php

namespace App\Services;

use App\Models\Nivel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class NivelService
{
    /**
     * Paginate levels with their active employee count.
     *
     * @return LengthAwarePaginator<int, Nivel>
     */
    public function paginateWithEmployeeCount(int $perPage = 10): LengthAwarePaginator
    {
        return Nivel::query()
            ->withCount('empleados')
            ->orderBy('idnivel')
            ->paginate($perPage);
    }

    /**
     * Retrieve all levels ordered for form select inputs.
     *
     * @return Collection<int, Nivel>
     */
    public function listForSelect(): Collection
    {
        return Nivel::query()
            ->orderBy('idnivel')
            ->get();
    }

    /**
     * Create a new level record.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Nivel
    {
        return Nivel::create($data);
    }

    /**
     * Load related employees and their roles for a level.
     */
    public function loadDetails(Nivel $nivel): Nivel
    {
        return $nivel->load(['empleados.cargo']);
    }

    /**
     * Update an existing level record.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Nivel $nivel, array $data): Nivel
    {
        $nivel->update($data);

        return $nivel;
    }

    /**
     * Delete a level only if no employees (including soft-deleted) reference it.
     */
    public function delete(Nivel $nivel): bool
    {
        if ($nivel->empleados()->withTrashed()->exists()) {
            return false;
        }

        $nivel->delete();

        return true;
    }
}
