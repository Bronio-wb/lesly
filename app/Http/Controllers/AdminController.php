<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
// Si tienes modelos Curso, Leccion, Categoria, descomenta abajo:
// use App\Models\Curso;
// use App\Models\Leccion;
// use App\Models\Categoria;

class AdminController extends Controller
{
    // Dashboard principal (puedes dejarlo como home o resumen)
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // Gestión de usuarios
    public function usuarios()
    {
        $usuarios = Usuario::all();
        return view('admin.usuarios', compact('usuarios'));
    }

    // Estadísticas generales
    public function estadisticas()
    {
        // Ejemplo de estadísticas simples (ajusta según tu base)
        $stats = [
            'total' => Usuario::count(),
            'activos' => Usuario::where('estado', true)->count(),
            'admins' => Usuario::where('rol', 'admin')->count(),
            'devs' => Usuario::where('rol', 'desarrollador')->count(),
            'promedio_racha' => round(Usuario::avg('racha_activa'), 1),
            'chart_labels' => ['Python', 'JavaScript'], // Ejemplo, reemplaza por tus categorías reales
            'chart_data' => [2, 2], // Ejemplo, reemplaza por tus datos reales
        ];
        return view('admin.estadisticas', compact('stats'));
    }

    // CRUD de cursos
    // public function cursos() {
    //     $cursos = Curso::all();
    //     return view('admin.cursos', compact('cursos'));
    // }

    // CRUD de lecciones
    // public function lecciones() {
    //     $lecciones = Leccion::all();
    //     return view('admin.lecciones', compact('lecciones'));
    // }

    // CRUD de categorías
    // public function categorias() {
    //     $categorias = Categoria::all();
    //     return view('admin.categorias', compact('categorias'));
    // }
}