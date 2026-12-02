<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Matrícula 2027 | CT Olof Palme</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased text-gray-800 font-sans"
      style="
        background-color: #EBE9E1;
        background-image:
          linear-gradient(to right, rgba(0, 56, 118, 0.05) 1px, transparent 1px),
          linear-gradient(to bottom, rgba(0, 56, 118, 0.05) 1px, transparent 1px);
        background-size: 40px 40px;
      ">

    @php
        $departamentosMunicipios = \App\Models\Matricula::DEPARTAMENTOS_MUNICIPIOS;
        $todosLosMunicipios = \App\Models\Matricula::todosLosMunicipios();
    @endphp

    <header class="bg-white shadow-md py-3 sticky top-0 z-40 border-b-4 border-[#8cc63f]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap justify-between items-center gap-4">
            <a href="{{ route('inicio', [], false) }}" class="flex items-center">
                <img src="{{ asset('img/logo-ct.png') }}" alt="Logo CT Olof Palme" class="h-14 w-auto object-contain">
            </a>

            <nav class="flex flex-wrap items-center gap-4 md:gap-6 text-sm md:text-base font-bold">
                <a href="{{ route('inicio', [], false) }}" class="text-[#003876] hover:text-[#0089D0] transition">Inicio</a>
                <a href="{{ route('inicio', [], false) }}#carreras" class="text-[#003876] hover:text-[#0089D0] transition">Especialidades</a>
                <a href="{{ route('matriculas.create', [], false) }}" class="text-[#E91E63] hover:text-pink-700 transition">Matrícula 2027</a>
                @auth
                    <a href="{{ route('dashboard', [], false) }}" class="bg-[#0089D0] hover:bg-[#003876] text-white px-4 py-2 rounded-full text-xs md:text-sm transition shadow">Ir al Panel</a>
                @else
                    <a href="{{ route('login', [], false) }}" class="bg-[#003876] hover:bg-[#0089D0] text-white px-4 py-2 rounded-full text-xs md:text-sm transition shadow">Acceso Administrador</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-10">
        <div class="bg-white rounded-3xl shadow-xl border-t-8 border-[#003876] p-6 sm:p-10">
            <h1 class="text-2xl sm:text-3xl font-black text-[#003876] mb-2">Formulario de Matrícula 2027</h1>
            <p class="text-gray-600 mb-6">Complete sus datos paso a paso. Los cuadros marcados con <span class="text-[#E91E63] font-bold">*</span> son obligatorios para enviar su matrícula.</p>

            <div id="alerta-validacion" role="alert" class="{{ $errors->any() ? '' : 'hidden' }} bg-red-50 border-2 border-red-400 rounded-2xl p-5 mb-8 shadow-sm">
                <div class="flex items-start gap-3.5">
                    <div class="shrink-0 w-10 h-10 rounded-full bg-red-600 text-white flex items-center justify-center font-black text-lg">!</div>
                    <div class="flex-1">
                        <h2 class="text-base sm:text-lg font-black text-red-800">¡Atención! Aún falta completar algunos datos importantes</h2>
                        <p class="text-sm text-red-700 mt-1">Marcamos en rojo los cuadros que necesita llenar. Toque cualquiera de los botones de abajo para ir directo al cuadro que le falta:</p>
                        <div id="lista-errores-rapidos" class="flex flex-wrap gap-2 mt-3">
                            @foreach ($errors->messages() as $campoError => $mensajesCampo)
                                <button type="button" data-ir-campo="{{ $campoError }}" class="btn-ir-campo inline-flex items-center gap-1.5 bg-white hover:bg-red-100 text-red-800 border border-red-300 font-bold text-xs sm:text-sm px-3 py-1.5 rounded-xl shadow-xs transition cursor-pointer">
                                    <span>→ {{ $mensajesCampo[0] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <form id="form-matricula" action="{{ route('matriculas.store', [], false) }}" method="POST" class="space-y-8" novalidate>
                @csrf

                <!-- 01. Datos personales del participante -->
                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 space-y-6">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-[#0089D0] font-black text-sm">01</span>
                        <h2 class="text-xl font-black text-[#003876]">Datos personales del participante</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="primer_nombre" class="block text-sm font-bold text-[#003876] mb-2">Primer Nombre <span class="text-[#E91E63]">*</span></label>
                            <input id="primer_nombre" type="text" name="primer_nombre" value="{{ old('primer_nombre') }}" maxlength="100" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl {{ $errors->has('primer_nombre') ? 'border-red-500 bg-red-50/40 ring-2 ring-red-200' : 'border-gray-300 bg-white' }} uppercase focus:border-[#0089D0] focus:ring-[#0089D0]" required>
                            <p id="error-primer_nombre" class="mensaje-error-campo {{ $errors->has('primer_nombre') ? '' : 'hidden' }} text-xs sm:text-sm font-bold text-red-600 mt-1.5">{{ $errors->first('primer_nombre') }}</p>
                        </div>

                        <div>
                            <label for="segundo_nombre" class="block text-sm font-bold text-[#003876] mb-2">Segundo Nombre</label>
                            <input id="segundo_nombre" type="text" name="segundo_nombre" value="{{ old('segundo_nombre') }}" maxlength="100" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-segundo_nombre" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="primer_apellido" class="block text-sm font-bold text-[#003876] mb-2">Primer Apellido <span class="text-[#E91E63]">*</span></label>
                            <input id="primer_apellido" type="text" name="primer_apellido" value="{{ old('primer_apellido') }}" maxlength="100" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl {{ $errors->has('primer_apellido') ? 'border-red-500 bg-red-50/40 ring-2 ring-red-200' : 'border-gray-300 bg-white' }} uppercase focus:border-[#0089D0] focus:ring-[#0089D0]" required>
                            <p id="error-primer_apellido" class="mensaje-error-campo {{ $errors->has('primer_apellido') ? '' : 'hidden' }} text-xs sm:text-sm font-bold text-red-600 mt-1.5">{{ $errors->first('primer_apellido') }}</p>
                        </div>

                        <div>
                            <label for="segundo_apellido" class="block text-sm font-bold text-[#003876] mb-2">Segundo Apellido</label>
                            <input id="segundo_apellido" type="text" name="segundo_apellido" value="{{ old('segundo_apellido') }}" maxlength="100" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-segundo_apellido" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="documento_identidad" class="block text-sm font-bold text-[#003876] mb-2">Pasaporte, Cédula o Documento de Identidad</label>
                            <input id="documento_identidad" type="text" name="documento_identidad" value="{{ old('documento_identidad') }}" maxlength="50" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-documento_identidad" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="nacionalidad" class="block text-sm font-bold text-[#003876] mb-2">Nacionalidad</label>
                            <select id="nacionalidad" name="nacionalidad" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE</option>
                                @foreach (['NICARAGÜENSE', 'HONDUREÑA', 'COSTARRICENSE', 'SALVADOREÑA', 'GUATEMALTECA', 'OTRA'] as $nac)
                                    <option value="{{ $nac }}" @selected(old('nacionalidad', 'NICARAGÜENSE') === $nac)>{{ $nac }}</option>
                                @endforeach
                            </select>
                            <p id="error-nacionalidad" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="fecha_nacimiento" class="block text-sm font-bold text-[#003876] mb-2">Fecha de Nacimiento</label>
                            <input id="fecha_nacimiento" type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" max="{{ now('America/Managua')->toDateString() }}" class="campo-formulario w-full rounded-xl {{ $errors->has('fecha_nacimiento') ? 'border-red-500 bg-red-50/40 ring-2 ring-red-200' : 'border-gray-300 bg-white' }} focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-fecha_nacimiento" class="mensaje-error-campo {{ $errors->has('fecha_nacimiento') ? '' : 'hidden' }} text-xs sm:text-sm font-bold text-red-600 mt-1.5">{{ $errors->first('fecha_nacimiento') }}</p>
                        </div>

                        <div>
                            <label for="sexo" class="block text-sm font-bold text-[#003876] mb-2">Sexo</label>
                            <select id="sexo" name="sexo" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE</option>
                                @foreach (['MASCULINO', 'FEMENINO'] as $opcionSexo)
                                    <option value="{{ $opcionSexo }}" @selected(old('sexo') === $opcionSexo)>{{ $opcionSexo }}</option>
                                @endforeach
                            </select>
                            <p id="error-sexo" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="estado_civil" class="block text-sm font-bold text-[#003876] mb-2">Estado Civil</label>
                            <select id="estado_civil" name="estado_civil" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE</option>
                                @foreach (['SOLTERO/A', 'CASADO/A', 'UNIÓN DE HECHO', 'DIVORCIADO/A', 'VIUDO/A'] as $estadoCivil)
                                    <option value="{{ $estadoCivil }}" @selected(old('estado_civil') === $estadoCivil)>{{ $estadoCivil }}</option>
                                @endforeach
                            </select>
                            <p id="error-estado_civil" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="municipio_nacimiento" class="block text-sm font-bold text-[#003876] mb-2">Municipio de Nacimiento</label>
                            <select id="municipio_nacimiento" name="municipio_nacimiento" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE UN MUNICIPIO</option>
                                @foreach ($todosLosMunicipios as $muniNac)
                                    <option value="{{ $muniNac }}" @selected(old('municipio_nacimiento') === $muniNac)>{{ $muniNac }}</option>
                                @endforeach
                            </select>
                            <p id="error-municipio_nacimiento" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="etnia" class="block text-sm font-bold text-[#003876] mb-2">Etnia</label>
                            <select id="etnia" name="etnia" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE</option>
                                @foreach (['MESTIZO', 'MISKITO', 'MAYANGNA', 'RAMA', 'CREOLE', 'ULWA', 'OTRA'] as $opcionEtnia)
                                    <option value="{{ $opcionEtnia }}" @selected(old('etnia') === $opcionEtnia)>{{ $opcionEtnia }}</option>
                                @endforeach
                            </select>
                            <p id="error-etnia" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="departamento_domicilio" class="block text-sm font-bold text-[#003876] mb-2">Departamento Domiciliar</label>
                            <select id="departamento_domicilio" name="departamento_domicilio" data-target="municipio_domicilio" class="campo-formulario select-departamento w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE UN DEPARTAMENTO</option>
                                @foreach (array_keys($departamentosMunicipios) as $depto)
                                    <option value="{{ $depto }}" @selected(old('departamento_domicilio') === $depto)>{{ $depto }}</option>
                                @endforeach
                            </select>
                            <p id="error-departamento_domicilio" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="municipio_domicilio" class="block text-sm font-bold text-[#003876] mb-2">Municipio Domiciliar</label>
                            <select id="municipio_domicilio" name="municipio_domicilio" data-old="{{ old('municipio_domicilio') }}" class="campo-formulario w-full rounded-xl {{ $errors->has('municipio_domicilio') ? 'border-red-500 bg-red-50/40 ring-2 ring-red-200' : 'border-gray-300 bg-white' }} focus:border-[#0089D0] focus:ring-[#0089D0]" disabled>
                                <option value="">SELECCIONE PRIMERO EL DEPARTAMENTO</option>
                            </select>
                            <p id="error-municipio_domicilio" class="mensaje-error-campo {{ $errors->has('municipio_domicilio') ? '' : 'hidden' }} text-xs sm:text-sm font-bold text-red-600 mt-1.5">{{ $errors->first('municipio_domicilio') }}</p>
                        </div>

                        <div>
                            <label for="area" class="block text-sm font-bold text-[#003876] mb-2">Área (Urbano / Rural)</label>
                            <select id="area" name="area" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE</option>
                                @foreach (['URBANA', 'RURAL'] as $opcionArea)
                                    <option value="{{ $opcionArea }}" @selected(old('area') === $opcionArea)>{{ $opcionArea }}</option>
                                @endforeach
                            </select>
                            <p id="error-area" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="comunidad" class="block text-sm font-bold text-[#003876] mb-2">Comunidad o Barrio</label>
                            <input id="comunidad" type="text" name="comunidad" value="{{ old('comunidad') }}" maxlength="120" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-comunidad" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div class="md:col-span-2">
                            <label for="direccion_domicilio" class="block text-sm font-bold text-[#003876] mb-2">Dirección Domiciliar</label>
                            <input id="direccion_domicilio" type="text" name="direccion_domicilio" value="{{ old('direccion_domicilio') }}" maxlength="255" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-direccion_domicilio" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="telefono_celular" class="block text-sm font-bold text-[#003876] mb-2">Teléfono Celular (WhatsApp) <span class="text-[#E91E63]">*</span></label>
                            <input id="telefono_celular" type="tel" name="telefono_celular" value="{{ old('telefono_celular') }}" maxlength="30" placeholder="Ej: 88887777" class="campo-formulario w-full rounded-xl {{ $errors->has('telefono_celular') ? 'border-red-500 bg-red-50/40 ring-2 ring-red-200' : 'border-gray-300 bg-white' }} focus:border-[#0089D0] focus:ring-[#0089D0]" required>
                            <p id="error-telefono_celular" class="mensaje-error-campo {{ $errors->has('telefono_celular') ? '' : 'hidden' }} text-xs sm:text-sm font-bold text-red-600 mt-1.5">{{ $errors->first('telefono_celular') }}</p>
                        </div>

                        <div>
                            <label for="telefono_domiciliar" class="block text-sm font-bold text-[#003876] mb-2">Teléfono Domiciliar</label>
                            <input id="telefono_domiciliar" type="tel" name="telefono_domiciliar" value="{{ old('telefono_domiciliar') }}" maxlength="30" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-telefono_domiciliar" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="personas_hogar" class="block text-sm font-bold text-[#003876] mb-2">N° de Personas en el Hogar</label>
                            <input id="personas_hogar" type="number" min="1" max="50" name="personas_hogar" value="{{ old('personas_hogar') }}" class="campo-formulario w-full rounded-xl {{ $errors->has('personas_hogar') ? 'border-red-500 bg-red-50/40 ring-2 ring-red-200' : 'border-gray-300 bg-white' }} focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-personas_hogar" class="mensaje-error-campo {{ $errors->has('personas_hogar') ? '' : 'hidden' }} text-xs sm:text-sm font-bold text-red-600 mt-1.5">{{ $errors->first('personas_hogar') }}</p>
                        </div>

                        <div>
                            <label for="correo" class="block text-sm font-bold text-[#003876] mb-2">Correo Electrónico</label>
                            <input id="correo" type="email" name="correo" value="{{ old('correo') }}" maxlength="150" placeholder="ejemplo@gmail.com" class="campo-formulario w-full rounded-xl {{ $errors->has('correo') ? 'border-red-500 bg-red-50/40 ring-2 ring-red-200' : 'border-gray-300 bg-white' }} focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-correo" class="mensaje-error-campo {{ $errors->has('correo') ? '' : 'hidden' }} text-xs sm:text-sm font-bold text-red-600 mt-1.5">{{ $errors->first('correo') }}</p>
                        </div>

                        <div>
                            <label for="profesion_oficio" class="block text-sm font-bold text-[#003876] mb-2">Profesión u Oficio</label>
                            <input id="profesion_oficio" type="text" name="profesion_oficio" value="{{ old('profesion_oficio') }}" maxlength="120" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-profesion_oficio" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="nivel_academico" class="block text-sm font-bold text-[#003876] mb-2">Nivel Académico</label>
                            <select id="nivel_academico" name="nivel_academico" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE</option>
                                @foreach (['PRIMARIA INCOMPLETA', 'PRIMARIA COMPLETA', 'SECUNDARIA INCOMPLETA', 'BACHILLER / SECUNDARIA COMPLETA', 'TÉCNICO', 'UNIVERSITARIO INCOMPLETO', 'UNIVERSITARIO GRADUADO'] as $nivel)
                                    <option value="{{ $nivel }}" @selected(old('nivel_academico') === $nivel)>{{ $nivel }}</option>
                                @endforeach
                            </select>
                            <p id="error-nivel_academico" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="anio_egreso_bachillerato" class="block text-sm font-bold text-[#003876] mb-2">Año de Egreso Bachillerato</label>
                            <input id="anio_egreso_bachillerato" type="number" min="1950" max="2030" name="anio_egreso_bachillerato" value="{{ old('anio_egreso_bachillerato') }}" placeholder="Ej: 2024" class="campo-formulario w-full rounded-xl {{ $errors->has('anio_egreso_bachillerato') ? 'border-red-500 bg-red-50/40 ring-2 ring-red-200' : 'border-gray-300 bg-white' }} focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-anio_egreso_bachillerato" class="mensaje-error-campo {{ $errors->has('anio_egreso_bachillerato') ? '' : 'hidden' }} text-xs sm:text-sm font-bold text-red-600 mt-1.5">{{ $errors->first('anio_egreso_bachillerato') }}</p>
                        </div>

                        <div>
                            <label for="modalidad_bachillerato" class="block text-sm font-bold text-[#003876] mb-2">Modalidad de Bachillerato</label>
                            <select id="modalidad_bachillerato" name="modalidad_bachillerato" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE</option>
                                @foreach (['BACHILLERATO EN EL CAMPO', 'OTRAS MODALIDADES'] as $modalidad)
                                    <option value="{{ $modalidad }}" @selected(old('modalidad_bachillerato') === $modalidad)>{{ $modalidad }}</option>
                                @endforeach
                            </select>
                            <p id="error-modalidad_bachillerato" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="idiomas" class="block text-sm font-bold text-[#003876] mb-2">Idiomas</label>
                            <select id="idiomas" name="idiomas" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE</option>
                                @foreach (['ESPAÑOL', 'ESPAÑOL / INGLÉS', 'ESPAÑOL / MISKITO', 'ESPAÑOL / MAYANGNA', 'ESPAÑOL / CREOLE', 'INGLÉS', 'OTRO'] as $opcionIdioma)
                                    <option value="{{ $opcionIdioma }}" @selected(old('idiomas', 'ESPAÑOL') === $opcionIdioma)>{{ $opcionIdioma }}</option>
                                @endforeach
                            </select>
                            <p id="error-idiomas" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="discapacidad" class="block text-sm font-bold text-[#003876] mb-2">Discapacidad</label>
                            <select id="discapacidad" name="discapacidad" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE</option>
                                @foreach (['NINGUNA', 'FÍSICO-MOTORA', 'VISUAL', 'AUDITIVA', 'INTELECTUAL', 'MULTIPLE'] as $disc)
                                    <option value="{{ $disc }}" @selected(old('discapacidad', 'NINGUNA') === $disc)>{{ $disc }}</option>
                                @endforeach
                            </select>
                            <p id="error-discapacidad" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="tipo_sangre" class="block text-sm font-bold text-[#003876] mb-2">Tipo de Sangre</label>
                            <select id="tipo_sangre" name="tipo_sangre" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE</option>
                                @foreach (['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'] as $sangre)
                                    <option value="{{ $sangre }}" @selected(old('tipo_sangre') === $sangre)>{{ $sangre }}</option>
                                @endforeach
                            </select>
                            <p id="error-tipo_sangre" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div class="flex items-center pt-4">
                            <label for="becado_anteriormente" class="inline-flex items-center gap-3 cursor-pointer select-none">
                                <input id="becado_anteriormente" type="checkbox" name="becado_anteriormente" value="1" @checked(old('becado_anteriormente')) class="w-5 h-5 rounded border-gray-300 text-[#003876] focus:ring-[#0089D0]">
                                <span class="text-sm font-bold text-[#003876]">¿Ha sido becado anteriormente?</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 02. Datos laborales -->
                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 space-y-6">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-[#0089D0] font-black text-sm">02</span>
                        <h2 class="text-xl font-black text-[#003876]">Datos laborales</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-2">
                            <label for="trabaja_actualmente" class="inline-flex items-center gap-3 cursor-pointer select-none">
                                <input id="trabaja_actualmente" type="checkbox" name="trabaja_actualmente" value="1" @checked(old('trabaja_actualmente')) class="w-5 h-5 rounded border-gray-300 text-[#003876] focus:ring-[#0089D0]">
                                <span class="text-sm font-bold text-[#003876]">¿Trabaja actualmente?</span>
                            </label>
                            <span id="estado-laboral-ayuda" class="text-xs text-gray-500">Marque la casilla para habilitar los campos laborales.</span>
                        </div>

                        <div id="campos-laborales" class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6 transition-opacity">
                            <div>
                                <label for="empresa" class="block text-sm font-bold text-[#003876] mb-2">Nombre de la Empresa o Emprendimiento</label>
                                <input id="empresa" type="text" name="empresa" value="{{ old('empresa') }}" maxlength="150" oninput="this.value = this.value.toUpperCase()" class="campo-formulario campo-laboral w-full rounded-xl {{ $errors->has('empresa') ? 'border-red-500 bg-red-50/40 ring-2 ring-red-200' : 'border-gray-300 bg-white' }} uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <p id="error-empresa" class="mensaje-error-campo {{ $errors->has('empresa') ? '' : 'hidden' }} text-xs sm:text-sm font-bold text-red-600 mt-1.5">{{ $errors->first('empresa') }}</p>
                            </div>

                            <div>
                                <label for="cargo" class="block text-sm font-bold text-[#003876] mb-2">Cargo</label>
                                <input id="cargo" type="text" name="cargo" value="{{ old('cargo') }}" maxlength="120" oninput="this.value = this.value.toUpperCase()" class="campo-formulario campo-laboral w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <p id="error-cargo" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                            </div>

                            <div>
                                <label for="departamento_trabajo" class="block text-sm font-bold text-[#003876] mb-2">Departamento</label>
                                <select id="departamento_trabajo" name="departamento_trabajo" data-target="municipio_trabajo" class="campo-formulario campo-laboral select-departamento w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                    <option value="">SELECCIONE UN DEPARTAMENTO</option>
                                    @foreach (array_keys($departamentosMunicipios) as $depto)
                                        <option value="{{ $depto }}" @selected(old('departamento_trabajo') === $depto)>{{ $depto }}</option>
                                    @endforeach
                                </select>
                                <p id="error-departamento_trabajo" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                            </div>

                            <div>
                                <label for="municipio_trabajo" class="block text-sm font-bold text-[#003876] mb-2">Municipio</label>
                                <select id="municipio_trabajo" name="municipio_trabajo" data-old="{{ old('municipio_trabajo') }}" class="campo-formulario campo-laboral w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]" disabled>
                                    <option value="">SELECCIONE PRIMERO EL DEPARTAMENTO</option>
                                </select>
                                <p id="error-municipio_trabajo" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                            </div>

                            <div>
                                <label for="direccion_trabajo" class="block text-sm font-bold text-[#003876] mb-2">Dirección</label>
                                <input id="direccion_trabajo" type="text" name="direccion_trabajo" value="{{ old('direccion_trabajo') }}" maxlength="255" oninput="this.value = this.value.toUpperCase()" class="campo-formulario campo-laboral w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <p id="error-direccion_trabajo" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                            </div>

                            <div>
                                <label for="telefono_trabajo" class="block text-sm font-bold text-[#003876] mb-2">Teléfono</label>
                                <input id="telefono_trabajo" type="tel" name="telefono_trabajo" value="{{ old('telefono_trabajo') }}" maxlength="30" class="campo-formulario campo-laboral w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <p id="error-telefono_trabajo" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 03. En caso de emergencia notificar a -->
                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 space-y-6">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-[#0089D0] font-black text-sm">03</span>
                        <h2 class="text-xl font-black text-[#003876]">En caso de emergencia notificar a</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="emergencia_nombre" class="block text-sm font-bold text-[#003876] mb-2">Nombre de la Persona</label>
                            <input id="emergencia_nombre" type="text" name="emergencia_nombre" value="{{ old('emergencia_nombre') }}" maxlength="150" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-emergencia_nombre" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="emergencia_parentesco" class="block text-sm font-bold text-[#003876] mb-2">Parentesco</label>
                            <input id="emergencia_parentesco" type="text" name="emergencia_parentesco" value="{{ old('emergencia_parentesco') }}" maxlength="80" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-emergencia_parentesco" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="emergencia_direccion" class="block text-sm font-bold text-[#003876] mb-2">Dirección</label>
                            <input id="emergencia_direccion" type="text" name="emergencia_direccion" value="{{ old('emergencia_direccion') }}" maxlength="255" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-emergencia_direccion" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="emergencia_telefono" class="block text-sm font-bold text-[#003876] mb-2">Teléfono</label>
                            <input id="emergencia_telefono" type="tel" name="emergencia_telefono" value="{{ old('emergencia_telefono') }}" maxlength="30" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-emergencia_telefono" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>
                    </div>
                </div>

                <!-- 04. Datos de la especialidad o curso a matricular -->
                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 space-y-6">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-[#0089D0] font-black text-sm">04</span>
                        <h2 class="text-xl font-black text-[#003876]">Datos de la especialidad o curso a matricular</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="carrera_id" class="block text-sm font-bold text-[#003876] mb-2">Carrera <span class="text-[#E91E63]">*</span></label>
                            <select id="carrera_id" name="carrera_id" class="campo-formulario w-full rounded-xl {{ $errors->has('carrera_id') ? 'border-red-500 bg-red-50/40 ring-2 ring-red-200' : 'border-gray-300 bg-white' }} focus:border-[#0089D0] focus:ring-[#0089D0]" required>
                                <option value="">SELECCIONE UNA ESPECIALIDAD</option>
                                @foreach ($carreras as $carrera)
                                    <option value="{{ $carrera->id }}" data-nombre="{{ mb_strtoupper($carrera->nombre, 'UTF-8') }}" @selected((string) old('carrera_id', request('carrera_id')) === (string) $carrera->id)>
                                        {{ mb_strtoupper($carrera->nombre, 'UTF-8') }}
                                    </option>
                                @endforeach
                            </select>
                            <p id="error-carrera_id" class="mensaje-error-campo {{ $errors->has('carrera_id') ? '' : 'hidden' }} text-xs sm:text-sm font-bold text-red-600 mt-1.5">{{ $errors->first('carrera_id') }}</p>
                        </div>

                        <div>
                            <label for="turno" class="block text-sm font-bold text-[#003876] mb-2">Turno <span class="text-[#E91E63]">*</span></label>
                            <select id="turno" name="turno" data-old="{{ old('turno') }}" class="campo-formulario w-full rounded-xl {{ $errors->has('turno') ? 'border-red-500 bg-red-50/40 ring-2 ring-red-200' : 'border-gray-300 bg-white' }} focus:border-[#0089D0] focus:ring-[#0089D0]" required>
                                <option value="">SELECCIONE UN TURNO</option>
                            </select>
                            <p id="ayuda-turno" class="text-xs text-gray-500 mt-1.5">Seleccione una especialidad para ver los turnos habilitados.</p>
                            <p id="error-turno" class="mensaje-error-campo {{ $errors->has('turno') ? '' : 'hidden' }} text-xs sm:text-sm font-bold text-red-600 mt-1.5">{{ $errors->first('turno') }}</p>
                        </div>

                        <div>
                            <label for="departamento_curso" class="block text-sm font-bold text-[#003876] mb-2">Departamento</label>
                            <select id="departamento_curso" name="departamento_curso" data-target="municipio_curso" class="campo-formulario select-departamento w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE UN DEPARTAMENTO</option>
                                @foreach (array_keys($departamentosMunicipios) as $depto)
                                    <option value="{{ $depto }}" @selected(old('departamento_curso', 'ESTELÍ') === $depto)>{{ $depto }}</option>
                                @endforeach
                            </select>
                            <p id="error-departamento_curso" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="municipio_curso" class="block text-sm font-bold text-[#003876] mb-2">Municipio</label>
                            <select id="municipio_curso" name="municipio_curso" data-old="{{ old('municipio_curso', 'ESTELÍ') }}" class="campo-formulario w-full rounded-xl border-gray-300 bg-white focus:border-[#0089D0] focus:ring-[#0089D0]">
                                <option value="">SELECCIONE PRIMERO EL DEPARTAMENTO</option>
                            </select>
                            <p id="error-municipio_curso" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="comunidad_curso" class="block text-sm font-bold text-[#003876] mb-2">Comunidad</label>
                            <input id="comunidad_curso" type="text" name="comunidad_curso" value="{{ old('comunidad_curso') }}" maxlength="120" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-comunidad_curso" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>

                        <div>
                            <label for="escuela" class="block text-sm font-bold text-[#003876] mb-2">Nombre de la Escuela</label>
                            <input id="escuela" type="text" name="escuela" value="{{ old('escuela', 'CENTRO TECNOLÓGICO OLOF PALME') }}" maxlength="150" oninput="this.value = this.value.toUpperCase()" class="campo-formulario w-full rounded-xl border-gray-300 bg-white uppercase focus:border-[#0089D0] focus:ring-[#0089D0]">
                            <p id="error-escuela" class="mensaje-error-campo hidden text-xs sm:text-sm font-bold text-red-600 mt-1.5"></p>
                        </div>
                    </div>

                    <!-- Opción de internado: visible y habilitada solo cuando el turno es DIURNO -->
                    <div id="bloque-internado" class="hidden bg-blue-50/80 border border-blue-200 rounded-xl p-4">
                        <label for="internado" class="inline-flex items-center gap-3 cursor-pointer select-none">
                            <input id="internado" type="checkbox" name="internado" value="1" @checked(old('internado')) class="w-5 h-5 rounded border-gray-300 text-[#003876] focus:ring-[#0089D0]">
                            <span class="text-sm font-bold text-[#003876]">¿Desea internarse en el centro? <span class="font-normal text-gray-600">(Disponible únicamente en turno Diurno)</span></span>
                        </label>
                    </div>
                </div>

                <!-- 05. Documentos presentados -->
                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 space-y-6">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-[#0089D0] font-black text-sm">05</span>
                        <h2 class="text-xl font-black text-[#003876]">Documentos presentados</h2>
                    </div>

                    @php
                        $docsSeleccionados = old('documentos', []);
                        $catalogoDocs = [
                            'certificado_notas' => 'Certificado de nota',
                            'fotocopia_cedula' => 'Fotocopia de cédula',
                            'diploma_sexto_grado' => 'Certificado o diploma de 6to grado',
                            'partida_nacimiento' => 'Fotocopia de partida de nacimiento',
                            'diploma_quinto_anio' => 'Certificado o diploma de 5to año',
                            'fotografia' => 'Fotografía',
                        ];
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($catalogoDocs as $valorDoc => $etiquetaDoc)
                            <label class="flex items-center gap-3 bg-white border border-gray-200 rounded-xl p-3.5 cursor-pointer select-none hover:border-[#0089D0] transition">
                                <input type="checkbox" name="documentos[]" value="{{ $valorDoc }}" @checked(in_array($valorDoc, $docsSeleccionados, true)) class="w-4 h-4 rounded border-gray-300 text-[#003876] focus:ring-[#0089D0]">
                                <span class="text-sm font-semibold text-gray-800">{{ $etiquetaDoc }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <p class="text-center text-sm text-gray-600">
                    Revise su información antes de enviarla. La recepción de este formulario está sujeta a la verificación de requisitos y confirmación del centro.
                </p>

                <div class="flex justify-end">
                    <button type="submit" class="bg-[#003876] hover:bg-[#0089D0] text-white font-bold px-8 py-4 rounded-xl shadow-lg transition cursor-pointer">
                        Enviar matrícula
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        (function () {
            const catalogoTerritorial = @json($departamentosMunicipios);
            const formulario = document.getElementById('form-matricula');
            const alertaValidacion = document.getElementById('alerta-validacion');
            const listaErroresRapidos = document.getElementById('lista-errores-rapidos');

            function irACampo(idCampo) {
                const elemento = document.getElementById(idCampo);
                if (!elemento) {
                    return;
                }
                elemento.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => {
                    elemento.focus({ preventScroll: true });
                }, 320);
            }

            function marcarErrorCampo(idCampo, mensaje) {
                const elemento = document.getElementById(idCampo);
                const textoError = document.getElementById('error-' + idCampo);
                if (elemento) {
                    elemento.classList.remove('border-gray-300', 'bg-white');
                    elemento.classList.add('border-red-500', 'bg-red-50/40', 'ring-2', 'ring-red-200');
                    elemento.setAttribute('aria-invalid', 'true');
                }
                if (textoError) {
                    textoError.textContent = mensaje;
                    textoError.classList.remove('hidden');
                }
            }

            function limpiarErrorCampo(idCampo) {
                const elemento = document.getElementById(idCampo);
                const textoError = document.getElementById('error-' + idCampo);
                if (elemento) {
                    elemento.classList.remove('border-red-500', 'bg-red-50/40', 'ring-2', 'ring-red-200');
                    elemento.classList.add('border-gray-300', 'bg-white');
                    elemento.removeAttribute('aria-invalid');
                }
                if (textoError) {
                    textoError.textContent = '';
                    textoError.classList.add('hidden');
                }
            }

            function poblarMunicipios(selectDepto, municipioPreferido) {
                const targetId = selectDepto.dataset.target;
                const selectMuni = document.getElementById(targetId);
                if (!selectMuni) {
                    return;
                }

                const depto = selectDepto.value;
                const lista = catalogoTerritorial[depto] ? catalogoTerritorial[depto] : [];

                selectMuni.innerHTML = '';

                if (!depto) {
                    const optVacio = document.createElement('option');
                    optVacio.value = '';
                    optVacio.textContent = 'SELECCIONE PRIMERO EL DEPARTAMENTO';
                    selectMuni.appendChild(optVacio);
                    selectMuni.disabled = true;
                    return;
                }

                const optInicial = document.createElement('option');
                optInicial.value = '';
                optInicial.textContent = 'SELECCIONE UN MUNICIPIO';
                selectMuni.appendChild(optInicial);

                lista.forEach((muni) => {
                    const opt = document.createElement('option');
                    opt.value = muni;
                    opt.textContent = muni;
                    if (municipioPreferido && municipioPreferido === muni) {
                        opt.selected = true;
                    }
                    selectMuni.appendChild(opt);
                });

                selectMuni.disabled = selectDepto.disabled;
            }

            const selectsDepartamento = Array.from(document.querySelectorAll('.select-departamento'));
            selectsDepartamento.forEach((selectDepto) => {
                const targetMuni = document.getElementById(selectDepto.dataset.target);
                const valorInicial = targetMuni ? (targetMuni.dataset.old ? targetMuni.dataset.old : '') : '';
                poblarMunicipios(selectDepto, valorInicial);

                selectDepto.addEventListener('change', () => {
                    poblarMunicipios(selectDepto, '');
                    if (targetMuni) {
                        limpiarErrorCampo(targetMuni.id);
                    }
                });
            });

            const checkTrabaja = document.getElementById('trabaja_actualmente');
            const contenedorLaboral = document.getElementById('campos-laborales');
            const camposLaborales = Array.from(document.querySelectorAll('.campo-laboral'));
            const ayudaLaboral = document.getElementById('estado-laboral-ayuda');
            const selectDeptoTrabajo = document.getElementById('departamento_trabajo');

            function actualizarCamposLaborales() {
                const trabaja = checkTrabaja.checked;
                contenedorLaboral.classList.toggle('opacity-50', !trabaja);
                ayudaLaboral.textContent = trabaja
                    ? 'Complete los datos de su empleo o emprendimiento actual.'
                    : 'Marque la casilla para habilitar los campos laborales.';

                camposLaborales.forEach((campo) => {
                    if (!trabaja) {
                        campo.value = '';
                        campo.disabled = true;
                        limpiarErrorCampo(campo.id);
                    } else if (campo.id !== 'municipio_trabajo') {
                        campo.disabled = false;
                    }
                });

                if (selectDeptoTrabajo) {
                    const muniTrabajo = document.getElementById('municipio_trabajo');
                    const muniActual = trabaja && muniTrabajo ? (muniTrabajo.value ? muniTrabajo.value : (muniTrabajo.dataset.old ? muniTrabajo.dataset.old : '')) : '';
                    poblarMunicipios(selectDeptoTrabajo, muniActual);
                }
            }

            checkTrabaja.addEventListener('change', actualizarCamposLaborales);
            actualizarCamposLaborales();

            const selectCarrera = document.getElementById('carrera_id');
            const selectTurno = document.getElementById('turno');
            const ayudaTurno = document.getElementById('ayuda-turno');
            const bloqueInternado = document.getElementById('bloque-internado');
            const checkInternado = document.getElementById('internado');

            const catalogoTurnos = {
                DIURNO: 'Diurno',
                SABATINO: 'Sabatino',
            };

            function obtenerTurnosPermitidos(nombreCarrera) {
                const texto = (nombreCarrera ? nombreCarrera : '').toUpperCase();

                if (!texto) {
                    return [];
                }
                if (texto.includes('TOPOGRAF')) {
                    return ['DIURNO', 'SABATINO'];
                }
                if (texto.includes('AGRONOM')) {
                    return ['SABATINO'];
                }
                if (texto.includes('MAESTRO DE OBRAS')) {
                    return ['SABATINO'];
                }
                if (texto.includes('AGROPECU')) {
                    return ['DIURNO'];
                }
                if (texto.includes('ENTRENAM')) {
                    return ['DIURNO'];
                }
                if (texto.includes('GUIA')) {
                    return ['DIURNO'];
                }
                if (texto.includes('GUÍA')) {
                    return ['DIURNO'];
                }
                if (texto.includes('HOTELER')) {
                    return ['DIURNO'];
                }

                return ['DIURNO', 'SABATINO'];
            }

            function actualizarInternado() {
                const esDiurno = selectTurno.value === 'DIURNO';
                bloqueInternado.classList.toggle('hidden', !esDiurno);
                checkInternado.disabled = !esDiurno;
                if (!esDiurno) {
                    checkInternado.checked = false;
                }
            }

            function actualizarTurnos(turnoPreferido) {
                const opcionSeleccionada = selectCarrera.options[selectCarrera.selectedIndex];
                const nombreCarrera = opcionSeleccionada ? (opcionSeleccionada.dataset.nombre ? opcionSeleccionada.dataset.nombre : opcionSeleccionada.text) : '';
                const permitidos = obtenerTurnosPermitidos(nombreCarrera);

                selectTurno.innerHTML = '<option value="">SELECCIONE UN TURNO</option>';

                permitidos.forEach((codigo) => {
                    const opt = document.createElement('option');
                    opt.value = codigo;
                    opt.textContent = catalogoTurnos[codigo];
                    if (turnoPreferido && turnoPreferido === codigo) {
                        opt.selected = true;
                    }
                    selectTurno.appendChild(opt);
                });

                if (permitidos.length === 1 && !turnoPreferido) {
                    selectTurno.value = permitidos[0];
                }

                if (!nombreCarrera) {
                    ayudaTurno.textContent = 'Seleccione una especialidad para ver los turnos habilitados.';
                } else if (permitidos.length === 1) {
                    ayudaTurno.textContent = 'Esta especialidad se imparte únicamente en turno ' + catalogoTurnos[permitidos[0]] + '.';
                } else {
                    ayudaTurno.textContent = 'Elija entre turno Diurno o Sabatino.';
                }

                limpiarErrorCampo('turno');
                actualizarInternado();
            }

            selectCarrera.addEventListener('change', () => {
                limpiarErrorCampo('carrera_id');
                actualizarTurnos('');
            });
            selectTurno.addEventListener('change', () => {
                limpiarErrorCampo('turno');
                actualizarInternado();
            });

            actualizarTurnos(selectTurno.dataset.old ? selectTurno.dataset.old : '');

            Array.from(document.querySelectorAll('.campo-formulario')).forEach((campo) => {
                campo.addEventListener('input', () => limpiarErrorCampo(campo.id));
                campo.addEventListener('change', () => limpiarErrorCampo(campo.id));
            });

            listaErroresRapidos.addEventListener('click', (evento) => {
                const boton = evento.target.closest('.btn-ir-campo');
                if (boton && boton.dataset.irCampo) {
                    irACampo(boton.dataset.irCampo);
                }
            });

            const primerCampoConErrorServidor = document.querySelector('[aria-invalid="true"], .border-red-500');
            if (primerCampoConErrorServidor && primerCampoConErrorServidor.id) {
                irACampo(primerCampoConErrorServidor.id);
            }

            formulario.addEventListener('submit', (evento) => {
                const errores = [];

                const primerNombre = document.getElementById('primer_nombre');
                if (!primerNombre.value.trim()) {
                    errores.push({
                        campo: 'primer_nombre',
                        mensaje: 'Falta escribir su Primer Nombre. Escríbalo en este cuadro.',
                    });
                }

                const primerApellido = document.getElementById('primer_apellido');
                if (!primerApellido.value.trim()) {
                    errores.push({
                        campo: 'primer_apellido',
                        mensaje: 'Falta escribir su Primer Apellido. Escríbalo en este cuadro.',
                    });
                }

                const telefonoCelular = document.getElementById('telefono_celular');
                if (!telefonoCelular.value.trim()) {
                    errores.push({
                        campo: 'telefono_celular',
                        mensaje: 'Falta escribir su Número de Teléfono Celular para poder enviarle su matrícula por WhatsApp.',
                    });
                }

                const correo = document.getElementById('correo');
                if (correo.value.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo.value.trim())) {
                    errores.push({
                        campo: 'correo',
                        mensaje: 'El correo electrónico no está bien escrito (ejemplo: nombre@gmail.com).',
                    });
                }

                if (checkTrabaja.checked) {
                    const empresa = document.getElementById('empresa');
                    if (!empresa.value.trim()) {
                        errores.push({
                            campo: 'empresa',
                            mensaje: 'Como marcó que trabaja actualmente, escriba el nombre de la empresa o emprendimiento.',
                        });
                    }
                }

                if (!selectCarrera.value) {
                    errores.push({
                        campo: 'carrera_id',
                        mensaje: 'Aún no ha elegido una Especialidad o Carrera. Seleccione la que desea estudiar.',
                    });
                }

                if (!selectTurno.value) {
                    errores.push({
                        campo: 'turno',
                        mensaje: 'Falta elegir el Turno (Diurno o Sabatino) en el que desea estudiar.',
                    });
                }

                if (errores.length > 0) {
                    evento.preventDefault();

                    listaErroresRapidos.innerHTML = '';
                    errores.forEach((item) => {
                        marcarErrorCampo(item.campo, item.mensaje);

                        const boton = document.createElement('button');
                        boton.type = 'button';
                        boton.dataset.irCampo = item.campo;
                        boton.className = 'btn-ir-campo inline-flex items-center gap-1.5 bg-white hover:bg-red-100 text-red-800 border border-red-300 font-bold text-xs sm:text-sm px-3 py-1.5 rounded-xl shadow-xs transition cursor-pointer';
                        boton.textContent = '→ ' + item.mensaje;
                        listaErroresRapidos.appendChild(boton);
                    });

                    alertaValidacion.classList.remove('hidden');
                    irACampo(errores[0].campo);
                }
            });
        })();
    </script>
</body>
</html>