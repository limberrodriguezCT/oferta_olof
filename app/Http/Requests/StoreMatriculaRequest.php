<?php

namespace App\Http\Requests;

use App\Models\Carrera;
use App\Models\Matricula;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreMatriculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $turno = $this->filled('turno') ? mb_strtoupper(trim((string) $this->input('turno')), 'UTF-8') : null;
        $becado = $this->boolean('becado_anteriormente');
        $trabaja = $this->boolean('trabaja_actualmente');
        $internado = $turno === 'DIURNO' ? $this->boolean('internado') : false;

        $normalizarTexto = fn (string $campo): ?string => $this->filled($campo)
            ? mb_strtoupper(trim((string) $this->input($campo)), 'UTF-8')
            : null;

        $this->merge([
            'turno' => $turno,
            'becado_anteriormente' => $becado,
            'trabaja_actualmente' => $trabaja,
            'internado' => $internado,
            'municipio_nacimiento' => $normalizarTexto('municipio_nacimiento'),
            'departamento_domicilio' => $normalizarTexto('departamento_domicilio'),
            'municipio_domicilio' => $normalizarTexto('municipio_domicilio'),
            'empresa' => $trabaja ? $normalizarTexto('empresa') : null,
            'cargo' => $trabaja ? $normalizarTexto('cargo') : null,
            'departamento_trabajo' => $trabaja ? $normalizarTexto('departamento_trabajo') : null,
            'municipio_trabajo' => $trabaja ? $normalizarTexto('municipio_trabajo') : null,
            'direccion_trabajo' => $trabaja ? $normalizarTexto('direccion_trabajo') : null,
            'telefono_trabajo' => ($trabaja and $this->filled('telefono_trabajo')) ? trim((string) $this->input('telefono_trabajo')) : null,
            'departamento_curso' => $normalizarTexto('departamento_curso'),
            'municipio_curso' => $normalizarTexto('municipio_curso'),
        ]);
    }

    public function rules(): array
    {
        $departamentos = array_keys(Matricula::DEPARTAMENTOS_MUNICIPIOS);
        $municipios = Matricula::todosLosMunicipios();

        return [
            'carrera_id' => ['required', 'integer', 'exists:carreras,id'],
            'turno' => ['required', 'string', 'in:DIURNO,SABATINO'],
            'internado' => ['nullable', 'boolean'],
            'primer_nombre' => ['required', 'string', 'max:100'],
            'segundo_nombre' => ['nullable', 'string', 'max:100'],
            'primer_apellido' => ['required', 'string', 'max:100'],
            'segundo_apellido' => ['nullable', 'string', 'max:100'],
            'documento_identidad' => ['nullable', 'string', 'max:50'],
            'nacionalidad' => ['nullable', 'string', 'max:100'],
            'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:today'],
            'sexo' => ['nullable', 'string', 'max:30'],
            'estado_civil' => ['nullable', 'string', 'max:50'],
            'municipio_nacimiento' => ['nullable', 'string', Rule::in($municipios)],
            'etnia' => ['nullable', 'string', 'max:100'],
            'departamento_domicilio' => ['nullable', 'string', Rule::in($departamentos)],
            'municipio_domicilio' => ['nullable', 'string', Rule::in($municipios)],
            'direccion_domicilio' => ['nullable', 'string', 'max:255'],
            'area' => ['nullable', 'string', 'max:50'],
            'comunidad' => ['nullable', 'string', 'max:120'],
            'telefono_celular' => ['required', 'string', 'max:30'],
            'telefono_domiciliar' => ['nullable', 'string', 'max:30'],
            'personas_hogar' => ['nullable', 'integer', 'min:1', 'max:50'],
            'correo' => ['nullable', 'email', 'max:150'],
            'profesion_oficio' => ['nullable', 'string', 'max:120'],
            'nivel_academico' => ['nullable', 'string', 'max:120'],
            'anio_egreso_bachillerato' => ['nullable', 'integer', 'min:1950', 'max:2030'],
            'modalidad_bachillerato' => ['nullable', 'string', 'max:100'],
            'idiomas' => ['nullable', 'string', 'max:120'],
            'discapacidad' => ['nullable', 'string', 'max:120'],
            'tipo_sangre' => ['nullable', 'string', 'max:20'],
            'becado_anteriormente' => ['nullable', 'boolean'],
            'trabaja_actualmente' => ['nullable', 'boolean'],
            'empresa' => ['nullable', 'required_if:trabaja_actualmente,true,1', 'string', 'max:150'],
            'departamento_trabajo' => ['nullable', 'string', Rule::in($departamentos)],
            'municipio_trabajo' => ['nullable', 'string', Rule::in($municipios)],
            'direccion_trabajo' => ['nullable', 'string', 'max:255'],
            'telefono_trabajo' => ['nullable', 'string', 'max:30'],
            'cargo' => ['nullable', 'string', 'max:120'],
            'emergencia_nombre' => ['nullable', 'string', 'max:150'],
            'emergencia_parentesco' => ['nullable', 'string', 'max:80'],
            'emergencia_direccion' => ['nullable', 'string', 'max:255'],
            'emergencia_telefono' => ['nullable', 'string', 'max:30'],
            'departamento_curso' => ['nullable', 'string', Rule::in($departamentos)],
            'municipio_curso' => ['nullable', 'string', Rule::in($municipios)],
            'comunidad_curso' => ['nullable', 'string', 'max:120'],
            'escuela' => ['nullable', 'string', 'max:150'],
            'documentos' => ['nullable', 'array'],
            'documentos.*' => ['string', 'max:80'],
        ];
    }

    public function messages(): array
    {
        return [
            'primer_nombre.required' => 'Falta escribir su Primer Nombre. Escríbalo en este cuadro.',
            'primer_apellido.required' => 'Falta escribir su Primer Apellido. Escríbalo en este cuadro.',
            'telefono_celular.required' => 'Falta escribir su Número de Teléfono Celular para poder enviarle su matrícula por WhatsApp.',
            'carrera_id.required' => 'Aún no ha elegido una Especialidad o Carrera. Seleccione la que desea estudiar.',
            'carrera_id.exists' => 'La especialidad elegida no es válida. Seleccione una opción de la lista.',
            'turno.required' => 'Falta elegir el Turno (Diurno o Sabatino) en el que desea estudiar.',
            'turno.in' => 'Seleccione un turno válido de la lista.',
            'empresa.required_if' => 'Como marcó que trabaja actualmente, por favor escriba el nombre de la empresa o emprendimiento.',
            'correo.email' => 'El correo electrónico no está bien escrito (ejemplo: nombre@gmail.com).',
            'fecha_nacimiento.date' => 'Seleccione una fecha de nacimiento válida en el calendario.',
            'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser mayor al día de hoy.',
            'personas_hogar.integer' => 'Escriba únicamente un número entero (ejemplo: 4).',
            'personas_hogar.min' => 'Debe haber al menos 1 persona en el hogar.',
            'anio_egreso_bachillerato.integer' => 'Escriba el año con 4 números (ejemplo: 2024).',
            'anio_egreso_bachillerato.min' => 'El año de egreso debe ser mayor o igual a 1950.',
            'anio_egreso_bachillerato.max' => 'El año de egreso no puede ser mayor a 2030.',
            'municipio_domicilio.in' => 'Seleccione un municipio válido de la lista.',
            'municipio_trabajo.in' => 'Seleccione un municipio laboral válido de la lista.',
            'municipio_curso.in' => 'Seleccione un municipio válido de la lista.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $catalogo = Matricula::DEPARTAMENTOS_MUNICIPIOS;
            $paresTerritoriales = [
                ['departamento_domicilio', 'municipio_domicilio'],
                ['departamento_trabajo', 'municipio_trabajo'],
                ['departamento_curso', 'municipio_curso'],
            ];

            foreach ($paresTerritoriales as [$campoDepto, $campoMuni]) {
                $depto = $this->input($campoDepto);
                $muni = $this->input($campoMuni);

                if ($depto and $muni and isset($catalogo[$depto]) and ! in_array($muni, $catalogo[$depto], true)) {
                    $validator->errors()->add($campoMuni, 'El municipio elegido no pertenece al departamento seleccionado.');
                }
            }

            $carreraId = $this->input('carrera_id');
            $turno = $this->input('turno');

            if (! $carreraId or ! $turno) {
                return;
            }

            $carrera = Carrera::find($carreraId);
            if (! $carrera) {
                return;
            }

            $nombreUpper = mb_strtoupper($carrera->nombre, 'UTF-8');
            $turnosPermitidos = ['DIURNO', 'SABATINO'];

            if (str_contains($nombreUpper, 'TOPOGRAF')) {
                $turnosPermitidos = ['DIURNO', 'SABATINO'];
            } elseif (str_contains($nombreUpper, 'AGRONOM') or str_contains($nombreUpper, 'MAESTRO DE OBRAS')) {
                $turnosPermitidos = ['SABATINO'];
            } elseif (
                str_contains($nombreUpper, 'AGROPECU')
                or str_contains($nombreUpper, 'ENTRENAM')
                or str_contains($nombreUpper, 'GUIA')
                or str_contains($nombreUpper, 'GUÍA')
                or str_contains($nombreUpper, 'HOTELER')
            ) {
                $turnosPermitidos = ['DIURNO'];
            }

            if (! in_array($turno, $turnosPermitidos, true)) {
                $validator->errors()->add('turno', 'El turno seleccionado no está disponible para esta especialidad.');
            }
        });
    }
}