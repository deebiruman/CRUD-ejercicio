<?php

namespace App\Http\Controllers;

use App\Http\Requests\CargoRequest;
use App\Models\Cargo;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CargoController extends Controller
{
    /**
     * Display a listing of the roles.
     */
    public function index(): Response
    {
        $cargos = Cargo::query()
            ->withCount('empleados')
            ->orderBy('idcargo')
            ->paginate(10);

        return Inertia::render('Cargos/Index', [
            'cargos' => $cargos,
        ]);
    }

    /**
     * Show the form for creating a new role.
     */
    public function create(): Response
    {
        return Inertia::render('Cargos/Create');
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(CargoRequest $request): RedirectResponse
    {
        Cargo::create($request->validated());

        return redirect()
            ->route('cargos.index')
            ->with('success', 'Cargo creado correctamente.');
    }

    /**
     * Display the specified role.
     */
    public function show(Cargo $cargo): Response
    {
        $cargo->load(['empleados.nivel']);

        return Inertia::render('Cargos/Show', [
            'cargo' => $cargo,
        ]);
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Cargo $cargo): Response
    {
        return Inertia::render('Cargos/Edit', [
            'cargo' => $cargo,
        ]);
    }

    /**
     * Update the specified role in storage.
     */
    public function update(CargoRequest $request, Cargo $cargo): RedirectResponse
    {
        $cargo->update($request->validated());

        return redirect()
            ->route('cargos.index')
            ->with('success', 'Cargo actualizado correctamente.');
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Cargo $cargo): RedirectResponse
    {
        if ($cargo->empleados()->withTrashed()->exists()) {
            return redirect()
                ->route('cargos.index')
                ->with('error', 'No se puede eliminar el cargo porque tiene empleados asociados.');
        }

        $cargo->delete();

        return redirect()
            ->route('cargos.index')
            ->with('success', 'Cargo eliminado correctamente.');
    }
}
