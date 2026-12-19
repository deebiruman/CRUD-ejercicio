<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmpleadoRequest;
use App\Http\Requests\UpdateEmpleadoRequest;
use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\Nivel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the employees (active or soft-deleted).
     */
    public function index(Request $request): Response
    {
        $showingTrashed = $request->boolean('trashed');
        $search = trim((string) $request->query('buscar', ''));

        $query = Empleado::query()->with(['cargo', 'nivel']);

        if ($showingTrashed) {
            $query->onlyTrashed();
        }

        if ($search !== '') {
            $operator = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $term = '%'.$search.'%';

            $query->where(function (Builder $searchQuery) use ($operator, $term): void {
                $searchQuery
                    ->whereAny(['nombre', 'primer_apellido', 'segundo_apellido'], $operator, $term)
                    ->orWhereRaw("CONCAT(nombre, ' ', primer_apellido, ' ', segundo_apellido) {$operator} ?", [$term])
                    ->orWhereHas('cargo', function (Builder $cargoQuery) use ($operator, $term): void {
                        $cargoQuery->where('nombre_cargo', $operator, $term);
                    });
            });
        }

        $empleados = $query
            ->orderBy('idempleado')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Empleados/Index', [
            'empleados' => $empleados,
            'showingTrashed' => $showingTrashed,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create(): Response
    {
        return Inertia::render('Empleados/Create', $this->formSelectOptions());
    }

    /**
     * Store a newly created employee in storage.
     */
    public function store(StoreEmpleadoRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('empleados', 'public');
        }

        Empleado::create($data);

        return redirect()
            ->route('empleados.index')
            ->with('success', 'Empleado registrado correctamente.');
    }

    /**
     * Display the specified employee.
     */
    public function show(Empleado $empleado): Response
    {
        $empleado->load(['cargo', 'nivel']);

        return Inertia::render('Empleados/Show', [
            'empleado' => $empleado,
        ]);
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(Empleado $empleado): Response
    {
        return Inertia::render('Empleados/Edit', [
            'empleado' => $empleado,
            ...$this->formSelectOptions(),
        ]);
    }

    /**
     * Update the specified employee in storage.
     */
    public function update(UpdateEmpleadoRequest $request, Empleado $empleado): RedirectResponse
    {
        $data = $request->validated();
        $removePhoto = $request->boolean('eliminar_foto');
        unset($data['eliminar_foto'], $data['foto']);

        if ($request->hasFile('foto')) {
            $this->deletePhotoIfExists($empleado->foto);
            $data['foto'] = $request->file('foto')->store('empleados', 'public');
        } elseif ($removePhoto) {
            $this->deletePhotoIfExists($empleado->foto);
            $data['foto'] = null;
        }

        $empleado->update($data);

        return redirect()
            ->route('empleados.index')
            ->with('success', 'Empleado actualizado correctamente.');
    }

    /**
     * Soft delete the specified employee.
     */
    public function destroy(Empleado $empleado): RedirectResponse
    {
        $empleado->delete();

        return redirect()
            ->route('empleados.index')
            ->with('success', 'Empleado enviado a la papelera.');
    }

    /**
     * Restore a soft-deleted employee.
     */
    public function restore(int $idempleado): RedirectResponse
    {
        $empleado = Empleado::onlyTrashed()->findOrFail($idempleado);
        $empleado->restore();

        return redirect()
            ->route('empleados.index', ['trashed' => 1])
            ->with('success', 'Empleado restaurado correctamente.');
    }

    /**
     * Permanently delete a soft-deleted employee and its stored photo.
     */
    public function forceDelete(int $idempleado): RedirectResponse
    {
        $empleado = Empleado::onlyTrashed()->findOrFail($idempleado);
        $this->deletePhotoIfExists($empleado->foto);
        $empleado->forceDelete();

        return redirect()
            ->route('empleados.index', ['trashed' => 1])
            ->with('success', 'Empleado eliminado permanentemente.');
    }

    /**
     * Retrieve select options shared by the employee create and edit views.
     *
     * @return array<string, mixed>
     */
    private function formSelectOptions(): array
    {
        return [
            'cargos' => Cargo::query()->orderBy('nombre_cargo')->get(),
            'niveles' => Nivel::query()->orderBy('idnivel')->get(),
        ];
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
