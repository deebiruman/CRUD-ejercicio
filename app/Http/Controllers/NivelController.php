<?php

namespace App\Http\Controllers;

use App\Http\Requests\NivelRequest;
use App\Models\Nivel;
use App\Services\NivelService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class NivelController extends Controller
{
    public function __construct(private readonly NivelService $nivelService) {}

    /**
     * Display a listing of the levels.
     */
    public function index(): Response
    {
        return Inertia::render('Niveles/Index', [
            'niveles' => $this->nivelService->paginateWithEmployeeCount(),
        ]);
    }

    /**
     * Show the form for creating a new level.
     */
    public function create(): Response
    {
        return Inertia::render('Niveles/Create');
    }

    /**
     * Store a newly created level in storage.
     */
    public function store(NivelRequest $request): RedirectResponse
    {
        $this->nivelService->create($request->validated());

        return redirect()
            ->route('niveles.index')
            ->with('success', 'Nivel creado correctamente.');
    }

    /**
     * Display the specified level.
     */
    public function show(Nivel $nivel): Response
    {
        return Inertia::render('Niveles/Show', [
            'nivel' => $this->nivelService->loadDetails($nivel),
        ]);
    }

    /**
     * Show the form for editing the specified level.
     */
    public function edit(Nivel $nivel): Response
    {
        return Inertia::render('Niveles/Edit', [
            'nivel' => $nivel,
        ]);
    }

    /**
     * Update the specified level in storage.
     */
    public function update(NivelRequest $request, Nivel $nivel): RedirectResponse
    {
        $this->nivelService->update($nivel, $request->validated());

        return redirect()
            ->route('niveles.index')
            ->with('success', 'Nivel actualizado correctamente.');
    }

    /**
     * Remove the specified level from storage.
     */
    public function destroy(Nivel $nivel): RedirectResponse
    {
        if (! $this->nivelService->delete($nivel)) {
            return redirect()
                ->route('niveles.index')
                ->with('error', 'No se puede eliminar el nivel porque tiene empleados asociados.');
        }

        return redirect()
            ->route('niveles.index')
            ->with('success', 'Nivel eliminado correctamente.');
    }
}
