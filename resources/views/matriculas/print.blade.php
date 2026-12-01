<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Hoja de matrícula {{ $matricula->anio_academico }} - {{ $matricula->primer_nombre }} {{ $matricula->primer_apellido }}</title>
    @php
        $esPdf = $esPdf ?? false;
        $modoNavegadorPdf = $modoNavegadorPdf ?? false;
        $usaTipografiaSistema = ! $esPdf || $modoNavegadorPdf;
        $mayus = fn (?string $valor): ?string => $valor !== null ? mb_strtoupper($valor, 'UTF-8') : null;
        $textoCampo = fn (mixed $valor): string => ($valor !== null && trim((string) $valor) !== '') ? (string) $valor : "\u{00A0}";
        $convertirLogoBase64 = function (string $rutaRelativa) use ($usaTipografiaSistema): ?string {
            $rutaCompleta = public_path($rutaRelativa);
            if (! is_file($rutaCompleta)) {
                return null;
            }
            $extension = strtolower(pathinfo($rutaCompleta, PATHINFO_EXTENSION)) ?: 'png';
            if ($extension === 'png' && ! $usaTipografiaSistema && ! extension_loaded('gd')) {
                return null;
            }

            return 'data:image/'.$extension.';base64,'.base64_encode((string) file_get_contents($rutaCompleta));
        };
        $logoGobiernoSrc = $esPdf ? $convertirLogoBase64('img/logo-gobierno.png') : asset('img/logo-gobierno.png');
        $logoInatecSrc = $esPdf ? $convertirLogoBase64('img/logo-inatec.png') : asset('img/logo-inatec.png');
        $docs = $matricula->documentos ?? [];
    @endphp
    <style>
        @page {
            size: A4 portrait;
            margin: 8mm 10mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            background: {{ $esPdf ? '#ffffff' : '#e5e7eb' }};
            color: #111111;
            font-family: {{ $usaTipografiaSistema ? '"Times New Roman", Times, serif' : 'Times-Roman, serif' }};
            font-size: 9pt;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .toolbar {
            max-width: 210mm;
            margin: 20px auto;
            padding: 16px;
            background: #ffffff;
            border-radius: 12px;
            font: 14px Arial, Helvetica, sans-serif;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .toolbar a {
            color: #003876;
            font-weight: bold;
            text-decoration: none;
        }
        .toolbar p {
            flex: 1 1 300px;
            margin: 0;
        }
        .toolbar button,
        .toolbar .btn-pdf {
            border: 0;
            border-radius: 8px;
            padding: 12px 20px;
            background: #0089d0;
            color: #ffffff;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }
        .toolbar .btn-pdf {
            background: #003876;
        }
        .paper {
            width: {{ $esPdf ? '100%' : '210mm' }};
            min-height: {{ $esPdf ? '0' : '297mm' }};
            padding: {{ $esPdf ? '0' : '8mm 10mm' }};
            margin: {{ $esPdf ? '0' : '0 auto 20px' }};
            background: #ffffff;
            {{ $esPdf ? '' : 'box-shadow: 0 2px 14px rgba(0, 0, 0, 0.13);' }}
            font-size: 9pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .masthead td {
            vertical-align: top;
            padding: 0;
        }
        .masthead img {
            height: 11.5mm;
            width: auto;
        }
        h1 {
            font-family: {{ $usaTipografiaSistema ? 'Arial, Helvetica, sans-serif' : 'Helvetica, sans-serif' }};
            font-weight: bold;
            font-size: 14.5pt;
            text-align: center;
            margin: 1mm 0 3.2mm;
        }
        h2 {
            font-size: 10.2pt;
            font-weight: normal;
            text-align: center;
            background: #cccccc;
            margin: 1.5mm 0 1.1mm;
            padding: 0.9mm 0;
        }
        .row-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.35mm;
        }
        .row-cell {
            vertical-align: top;
            padding: 0 2.2mm 0 0;
        }
        .row-cell.last {
            padding-right: 0;
        }
        .field-table {
            width: 100%;
            border-collapse: collapse;
        }
        .lbl {
            width: 1%;
            white-space: nowrap;
            vertical-align: top;
            padding: 0 1.3mm 0.3mm 0;
            font-size: 8.9pt;
        }
        .val {
            width: 99%;
            vertical-align: top;
            border-bottom: 0.2mm solid #666666;
            padding: 0 1mm 0.3mm;
            font-size: 8.9pt;
        }
        .continuation {
            border-bottom: 0.2mm solid #666666;
            height: 4.8mm;
            margin-bottom: 1.35mm;
        }
        .checks-table {
            width: 100%;
            border-collapse: collapse;
            margin: 1mm 0 1.4mm;
            font-size: 8.6pt;
        }
        .checks-table td {
            vertical-align: middle;
            padding: 0;
            white-space: nowrap;
        }
        .box {
            display: inline-block;
            width: 3.9mm;
            height: 3.9mm;
            line-height: 3.9mm;
            border: 0.2mm solid #777777;
            text-align: center;
            vertical-align: middle;
            font-family: {{ $usaTipografiaSistema ? 'Arial, Helvetica, sans-serif' : 'Helvetica, sans-serif' }};
            font-size: 8.6pt;
            margin-left: 1.6mm;
        }
        .docs-table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.4mm 0 1.6mm;
            font-size: 8pt;
        }
        .docs-table td {
            text-align: center;
            vertical-align: middle;
            padding: 1.2mm 0.9mm;
            white-space: nowrap;
        }
        .notes-bar {
            height: 4.8mm;
            background: #cccccc;
            margin-top: 1mm;
            margin-bottom: 0.9mm;
        }
        .signatures-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 9mm;
            font-size: 9.8pt;
        }
        .sig-line {
            width: 38%;
            border-top: 0.2mm solid #555555;
            text-align: center;
            padding-top: 1mm;
        }
        .sig-space {
            width: 24%;
        }
        @media screen and (max-width: 800px) {
            .toolbar { margin: 12px; }
            .preview { overflow-x: auto; }
        }
        @media print {
            body { background: #ffffff; }
            .toolbar { display: none !important; }
            .paper {
                width: 100%;
                min-height: 0;
                padding: 0;
                margin: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    @if(!$esPdf)
        <div class="toolbar">
            <a href="{{ route('matriculas.index', [], false) }}">← Volver a matrículas</a>
            <p>A4 · Vertical · Escala 100 %. Desactive los encabezados y pies de página del navegador. Los campos sin datos quedan en blanco para completarlos a mano.</p>
            <a href="{{ route('matriculas.pdf', $matricula, false) }}" class="btn-pdf">Descargar PDF</a>
            <button type="button" onclick="window.print()">Imprimir hoja</button>
        </div>
    @endif

    <main class="preview">
        <article class="paper" aria-label="Hoja de matrícula">
            <table class="masthead">
                <tr>
                    <td style="text-align: left;">
                        @if($logoGobiernoSrc)
                            <img src="{{ $logoGobiernoSrc }}" alt="Gobierno de Reconciliación y Unidad Nacional">
                        @endif
                    </td>
                    <td style="text-align: right;">
                        @if($logoInatecSrc)
                            <img src="{{ $logoInatecSrc }}" alt="INATEC - Tecnológico Nacional">
                        @endif
                    </td>
                </tr>
            </table>

            <h1>HOJA DE MATRICULA {{ $matricula->anio_academico }}</h1>

            <table class="row-table">
                <tr>
                    <td class="row-cell last" style="width: 100%;">
                        <table class="field-table"><tr>
                            <td class="lbl">CENTRO TECNOLÓGICO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->centro_tecnologico)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell last" style="width: 100%;">
                        <table class="field-table"><tr>
                            <td class="lbl">FECHA:</td>
                            <td class="val">{{ $textoCampo($matricula->fecha_matricula?->format('d/m/Y')) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <h2>DATOS PERSONALES DEL PARTICIPANTE</h2>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 52%;">
                        <table class="field-table"><tr>
                            <td class="lbl">HA SIDO BECADO ANTERIORMENTE SI/NO:</td>
                            <td class="val">{{ $matricula->becado_anteriormente ? 'SÍ' : 'NO' }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 48%;">
                        <table class="field-table"><tr>
                            <td class="lbl">FECHA DE NACIMIENTO:</td>
                            <td class="val">{{ $textoCampo($matricula->fecha_nacimiento?->format('d/m/Y')) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 35%;">
                        <table class="field-table"><tr>
                            <td class="lbl">NACIONALIDAD:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->nacionalidad)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 65%;">
                        <table class="field-table"><tr>
                            <td class="lbl">PASAPORTE O CÉDULA DE RESIDENCIA:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->documento_identidad)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">PRIMER NOMBRE:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->primer_nombre)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">SEGUNDO NOMBRE:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->segundo_nombre)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">PRIMER APELLIDO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->primer_apellido)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">SEGUNDO APELLIDO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->segundo_apellido)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 19%;">
                        <table class="field-table"><tr>
                            <td class="lbl">SEXO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->sexo)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell" style="width: 30%;">
                        <table class="field-table"><tr>
                            <td class="lbl">ESTADO CIVIL:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->estado_civil)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 51%;">
                        <table class="field-table"><tr>
                            <td class="lbl">MUNICIPIO DE NACIMIENTO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->municipio_nacimiento)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 30%;">
                        <table class="field-table"><tr>
                            <td class="lbl">ETNIA:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->etnia)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 70%;">
                        <table class="field-table"><tr>
                            <td class="lbl">DEPARTAMENTO DOMICILIAR:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->departamento_domicilio)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 45%;">
                        <table class="field-table"><tr>
                            <td class="lbl">MUNICIPIO DOMICILIAR:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->municipio_domicilio)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 55%;">
                        <table class="field-table"><tr>
                            <td class="lbl">DIRECCIÓN DOMICILIAR:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->direccion_domicilio)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <div class="continuation"></div>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">ÁREA (URBANO/RURAL):</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->area)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">COMUNIDAD:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->comunidad)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">TELÉFONO CELULAR:</td>
                            <td class="val">{{ $textoCampo($matricula->telefono_celular) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">TELÉFONO DOMICILIAR:</td>
                            <td class="val">{{ $textoCampo($matricula->telefono_domiciliar) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 30%;">
                        <table class="field-table"><tr>
                            <td class="lbl">N° DE PERSONAS EN EL HOGAR:</td>
                            <td class="val">{{ $textoCampo($matricula->personas_hogar) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell" style="width: 37%;">
                        <table class="field-table"><tr>
                            <td class="lbl">CORREO:</td>
                            <td class="val">{{ $textoCampo($matricula->correo) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 33%;">
                        <table class="field-table"><tr>
                            <td class="lbl">PROFESIÓN U OFICIO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->profesion_oficio)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">NIVEL ACADÉMICO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->nivel_academico)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">AÑO DE EGRESO BACHILLERATO:</td>
                            <td class="val">{{ $textoCampo($matricula->anio_egreso_bachillerato) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="checks-table">
                <tr>
                    <td style="width: 28%;">
                        BACHILLERATO EN EL CAMPO: <span class="box">{{ $mayus($matricula->modalidad_bachillerato) === 'BACHILLERATO EN EL CAMPO' ? 'X' : "\u{00A0}" }}</span>
                    </td>
                    <td style="width: 72%;">
                        OTRAS MODALIDADES: <span class="box">{{ $mayus($matricula->modalidad_bachillerato) === 'OTRAS MODALIDADES' ? 'X' : "\u{00A0}" }}</span>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 37%;">
                        <table class="field-table"><tr>
                            <td class="lbl">IDIOMAS:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->idiomas)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell" style="width: 38%;">
                        <table class="field-table"><tr>
                            <td class="lbl">DISCAPACIDAD:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->discapacidad)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 25%;">
                        <table class="field-table"><tr>
                            <td class="lbl">TIPO DE SANGRE:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->tipo_sangre)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <h2>DATOS LABORALES</h2>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 35%;">
                        <table class="field-table"><tr>
                            <td class="lbl">TRABAJA ACTUALMENTE:</td>
                            <td class="val">{{ $matricula->trabaja_actualmente ? 'SÍ' : 'NO' }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 65%;">
                        <table class="field-table"><tr>
                            <td class="lbl">NOMBRE DE LA EMPRESA O EMPRENDIMIENTO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->empresa)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">DEPARTAMENTO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->departamento_trabajo)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">MUNICIPIO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->municipio_trabajo)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell last" style="width: 100%;">
                        <table class="field-table"><tr>
                            <td class="lbl">DIRECCIÓN:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->direccion_trabajo)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 40%;">
                        <table class="field-table"><tr>
                            <td class="lbl">TELÉFONO:</td>
                            <td class="val">{{ $textoCampo($matricula->telefono_trabajo) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 60%;">
                        <table class="field-table"><tr>
                            <td class="lbl">CARGO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->cargo)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <h2>EN CASO DE EMERGENCIA NOTIFICAR A</h2>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 70%;">
                        <table class="field-table"><tr>
                            <td class="lbl">NOMBRE DE LA PERSONA:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->emergencia_nombre)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 30%;">
                        <table class="field-table"><tr>
                            <td class="lbl">PARENTESCO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->emergencia_parentesco)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 70%;">
                        <table class="field-table"><tr>
                            <td class="lbl">DIRECCIÓN:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->emergencia_direccion)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 30%;">
                        <table class="field-table"><tr>
                            <td class="lbl">TELÉFONO:</td>
                            <td class="val">{{ $textoCampo($matricula->emergencia_telefono) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <h2>DATOS DE LA ESPECIALIDAD O CURSO A MATRICULAR</h2>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">DEPARTAMENTO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->departamento_curso)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 50%;">
                        <table class="field-table"><tr>
                            <td class="lbl">MUNICIPIO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->municipio_curso)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 40%;">
                        <table class="field-table"><tr>
                            <td class="lbl">COMUNIDAD:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->comunidad_curso)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 60%;">
                        <table class="field-table"><tr>
                            <td class="lbl">NOMBRE DE LA ESCUELA:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->escuela)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell" style="width: 70%;">
                        <table class="field-table"><tr>
                            <td class="lbl">PROGRAMA O ESTRATEGIA:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->programa_estrategia)) }}</td>
                        </tr></table>
                    </td>
                    <td class="row-cell last" style="width: 30%;">
                        <table class="field-table"><tr>
                            <td class="lbl">TURNO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->turno)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <table class="row-table">
                <tr>
                    <td class="row-cell last" style="width: 100%;">
                        <table class="field-table"><tr>
                            <td class="lbl">NOMBRE DE LA ESPECIALIDAD O CURSO:</td>
                            <td class="val">{{ $textoCampo($mayus($matricula->carrera_nombre)) }}</td>
                        </tr></table>
                    </td>
                </tr>
            </table>

            <h2>DOCUMENTOS PRESENTADOS</h2>

            <table class="docs-table">
                <tr>
                    <td style="width: 29%;">CERTIFICADO DE NOTA <span class="box">{{ in_array('certificado_notas', $docs, true) ? 'X' : "\u{00A0}" }}</span></td>
                    <td style="width: 28%;">FOTOCOPIA DE CÉDULA <span class="box">{{ in_array('fotocopia_cedula', $docs, true) ? 'X' : "\u{00A0}" }}</span></td>
                    <td style="width: 43%;">CERTIFICADO O DIPLOMA DE 6TO GRADO <span class="box">{{ in_array('diploma_sexto_grado', $docs, true) ? 'X' : "\u{00A0}" }}</span></td>
                </tr>
                <tr>
                    <td style="width: 39%;">FOTOCOPIA DE PARTIDA DE NACIMIENTO <span class="box">{{ in_array('partida_nacimiento', $docs, true) ? 'X' : "\u{00A0}" }}</span></td>
                    <td style="width: 37%;">CERTIFICADO O DIPLOMA DE 5TO AÑO <span class="box">{{ in_array('diploma_quinto_anio', $docs, true) ? 'X' : "\u{00A0}" }}</span></td>
                    <td style="width: 24%;">FOTOGRAFÍA <span class="box">{{ in_array('fotografia', $docs, true) ? 'X' : "\u{00A0}" }}</span></td>
                </tr>
            </table>

            <div class="notes-bar"></div>
            <div class="continuation"></div>
            <div class="continuation"></div>

            <table class="signatures-table">
                <tr>
                    <td class="sig-line">FIRMA DEL PROTAGONISTA</td>
                    <td class="sig-space"></td>
                    <td class="sig-line">FIRMA DE REGISTRO</td>
                </tr>
            </table>
        </article>
    </main>
</body>
</html>