<div class="row padding-1 p-1">
    <div class="col-md-12">

        {{-- Campo Estudiante --}}
        <div class="form-group mb-2 mb20">
            <label for="estudiante_id" class="form-label">{{ __('Estudiante') }}</label>
            <select name="estudiante_id"
                    class="form-control @error('estudiante_id') is-invalid @enderror"
                    id="estudiante_id">
                <option value="">Selecciona un estudiante</option>
                @foreach($estudiantes as $key => $estudiante)
                    @if(is_object($estudiante))
                        @php
                            $est_id = $estudiante->id;
                            $est_nombre = $estudiante->nombre;
                        @endphp
                    @else
                        @php
                            $est_id = $key;
                            $est_nombre = $estudiante;
                        @endphp
                    @endif
                    <option value="{{ $est_id }}" {{ old('estudiante_id', $cursoEstudiante?->estudiante_id) == $est_id ? 'selected' : '' }}>
                        {{ $est_nombre }}
                    </option>
                @endforeach
            </select>

            {{-- Mensaje de error --}}
            @error('estudiante_id')
                <div class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                </div>
            @enderror
        </div>

        {{-- Campo Curso --}}
        <div class="form-group mb-2 mb20">
            <label for="curso_id" class="form-label">{{ __('Curso') }}</label>
            <select name="curso_id"
                    class="form-control @error('curso_id') is-invalid @enderror"
                    id="curso_id">
                <option value="">Selecciona un curso</option>
                @foreach($cursos as $key => $curso)
                    @if(is_object($curso))
                        @php
                            $curso_id = $curso->id;
                            $curso_nombre = $curso->nombre_curso ?? $curso->nombre ?? '';
                        @endphp
                    @else
                        @php
                            $curso_id = $key;
                            $curso_nombre = $curso;
                        @endphp
                    @endif
                    <option value="{{ $curso_id }}" {{ old('curso_id', $cursoEstudiante?->curso_id) == $curso_id ? 'selected' : '' }}>
                        {{ $curso_nombre }}
                    </option>
                @endforeach
            </select>

            {{-- Mensaje de error --}}
            @error('curso_id')
                <div class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                </div>
            @enderror
        </div>

    </div>

    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Guardar') }}</button>
    </div>
</div>
