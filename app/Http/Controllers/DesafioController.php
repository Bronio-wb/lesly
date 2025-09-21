<?php

namespace App\Http\Controllers;

use App\Models\Desafio;
use Illuminate\Http\Request;

class DesafioController extends Controller
{
    public function index() {
    $desafios = \App\Models\Desafio::with(['curso', 'lenguaje'])->get();
    return view('desafios.index', compact('desafios'));
    }

    public function create() {
        return view('desafios.create');
    }

    public function store(Request $request) {
        Desafio::create($request->all());
        return redirect()->route('desafios.index');
    }

    public function edit(Desafio $desafio) {
        return view('desafios.edit', compact('desafio'));
    }

    public function update(Request $request, Desafio $desafio) {
        $desafio->update($request->all());
        return redirect()->route('desafios.index');
    }

    public function destroy(Desafio $desafio) {
        $desafio->delete();
        return redirect()->route('desafios.index');
    }
}