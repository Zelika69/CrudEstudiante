<?php

namespace App\Http\Controllers;

use App\Models\CursoEstudiante;
use App\Models\Curso;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\CursoEstudianteRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class CursoEstudianteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $cursoEstudiantes = CursoEstudiante::paginate();


        return view('curso-estudiante.index', compact('cursoEstudiantes'))
            ->with('i', ($request->input('page', 1) - 1) * $cursoEstudiantes->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $cursoEstudiante = new CursoEstudiante();
        $estudiantes = Estudiante::pluck('nombre','id');
        $cursos = Curso::pluck('nombre_curso','id');
        return view('curso-estudiante.create', compact('cursoEstudiante', 'estudiantes', 'cursos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CursoEstudianteRequest $request): RedirectResponse
    {
        CursoEstudiante::create($request->validated());

        return Redirect::route('curso-estudiante.index')
            ->with('success', 'El estudiante se inscribió correctamente al curso.');
    }


    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $cursoEstudiante = CursoEstudiante::find($id);

        return view('curso-estudiante.show', compact('cursoEstudiante'));
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit($id): View
{
    $cursoEstudiante = CursoEstudiante::find($id);
    $estudiantes = Estudiante::pluck('nombre','id');
    $cursos = Curso::pluck('nombre_curso','id');

    return view('curso-estudiante.edit', compact('cursoEstudiante', 'estudiantes', 'cursos'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(CursoEstudianteRequest $request, CursoEstudiante $cursoEstudiante): RedirectResponse
    {
        $cursoEstudiante->update($request->validated());

        return Redirect::route('curso-estudiantes.index')
            ->with('success', 'CursoEstudiante updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        CursoEstudiante::find($id)->delete();

        return Redirect::route('curso-estudiantes.index')
            ->with('success', 'CursoEstudiante deleted successfully');
    }
}
