<?php

namespace App\Http\Controllers;

use App\Models\Logro;
use Illuminate\Http\Request;

class LogroController extends Controller
{
    public function index() {
        $logros = Logro::with('lenguaje')->get();
        return view('logros.index', compact('logros'));
    }

    public function create() {
        return view('logros.create');
    }

    public function store(Request $request) {
        Logro::create($request->all());
        return redirect()->route('logros.index');
    }

    public function edit(Logro $logro) {
        return view('logros.edit', compact('logro'));
    }

    public function update(Request $request, Logro $logro) {
        $logro->update($request->all());
        return redirect()->route('logros.index');
    }

    public function destroy(Logro $logro) {
        $logro->delete();
        return redirect()->route('logros.index');
    }
}