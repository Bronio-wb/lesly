<?php

namespace App\Http\Controllers;

use App\Models\ProgresoUsuario;
use Illuminate\Http\Request;

class ProgresoUsuarioController extends Controller
{
    public function index() {
    $progresos = \App\Models\ProgresoUsuario::with('leccion')->get();
    return view('progresousuarios.index', compact('progresos'));
    }
    public function create() {
        return view('progresousuarios.create');
    }

    public function store(Request $request) {
        ProgresoUsuario::create($request->all());
        return redirect()->route('progresousuarios.index');
    }

    public function edit(ProgresoUsuario $progresousuario) {
        return view('progresousuarios.edit', compact('progresousuario'));
    }

    public function update(Request $request, ProgresoUsuario $progresousuario) {
        $progresousuario->update($request->all());
        return redirect()->route('progresousuarios.index');
    }

    public function destroy(ProgresoUsuario $progresousuario) {
        $progresousuario->delete();
        return redirect()->route('progresousuarios.index');
    }
}