<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use App\Http\Requests\NotaRequest;

class NotaController extends Controller
{
    public function index()
    {
        $notas = Nota::orderBy('fijado', 'desc')
                     ->orderBy('created_at', 'desc')
                     ->get();
        return view('notas.index', compact('notas'));
    }

    public function create()
    {
        return view('notas.create');
    }

    public function store(NotaRequest $request)
    {
        $data = $request->validated();
        $data['fijado'] = $request->has('fijado');
        Nota::create($data);
        return redirect()->route('notas.index')->with('success', 'Nota creada correctamente.');
    }

    public function show(Nota $nota)
    {
        return view('notas.show', compact('nota'));
    }

    public function edit(Nota $nota)
    {
        return view('notas.edit', compact('nota'));
    }

    public function update(NotaRequest $request, Nota $nota)
    {
        $data = $request->validated();
        $data['fijado'] = $request->has('fijado');
        $nota->update($data);
        return redirect()->route('notas.index')->with('success', 'Nota actualizada.');
    }

    public function destroy(Nota $nota)
    {
        $nota->delete();
        return redirect()->route('notas.index')->with('success', 'Nota eliminada.');
    }
}