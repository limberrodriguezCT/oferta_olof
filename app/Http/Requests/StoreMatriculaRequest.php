<?php

namespace App\Http\Requests;

use App\Models\Matricula;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMatriculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $aMayusculas = function (mixed $valor): ?string {
            if ($valor === null || trim((string) $valor) === '') {
                return null;
            }

            $limpio = preg_replace('/\s+/u', ' ', trim((string) $valor));

            return mb_strtoupper($limpio, 'UTF-8');
        };

        $correo = $this->input('correo');

        $this->merge([
            'nacionalidad' => $aMayusculas($this->input('nacionalidad')),
            'documento_identidad' => $aMayusculas($this->input('documento_identidad')),
            'primer_nombre' => $aMayusculas($this->input('primer_nombre')),
            'segundo_nombre' => $aMayusculas($this->input('segundo_nombre')),
            'primer_apellido' => $aMayusculas($this->input('primer_apellido')),
            'segundo_apellido' => $aMayusculas($this->input('segundo_apellido')),
            'sexo' => $aMayusculas($this->input('sexo')),
            'estado_civil' => $aMayusculas($this->input('estado_civil')),
            'municipio_nacimiento' => $aMayusculas($this->input('municipio_nacimiento')),
            'etnia' => $aMayusculas($this->input('etnia')),
            'departamento_domicilio' => $aMayusculas($this->input('departamento_domicilio')),
            'municipio_domicilio' => $aMayusculas($this->input('municipio_domicilio')),
            'direccion_domicilio' => $aMayusculas($this->input('direccion_domicilio')),
            'area' => $aMayusculas($this->input('area')),
            'comunidad' => $aMayusculas($this->input('comunidad')),
            'correo' => $correo !== null && trim((string) $correo) !== '' ? mb_strtolower(trim((string) $correo), 'UTF-8') : null,
            'profesion_oficio' => $aMayusculas($this->input('profesion_oficio')),
            'nivel_academico' => $aMayusculas($this->input('nivel_academico')),
            'modalidad_bachillerato' => $aMayusculas($this->input('modalidad_bachillerato')),
            'idiomas' => $aMayusculas($this->input('idiomas')),
            'discapacidad' => $aMayusculas($this->input('discapacidad')),
            'tipo_sangre' => $aMayusculas($this->input('tipo_sangre')),
            'empresa' => $aMayusculas($this->input('empresa')),
            'departamento_trabajo' => $aMayusculas($this->input('departamento_trabajo')),
            'municipio_trabajo' => $aMayusculas($this->input('municipio_trabajo')),
            'direccion_trabajo' => $aMayusculas($this->input('direccion_trabajo')),
            'cargo' => $aMayusculas($this->input('cargo')),
            'emergencia_nombre' => $aMayusculas($this->input('emergencia_nombre')),
            'emergencia_parentesco' => $aMayusculas($this->input('emergencia_parentesco')),
            'emergencia_direccion' => $aMayusculas($this->input('emergencia_direccion')),
        ]);
    }

    public function rules(): array
    {
        $departamentos = array_keys(Matricula::DEPARTAMENTOS_MUNICIPIOS);
        $regexSoloLetrasMayusculas = '/^[A-ZÁÉÍÓÚÜÑ]+(?:\s+[A-ZÁÉÍÓÚÜÑ]+)*$/u';

        return [
            'carrera_id' => ['required', 'integer', Rule::exists('carreras', 'id')->where('anio_academico', 2027)],
            'becado_anteriormente' => ['required', 'boolean'],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
            'nacionalidad' => ['required', 'string', Rule::in(array_keys(Matricula::NACIONALIDADES))],
            'documento_identidad' => ['nullable', 'string', 'max:255'],
            'primer_nombre' => ['required', 'string', 'max:255', "regex:{$regexSoloLetrasMayusculas}"],
            'segundo_nombre' => ['nullable', 'string', 'max:255', "regex:{$regexSoloLetrasMayusculas}"],
            'primer_apellido' => ['required', 'string', 'max:255', "regex:{$regexSoloLetrasMayusculas}"],
            'segundo_apellido' => ['nullable', 'string', 'max:255', "regex:{$regexSoloLetrasMayusculas}"],
            'sexo' => ['required', 'string', Rule::in(['FEMENINO', 'MASCULINO'])],
            'estado_civil' => ['nullable', 'string', Rule::in(['SOLTERO/A', 'CASADO/A', 'UNIÓN DE HECHO ESTABLE', 'DIVORCIADO/A', 'VIUDO/A'])],
            'municipio_nacimiento' => ['required', 'string', Rule::in(array_keys(Matricula::municipiosNacimientoOptions()))],
            'etnia' => ['nullable', 'string', Rule::in(array_keys(Matricula::ETNIAS))],
            'departamento_domicilio' => ['required', 'string', Rule::in($departamentos)],
            'municipio_domicilio' => [
                'required',
                'string',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $depto = $this->input('departamento_domicilio');
                    $municipiosValidos = Matricula::DEPARTAMENTOS_MUNICIPIOS[$depto] ?? [];
                    if (! in_array($value, $municipiosValidos, true)) {
                        $fail('El municipio domiciliar seleccionado no corresponde al departamento elegido.');
                    }
                },
            ],
            'direccion_domicilio' => ['required', 'string', 'max:2000'],
            'area' => ['required', 'string', Rule::in(['URBANA', 'RURAL'])],
            'comunidad' => ['nullable', 'string', 'max:255'],
            'telefono_celular' => ['required', 'string', 'max:30'],
            'telefono_domiciliar' => ['nullable', 'string', 'max:30'],
            'personas_hogar' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'correo' => ['nullable', 'email', 'max:255'],
            'profesion_oficio' => ['nullable', 'string', 'max:255'],
            'nivel_academico' => ['required', 'string', Rule::in(array_keys(Matricula::NIVELES_ACADEMICOS))],
            'anio_egreso_bachillerato' => ['nullable', 'integer', 'min:1960', 'max:'.date('Y')],
            'modalidad_bachillerato' => ['nullable', 'string', Rule::in(['BACHILLERATO EN EL CAMPO', 'OTRAS MODALIDADES', 'NO APLICA'])],
            'idiomas' => ['nullable', 'string', Rule::in(array_keys(Matricula::IDIOMAS))],
            'discapacidad' => ['nullable', 'string', Rule::in(array_keys(Matricula::DISCAPACIDADES))],
            'tipo_sangre' => ['nullable', 'string', Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'DESCONOCIDO'])],
            'trabaja_actualmente' => ['required', 'boolean'],
            'empresa' => ['nullable', 'string', 'max:255'],
            'departamento_trabajo' => ['nullable', 'string', Rule::in($departamentos)],
            'municipio_trabajo' => [
                'nullable',
                'string',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value === null || $value === '') {
                        return;
                    }
                    $depto = $this->input('departamento_trabajo');
                    $municipiosValidos = Matricula::DEPARTAMENTOS_MUNICIPIOS[$depto] ?? [];
                    if (! in_array($value, $municipiosValidos, true)) {
                        $fail('El municipio laboral seleccionado no corresponde al departamento de trabajo.');
                    }
                },
            ],
            'direccion_trabajo' => ['nullable', 'string', 'max:2000'],
            'telefono_trabajo' => ['nullable', 'string', 'max:30'],
            'cargo' => ['nullable', 'string', 'max:255'],
            'emergencia_nombre' => ['required', 'string', 'max:255', "regex:{$regexSoloLetrasMayusculas}"],
            'emergencia_parentesco' => ['required', 'string', Rule::in(array_keys(Matricula::PARENTESCOS))],
            'emergencia_direccion' => ['nullable', 'string', 'max:2000'],
            'emergencia_telefono' => ['required', 'string', 'max:30'],
        ];
    }

    public function attributes(): array
    {
        return [
            'primer_nombre' => 'primer nombre',
            'segundo_nombre' => 'segundo nombre',
            'primer_apellido' => 'primer apellido',
            'segundo_apellido' => 'segundo apellido',
            'emergencia_nombre' => 'nombre de contacto de emergencia',
            'emergencia_parentesco' => 'parentesco',
            'departamento_domicilio' => 'departamento domiciliar',
            'municipio_domicilio' => 'municipio domiciliar',
            'municipio_nacimiento' => 'municipio de nacimiento',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'regex' => 'El campo :attribute debe contener únicamente letras en MAYÚSCULAS.',
            'carrera_id.exists' => 'Seleccione una especialidad disponible para 2027.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'correo.email' => 'Ingrese un correo electrónico válido.',
            'in' => 'Seleccione una opción válida de la lista.',
            'max' => 'El valor ingresado supera el límite permitido.',
        ];
    }
}