<?php

namespace App\Http\Controllers;

use App\Models\Leccion;
use Illuminate\Http\Request;

class LeccionController extends Controller
{   // app/Http/Controllers/LeccionController.php

    public function index() {
    $lecciones = \App\Models\Leccion::with('curso')->get();
    return view('lecciones.index', compact('lecciones'));
    }
    

    public function create() {
        return view('lecciones.create');
    }

    public function store(Request $request) {
        Leccion::create($request->all());
        return redirect()->route('lecciones.index');
    }

    public function edit(Leccion $leccione) {
        return view('lecciones.edit', compact('leccione'));
    }

    public function update(Request $request, Leccion $leccione) {
        $leccione->update($request->all());
        return redirect()->route('lecciones.index');
    }

    public function destroy(Leccion $leccione) {
        $leccione->delete();
        return redirect()->route('lecciones.index');
    }


}