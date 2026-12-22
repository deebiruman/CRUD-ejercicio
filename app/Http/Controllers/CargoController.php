<?php

namespace App\Http\Controllers;

use App\Http\Requests\CargoRequest;
use App\Models\Cargo;
use App\Services\CargoService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CargoController extends Controller
{
    public function __construct(private readonly CargoService $cargoService) {}

    /**
     * Display a listing of the roles.
     */
    public function index(): Response
    {
        return Inertia::render('Cargos/Index', [
            'cargos' => $this->cargoService->paginateWithEmployeeCount(),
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
        $this->cargoService->create($request->validated());

        return redirect()
            ->route('cargos.index')
            ->with('success', 'Cargo creado correctamente.');
    }

    /**
     * Display the specified role.
     */
    public function show(Cargo $cargo): Response
    {
        return Inertia::render('Cargos/Show', [
            'cargo' => $this->cargoService->loadDetails($cargo),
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
        $this->cargoService->update($cargo, $request->validated());

        return redirect()
            ->route('cargos.index')
            ->with('success', 'Cargo actualizado correctamente.');
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Cargo $cargo): RedirectResponse
    {
        if (! $this->cargoService->delete($cargo)) {
            return redirect()
                ->route('cargos.index')
                ->with('error', 'No se puede eliminar el cargo porque tiene empleados asociados.');
        }

        return redirect()
            ->route('cargos.index')
            ->with('success', 'Cargo eliminado correctamente.');
    }
}
