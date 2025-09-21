<?php

namespace App\Http\Controllers;

use App\Models\Lenguaje;
use Illuminate\Http\Request;

class LenguajeController extends Controller
{
    public function index() {
        $lenguajes = Lenguaje::all();
        return view('lenguajes.index', compact('lenguajes'));
    }

    public function create() {
        return view('lenguajes.create');
    }

    public function store(Request $request) {
        Lenguaje::create($request->all());
        return redirect()->route('lenguajes.index');
    }

    public function edit(Lenguaje $lenguaje) {
        return view('lenguajes.edit', compact('lenguaje'));
    }

    public function update(Request $request, Lenguaje $lenguaje) {
        $lenguaje->update($request->all());
        return redirect()->route('lenguajes.index');
    }

    public function destroy(Lenguaje $lenguaje) {
        $lenguaje->delete();
        return redirect()->route('lenguajes.index');
    }
}