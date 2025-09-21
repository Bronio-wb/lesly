<?php

namespace App\Http\Controllers;

use App\Models\DesafioUsuario;
use Illuminate\Http\Request;

class DesafioUsuarioController extends Controller
{
    public function index() {
        $desafiosusuarios = DesafioUsuario::with(['usuario', 'desafio'])->get();
        return view('desafiosusuarios.index', compact('desafiosusuarios'));
    }

    public function create() {
        return view('desafiosusuarios.create');
    }

    public function store(Request $request) {
        DesafioUsuario::create($request->all());
        return redirect()->route('desafiosusuarios.index');
    }

    public function edit(DesafioUsuario $desafiosusuario) {
        return view('desafiosusuarios.edit', compact('desafiosusuario'));
    }

    public function update(Request $request, DesafioUsuario $desafiosusuario) {
        $desafiosusuario->update($request->all());
        return redirect()->route('desafiosusuarios.index');
    }

    public function destroy(DesafioUsuario $desafiosusuario) {
        $desafiosusuario->delete();
        return redirect()->route('desafiosusuarios.index');
    }
}