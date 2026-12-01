<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Matricula extends Model
{
    public const ESTADOS = [
        'pendiente' => 'Pendiente',
        'en_revision' => 'En revisión',
        'revisada' => 'Revisada',
        'requiere_correccion' => 'Requiere corrección',
        'confirmada' => 'Confirmada',
        'cancelada' => 'Cancelada',
    ];

    public const NACIONALIDADES = [
        'NICARAGÜENSE' => 'NICARAGÜENSE',
        'COSTARRICENSE' => 'COSTARRICENSE',
        'HONDUREÑA' => 'HONDUREÑA',
        'SALVADOREÑA' => 'SALVADOREÑA',
        'GUATEMALTECA' => 'GUATEMALTECA',
        'PANAMEÑA' => 'PANAMEÑA',
        'BELICEÑA' => 'BELICEÑA',
        'MEXICANA' => 'MEXICANA',
        'ESTADOUNIDENSE' => 'ESTADOUNIDENSE',
        'ESPAÑOLA' => 'ESPAÑOLA',
        'COLOMBIANA' => 'COLOMBIANA',
        'VENEZOLANA' => 'VENEZOLANA',
        'CUBANA' => 'CUBANA',
        'OTRA' => 'OTRA',
    ];

    public const ETNIAS = [
        'MESTIZO' => 'MESTIZO',
        'CHOROTEGA' => 'CHOROTEGA',
        'MISKITO' => 'MISKITO',
        'MAYANGNA (SUMU)' => 'MAYANGNA (SUMU)',
        'CREOLE (KRIOL)' => 'CREOLE (KRIOL)',
        'GARÍFUNA' => 'GARÍFUNA',
        'RAMA' => 'RAMA',
        'ULWA' => 'ULWA',
        'XIU-SUTIABA' => 'XIU-SUTIABA',
        'NAHOA-NICARAO' => 'NAHOA-NICARAO',
        'MATAGALPA' => 'MATAGALPA',
        'NINGUNA / NO APLICA' => 'NINGUNA / NO APLICA',
    ];

    public const NIVELES_ACADEMICOS = [
        'PRIMARIA INCOMPLETA' => 'PRIMARIA INCOMPLETA',
        'PRIMARIA APROBADA (6TO GRADO)' => 'PRIMARIA APROBADA (6TO GRADO)',
        'SECUNDARIA INCOMPLETA' => 'SECUNDARIA INCOMPLETA',
        'BACHILLER (SECUNDARIA APROBADA)' => 'BACHILLER (SECUNDARIA APROBADA)',
        'TÉCNICO GENERAL' => 'TÉCNICO GENERAL',
        'TÉCNICO ESPECIALISTA' => 'TÉCNICO ESPECIALISTA',
        'UNIVERSITARIO INCOMPLETO' => 'UNIVERSITARIO INCOMPLETO',
        'UNIVERSITARIO GRADUADO' => 'UNIVERSITARIO GRADUADO',
        'POSGRADO / MAESTRÍA' => 'POSGRADO / MAESTRÍA',
    ];

    public const IDIOMAS = [
        'ESPAÑOL' => 'ESPAÑOL',
        'ESPAÑOL E INGLÉS' => 'ESPAÑOL E INGLÉS',
        'ESPAÑOL Y MISKITO' => 'ESPAÑOL Y MISKITO',
        'ESPAÑOL Y CREOLE' => 'ESPAÑOL Y CREOLE',
        'ESPAÑOL, INGLÉS Y OTRO' => 'ESPAÑOL, INGLÉS Y OTRO',
        'OTRO' => 'OTRO',
    ];

    public const DISCAPACIDADES = [
        'NINGUNA' => 'NINGUNA',
        'FÍSICA / MOTORA' => 'FÍSICA / MOTORA',
        'VISUAL' => 'VISUAL',
        'AUDITIVA' => 'AUDITIVA',
        'INTELECTUAL' => 'INTELECTUAL',
        'PSICOSOCIAL' => 'PSICOSOCIAL',
        'MÚLTIPLE' => 'MÚLTIPLE',
    ];

    public const PARENTESCOS = [
        'MADRE' => 'MADRE',
        'PADRE' => 'PADRE',
        'CÓNYUGE / PAREJA' => 'CÓNYUGE / PAREJA',
        'HERMANO/A' => 'HERMANO/A',
        'HIJO/A' => 'HIJO/A',
        'TÍO/A' => 'TÍO/A',
        'ABUELO/A' => 'ABUELO/A',
        'TUTOR/A LEGAL' => 'TUTOR/A LEGAL',
        'OTRO FAMILIAR' => 'OTRO FAMILIAR',
        'AMISTAD' => 'AMISTAD',
    ];

    public const DEPARTAMENTOS_MUNICIPIOS = [
        'BOACO' => ['BOACO', 'CAMOAPA', 'SAN JOSÉ DE LOS REMATES', 'SAN LORENZO', 'SANTA LUCÍA', 'TEUSTEPE'],
        'CARAZO' => ['DIRIAMBA', 'DOLORES', 'EL ROSARIO', 'JINOTEPE', 'LA CONQUISTA', 'LA PAZ DE CARAZO', 'SAN MARCOS', 'SANTA TERESA'],
        'CHINANDEGA' => ['CHICHIGALPA', 'CHINANDEGA', 'CINCO PINOS', 'CORINTO', 'EL REALEJO', 'EL VIEJO', 'POSOLTEGA', 'PUERTO MORAZÁN', 'SAN FRANCISCO DEL NORTE', 'SAN PEDRO DEL NORTE', 'SANTO TOMÁS DEL NORTE', 'SOMOTILLO', 'VILLANUEVA'],
        'CHONTALES' => ['ACOYAPA', 'COMALAPA', 'CUAPA', 'EL CORAL', 'JUIGALPA', 'LA LIBERTAD', 'SAN PEDRO DE LÓVAGO', 'SANTO DOMINGO', 'SANTO TOMÁS', 'VILLA SANDINO'],
        'COSTA CARIBE NORTE' => ['BONANZA', 'MULUKUKÚ', 'PRINZAPOLKA', 'PUERTO CABEZAS', 'ROSITA', 'SIUNA', 'WASLALA', 'WASPAM'],
        'COSTA CARIBE SUR' => ['BLUEFIELDS', 'CORN ISLAND', 'DESEMBOCADURA DE RÍO GRANDE', 'EL AYOTE', 'EL RAMA', 'EL TORTUGUERO', 'KUKRA HILL', 'LA CRUZ DE RÍO GRANDE', 'LAGUNA DE PERLAS', 'MUELLE DE LOS BUEYES', 'NUEVA GUINEA', 'PAIWAS'],
        'ESTELÍ' => ['CONDEGA', 'ESTELÍ', 'LA TRINIDAD', 'PUEBLO NUEVO', 'SAN JUAN DE LIMAY', 'SAN NICOLÁS'],
        'GRANADA' => ['DIRIÁ', 'DIRIOMO', 'GRANADA', 'NANDAIME'],
        'JINOTEGA' => ['EL CUÁ', 'JINOTEGA', 'LA CONCORDIA', 'SAN JOSÉ DE BOCAY', 'SAN RAFAEL DEL NORTE', 'SAN SEBASTIÁN DE YALÍ', 'SANTA MARÍA DE PANTASMA', 'WIWILI DE JINOTEGA'],
        'LEÓN' => ['ACHUAPA', 'EL JICARAL', 'EL SAUCE', 'LA PAZ CENTRO', 'LARREYNAGA', 'LEÓN', 'NAGAROTE', 'QUEZALGUAQUE', 'SANTA ROSA DEL PEÑÓN', 'TELICA'],
        'MADRIZ' => ['LAS SABANAS', 'PALACAGÜINA', 'SAN JOSÉ DE CUSMAPA', 'SAN JUAN DE RÍO COCO', 'SAN LUCAS', 'SOMOTO', 'TELPANECA', 'TOTOGALPA', 'YALAGÜINA'],
        'MANAGUA' => ['CIUDAD SANDINO', 'EL CRUCERO', 'MANAGUA', 'MATEARE', 'SAN FRANCISCO LIBRE', 'SAN RAFAEL DEL SUR', 'TICUANTEPE', 'TIPITAPA', 'VILLA EL CARMEN'],
        'MASAYA' => ['CATARINA', 'LA CONCEPCIÓN', 'MASATEPE', 'MASAYA', 'NANDASMO', 'NINDIRÍ', 'NIQUINOHOMO', 'SAN JUAN DE ORIENTE', 'TISMA'],
        'MATAGALPA' => ['CIUDAD DARÍO', 'ESQUIPULAS', 'MATAGALPA', 'MATIGUÁS', 'MUY MUY', 'RANCHO GRANDE', 'RÍO BLANCO', 'SAN DIONISIO', 'SAN ISIDRO', 'SAN RAMÓN', 'SÉBACO', 'TERRABONA', 'TUMA-LA DALIA'],
        'NUEVA SEGOVIA' => ['CIUDAD ANTIGUA', 'DIPILTO', 'EL JÍCARO', 'JALAPA', 'MACUELIZO', 'MOZONTE', 'MURRA', 'OCOTAL', 'QUILALÍ', 'SAN FERNANDO', 'SANTA MARÍA', 'WIWILI DE NUEVA SEGOVIA'],
        'RÍO SAN JUAN' => ['EL ALMENDRO', 'EL CASTILLO', 'MORRITO', 'SAN CARLOS', 'SAN JUAN DE NICARAGUA', 'SAN MIGUELITO'],
        'RIVAS' => ['ALTAGRACIA', 'BELÉN', 'BUENOS AIRES', 'CÁRDENAS', 'MOYOGALPA', 'POTOSÍ', 'RIVAS', 'SAN JORGE', 'SAN JUAN DEL SUR', 'TOLA'],
    ];

    protected $fillable = [
        'carrera_id',
        'carrera_nombre',
        'anio_academico',
        'centro_tecnologico',
        'fecha_matricula',
        'becado_anteriormente',
        'fecha_nacimiento',
        'nacionalidad',
        'documento_identidad',
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'sexo',
        'estado_civil',
        'municipio_nacimiento',
        'etnia',
        'departamento_domicilio',
        'municipio_domicilio',
        'direccion_domicilio',
        'area',
        'comunidad',
        'telefono_celular',
        'telefono_domiciliar',
        'personas_hogar',
        'correo',
        'profesion_oficio',
        'nivel_academico',
        'anio_egreso_bachillerato',
        'modalidad_bachillerato',
        'idiomas',
        'discapacidad',
        'tipo_sangre',
        'trabaja_actualmente',
        'empresa',
        'departamento_trabajo',
        'municipio_trabajo',
        'direccion_trabajo',
        'telefono_trabajo',
        'cargo',
        'emergencia_nombre',
        'emergencia_parentesco',
        'emergencia_direccion',
        'emergencia_telefono',
        'departamento_curso',
        'municipio_curso',
        'comunidad_curso',
        'escuela',
        'programa_estrategia',
        'turno',
        'documentos',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'fecha_matricula' => 'date',
            'becado_anteriormente' => 'boolean',
            'trabaja_actualmente' => 'boolean',
            'documentos' => 'array',
            'vista' => 'boolean',
        ];
    }

    public static function municipiosNacimientoOptions(): array
    {
        $municipios = collect(self::DEPARTAMENTOS_MUNICIPIOS)
            ->flatten()
            ->unique()
            ->sort()
            ->mapWithKeys(fn (string $municipio): array => [$municipio => $municipio])
            ->all();

        $municipios['EXTRANJERO / FUERA DE NICARAGUA'] = 'EXTRANJERO / FUERA DE NICARAGUA';

        return $municipios;
    }

    public static function aniosEgresoOptions(): array
    {
        $anios = [];
        for ($anio = (int) date('Y'); $anio >= 1960; $anio--) {
            $anios[(string) $anio] = (string) $anio;
        }

        return $anios;
    }

    public function carrera(): BelongsTo
    {
        return $this->belongsTo(Carrera::class);
    }

    public function nombreCompleto(): string
    {
        return mb_strtoupper(collect([
            $this->primer_nombre,
            $this->segundo_nombre,
            $this->primer_apellido,
            $this->segundo_apellido,
        ])->filter()->implode(' '), 'UTF-8');
    }

    public function nombreArchivoPdf(): string
    {
        $slugNombre = Str::upper(Str::slug($this->nombreCompleto(), '_'));

        return "HOJA_MATRICULA_{$this->anio_academico}_{$slugNombre}.pdf";
    }

    public function whatsappConfirmacionUrl(): ?string
    {
        $digitos = preg_replace('/\D+/', '', (string) $this->telefono_celular);

        if ($digitos === '') {
            return null;
        }

        if (strlen($digitos) === 8) {
            $digitos = '505'.$digitos;
        }

        $carreraMayus = mb_strtoupper((string) $this->carrera_nombre, 'UTF-8');
        $mensaje = implode("\n", [
            "Estimado(a) *{$this->nombreCompleto()}*,",
            '',
            "¡Le saludamos del *{$this->centro_tecnologico}, Estelí (INATEC)*!",
            '',
            "Le confirmamos que su matrícula para el año académico *{$this->anio_academico}* en la especialidad *{$carreraMayus}* ha sido *CONFIRMADA* exitosamente.",
            '',
            'Adjunto a este mensaje le enviamos su *Hoja de Matrícula Oficial en PDF* como respaldo de su inscripción.',
            '',
            '¡Bienvenido(a) a la Educación Técnica Gratuita y de Calidad!',
        ]);

        return 'https://wa.me/'.$digitos.'?text='.rawurlencode($mensaje);
    }
}