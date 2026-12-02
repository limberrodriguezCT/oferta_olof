<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Matricula extends Model
{
    use HasFactory;

    public const ESTADOS = [
        'pendiente' => 'Pendiente',
        'confirmada' => 'Confirmada',
        'cancelada' => 'Cancelada',
    ];

    public const DEPARTAMENTOS_MUNICIPIOS = [
        'BOACO' => [
            'BOACO',
            'CAMOAPA',
            'SAN JOSÉ DE LOS REMATES',
            'SAN LORENZO',
            'SANTA LUCÍA',
            'TEUSTEPE',
        ],
        'CARAZO' => [
            'DIRIAMBA',
            'DOLORES',
            'EL ROSARIO',
            'JINOTEPE',
            'LA CONQUISTA',
            'LA PAZ DE CARAZO',
            'SAN MARCOS',
            'SANTA TERESA',
        ],
        'CHINANDEGA' => [
            'CHICHIGALPA',
            'CHINANDEGA',
            'CINCO PINOS',
            'CORINTO',
            'EL REALEJO',
            'EL VIEJO',
            'POSOLTEGA',
            'PUERTO MORAZÁN',
            'SAN FRANCISCO DEL NORTE',
            'SAN PEDRO DEL NORTE',
            'SANTO TOMÁS DEL NORTE',
            'SOMOTILLO',
            'VILLANUEVA',
        ],
        'CHONTALES' => [
            'ACOYAPA',
            'COMALAPA',
            'EL CORAL',
            'JUIGALPA',
            'LA LIBERTAD',
            'SAN FRANCISCO DE CUAPA',
            'SAN PEDRO DE LÓVAGO',
            'SANTO DOMINGO',
            'SANTO TOMÁS',
            'VILLA SANDINO',
        ],
        'ESTELÍ' => [
            'CONDEGA',
            'ESTELÍ',
            'LA TRINIDAD',
            'PUEBLO NUEVO',
            'SAN JUAN DE LIMAY',
            'SAN NICOLÁS',
        ],
        'GRANADA' => [
            'DIRIÁ',
            'DIRIOMO',
            'GRANADA',
            'NANDAIME',
        ],
        'JINOTEGA' => [
            'EL CUÁ',
            'JINOTEGA',
            'LA CONCORDIA',
            'SAN JOSÉ DE BOCAY',
            'SAN RAFAEL DEL NORTE',
            'SAN SEBASTIÁN DE YALÍ',
            'SANTA MARÍA DE PANTASMA',
            'WIWILÍ DE JINOTEGA',
        ],
        'LEÓN' => [
            'ACHUAPA',
            'EL JICARAL',
            'EL SAUCE',
            'LA PAZ CENTRO',
            'LARREYNAGA',
            'LEÓN',
            'NAGAROTE',
            'QUEZALGUAQUE',
            'SANTA ROSA DEL PEÑÓN',
            'TELICA',
        ],
        'MADRIZ' => [
            'LAS SABANAS',
            'PALACAGÜINA',
            'SAN JOSÉ DE CUSMAPA',
            'SAN JUAN DE RÍO COCO',
            'SAN LUCAS',
            'SOMOTO',
            'TELPANECA',
            'TOTOGALPA',
            'YALAGÜINA',
        ],
        'MANAGUA' => [
            'CIUDAD SANDINO',
            'EL CRUCERO',
            'MANAGUA',
            'MATEARE',
            'SAN FRANCISCO LIBRE',
            'SAN RAFAEL DEL SUR',
            'TICUANTEPE',
            'TIPITAPA',
            'VILLA EL CARMEN',
        ],
        'MASAYA' => [
            'CATARINA',
            'LA CONCEPCIÓN',
            'MASATEPE',
            'MASAYA',
            'NANDASMO',
            'NINDIRÍ',
            'NIQUINOHOMO',
            'SAN JUAN DE ORIENTE',
            'TISMA',
        ],
        'MATAGALPA' => [
            'CIUDAD DARÍO',
            'EL TUMA - LA DALIA',
            'ESQUIPULAS',
            'MATAGALPA',
            'MATIGUÁS',
            'MUY MUY',
            'RANCHO GRANDE',
            'RÍO BLANCO',
            'SAN DIONISIO',
            'SAN ISIDRO',
            'SAN RAMÓN',
            'SÉBACO',
            'TERRABONA',
        ],
        'NUEVA SEGOVIA' => [
            'CIUDAD ANTIGUA',
            'DIPILTO',
            'EL JÍCARO',
            'JALAPA',
            'MACUELIZO',
            'MOZONTE',
            'MURRA',
            'OCOTAL',
            'QUILALÍ',
            'SAN FERNANDO',
            'SANTA MARÍA',
            'WIWILÍ DE NUEVA SEGOVIA',
        ],
        'REGIÓN AUTÓNOMA DE LA COSTA CARIBE NORTE' => [
            'BONANZA',
            'MULUKUKÚ',
            'PRINZAPOLKA',
            'PUERTO CABEZAS',
            'ROSITA',
            'SIUNA',
            'WASLALA',
            'WASPAM',
        ],
        'REGIÓN AUTÓNOMA DE LA COSTA CARIBE SUR' => [
            'BLUEFIELDS',
            'CORN ISLAND',
            'DESEMBOCADURA DE RÍO GRANDE',
            'EL AYOTE',
            'EL RAMA',
            'EL TORTUGUERO',
            'KUKRA HILL',
            'LA CRUZ DE RÍO GRANDE',
            'LAGUNA DE PERLAS',
            'MUELLE DE LOS BUEYES',
            'NUEVA GUINEA',
            'PAIWAS',
        ],
        'RÍO SAN JUAN' => [
            'EL ALMENDRO',
            'EL CASTILLO',
            'MORRITO',
            'SAN CARLOS',
            'SAN JUAN DE NICARAGUA',
            'SAN MIGUELITO',
        ],
        'RIVAS' => [
            'ALTAGRACIA',
            'BELÉN',
            'BUENOS AIRES',
            'CÁRDENAS',
            'MOYOGALPA',
            'POTOSÍ',
            'RIVAS',
            'SAN JORGE',
            'SAN JUAN DEL SUR',
            'TOLA',
        ],
    ];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'fecha_matricula' => 'date',
            'fecha_nacimiento' => 'date',
            'becado_anteriormente' => 'boolean',
            'trabaja_actualmente' => 'boolean',
            'internado' => 'boolean',
            'documentos' => 'array',
            'vista' => 'boolean',
        ];
    }

    public static function todosLosMunicipios(): array
    {
        $municipios = collect(self::DEPARTAMENTOS_MUNICIPIOS)
            ->flatten()
            ->unique()
            ->values()
            ->all();

        sort($municipios, SORT_LOCALE_STRING);

        return $municipios;
    }

    public function carrera(): BelongsTo
    {
        return $this->belongsTo(Carrera::class);
    }

    public function nombreCompleto(): string
    {
        return collect([
            $this->primer_nombre,
            $this->segundo_nombre,
            $this->primer_apellido,
            $this->segundo_apellido,
        ])->filter(fn (?string $parte): bool => filled($parte))
            ->map(fn (string $parte): string => mb_strtoupper(trim($parte), 'UTF-8'))
            ->implode(' ');
    }

    public function nombreArchivoPdf(): string
    {
        $limpio = preg_replace('/[^A-Za-z0-9_-]+/', '_', $this->nombreCompleto()) ?? 'MATRICULA';
        $limpio = trim($limpio, '_');

        return 'HOJA_MATRICULA_'.($limpio !== '' ? $limpio : $this->id).'.pdf';
    }

    public function whatsappConfirmacionUrl(): ?string
    {
        $telefono = preg_replace('/\D+/', '', (string) $this->telefono_celular) ?? '';
        if ($telefono === '') {
            return null;
        }

        if (strlen($telefono) === 8) {
            $telefono = '505'.$telefono;
        }

        $nombre = $this->nombreCompleto();
        $carrera = mb_strtoupper((string) $this->carrera_nombre, 'UTF-8');
        $turno = $this->turno ? ' (Turno '.mb_strtoupper((string) $this->turno, 'UTF-8').')' : '';
        $internadoTexto = ($this->turno === 'DIURNO' && $this->internado) ? ' — Solicitud de internado: SÍ' : '';
        $mensaje = "Hola {$nombre}, su matrícula en el Centro Tecnológico Olof Palme para la especialidad {$carrera}{$turno}{$internadoTexto} ha sido confirmada. Adjuntamos su Hoja de Matrícula oficial en PDF.";

        return 'https://wa.me/'.$telefono.'?text='.urlencode($mensaje);
    }
}