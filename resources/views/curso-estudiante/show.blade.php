@extends('layouts.app')

@section('template_title')
    {{ $cursoEstudiante->name ?? __('Show') . " " . __('Curso Estudiante') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Curso Estudiante</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('curso-estudiantes.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Estudiante:</strong>
                                    {{ $cursoEstudiante->Estudiante->nombre }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Curso :</strong>
                                    {{ $cursoEstudiante->Curso->nombre_curso }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
