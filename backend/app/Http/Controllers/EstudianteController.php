<?php
namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EstudianteController extends Controller
{
    public function index()
    {
        return response()->json(Estudiante::orderBy('id')->get(), 200);
    }

    public function show(int $id)
    {
        return response()->json(Estudiante::findOrFail($id), 200);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'cuenta' => ['required', 'regex:/^[0-9]{11}$/', 'unique:estudiantes,cuenta'],
            'nombre' => ['required', 'string', 'max:100'],
            'carrera' => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $estudiante = new Estudiante();
        $estudiante->cuenta = $datos['cuenta'];
        $estudiante->nombre = $datos['nombre'];
        $estudiante->carrera = $datos['carrera'];
        $estudiante->fecha_nacimiento = $datos['fecha_nacimiento'];
        $estudiante->save();

        return response()->json($estudiante, 201);
    }

    public function update(Request $request, int $id)
    {
        $estudiante = Estudiante::findOrFail($id);

        $datos = $request->validate([
            'cuenta' => ['required', 'regex:/^[0-9]{11}$/',
                Rule::unique('estudiantes', 'cuenta')->ignore($estudiante)],
            'nombre' => ['required', 'string', 'max:100'],
            'carrera' => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $estudiante->cuenta = $datos['cuenta'];
        $estudiante->nombre = $datos['nombre'];
        $estudiante->carrera = $datos['carrera'];
        $estudiante->fecha_nacimiento = $datos['fecha_nacimiento'];
        $estudiante->save();

        return response()->json($estudiante, 200);
    }

    public function destroy(int $id)
    {
        Estudiante::findOrFail($id)->delete();
        return response()->noContent();
    }
}