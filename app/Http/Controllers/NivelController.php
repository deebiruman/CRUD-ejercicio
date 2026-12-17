<?php

namespace App\Http\Controllers;

use App\Http\Requests\NivelRequest;
use App\Models\Nivel;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class NivelController extends Controller
{
    /**
     * Display a listing of the levels.
     */
    public function index(): Response
    {
        $niveles = Nivel::query()
            ->withCount('empleados')
            ->orderBy('idnivel')
            ->paginate(10);

        return Inertia::render('Niveles/Index', [
            'niveles' => $niveles,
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
        Nivel::create($request->validated());

        return redirect()
            ->route('niveles.index')
            ->with('success', 'Nivel creado correctamente.');
    }

    /**
     * Display the specified level.
     */
    public function show(Nivel $nivel): Response
    {
        $nivel->load(['empleados.cargo']);

        return Inertia::render('Niveles/Show', [
            'nivel' => $nivel,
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
        $nivel->update($request->validated());

        return redirect()
            ->route('niveles.index')
            ->with('success', 'Nivel actualizado correctamente.');
    }

    /**
     * Remove the specified level from storage.
     */
    public function destroy(Nivel $nivel): RedirectResponse
    {
        if ($nivel->empleados()->withTrashed()->exists()) {
            return redirect()
                ->route('niveles.index')
                ->with('error', 'No se puede eliminar el nivel porque tiene empleados asociados.');
        }

        $nivel->delete();

        return redirect()
            ->route('niveles.index')
            ->with('success', 'Nivel eliminado correctamente.');
    }
}
