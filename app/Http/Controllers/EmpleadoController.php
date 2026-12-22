<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmpleadoRequest;
use App\Http\Requests\UpdateEmpleadoRequest;
use App\Models\Empleado;
use App\Services\EmpleadoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EmpleadoController extends Controller
{
    public function __construct(private readonly EmpleadoService $empleadoService) {}

    /**
     * Display a listing of the employees (active or soft-deleted).
     */
    public function index(Request $request): Response
    {
        $showingTrashed = $request->boolean('trashed');
        $search = trim((string) $request->query('buscar', ''));

        return Inertia::render('Empleados/Index', [
            'empleados' => $this->empleadoService->paginate($showingTrashed, $search),
            'showingTrashed' => $showingTrashed,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create(): Response
    {
        return Inertia::render('Empleados/Create', $this->empleadoService->formSelectOptions());
    }

    /**
     * Store a newly created employee in storage.
     */
    public function store(StoreEmpleadoRequest $request): RedirectResponse
    {
        $this->empleadoService->create($request->validated(), $request->file('foto'));

        return redirect()
            ->route('empleados.index')
            ->with('success', 'Empleado registrado correctamente.');
    }

    /**
     * Display the specified employee.
     */
    public function show(Empleado $empleado): Response
    {
        return Inertia::render('Empleados/Show', [
            'empleado' => $this->empleadoService->loadDetails($empleado),
        ]);
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(Empleado $empleado): Response
    {
        return Inertia::render('Empleados/Edit', [
            'empleado' => $empleado,
            ...$this->empleadoService->formSelectOptions(),
        ]);
    }

    /**
     * Update the specified employee in storage.
     */
    public function update(UpdateEmpleadoRequest $request, Empleado $empleado): RedirectResponse
    {
        $this->empleadoService->update(
            $empleado,
            $request->validated(),
            $request->file('foto'),
            $request->boolean('eliminar_foto'),
        );

        return redirect()
            ->route('empleados.index')
            ->with('success', 'Empleado actualizado correctamente.');
    }

    /**
     * Soft delete the specified employee.
     */
    public function destroy(Empleado $empleado): RedirectResponse
    {
        $this->empleadoService->softDelete($empleado);

        return redirect()
            ->route('empleados.index')
            ->with('success', 'Empleado enviado a la papelera.');
    }

    /**
     * Restore a soft-deleted employee.
     */
    public function restore(int $idempleado): RedirectResponse
    {
        $this->empleadoService->restore($idempleado);

        return redirect()
            ->route('empleados.index', ['trashed' => 1])
            ->with('success', 'Empleado restaurado correctamente.');
    }

    /**
     * Permanently delete a soft-deleted employee and its stored photo.
     */
    public function forceDelete(int $idempleado): RedirectResponse
    {
        $this->empleadoService->forceDelete($idempleado);

        return redirect()
            ->route('empleados.index', ['trashed' => 1])
            ->with('success', 'Empleado eliminado permanentemente.');
    }
}
