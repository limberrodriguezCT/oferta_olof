<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterMatriculasRequest;
use App\Http\Requests\StoreMatriculaRequest;
use App\Http\Requests\UpdateMatriculaEstadoRequest;
use App\Models\Carrera;
use App\Models\Matricula;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class MatriculaController extends Controller
{
    public function index(): View
    {
        $carreras = Carrera::withCount([
            'matriculas',
            'matriculas as no_vistas_count' => fn (Builder $query) => $query->where('vista', false),
        ])->orderByDesc('anio_academico')->orderBy('nombre')->get();

        $archivadas = Matricula::whereNull('carrera_id')
            ->select('carrera_nombre', 'anio_academico')
            ->selectRaw('COUNT(*) as matriculas_count')
            ->selectRaw('SUM(CASE WHEN vista = 0 THEN 1 ELSE 0 END) as no_vistas_count')
            ->groupBy('carrera_nombre', 'anio_academico')
            ->orderBy('carrera_nombre')->get();

        return view('matriculas.index', compact('carreras', 'archivadas'));
    }

    public function listado(FilterMatriculasRequest $request): View
    {
        $filtros = $request->validated();
        $query = Matricula::query();
        if (! empty($filtros['carrera_id'])) {
            $carrera = Carrera::findOrFail($filtros['carrera_id']);
            $query->where('carrera_id', $carrera->id);
            $nombre = $carrera->nombre;
            $anio = $carrera->anio_academico;
            $grupo = ['carrera_id' => $carrera->id];
        } else {
            $nombre = $filtros['nombre'];
            $anio = $filtros['anio'];
            $query->whereNull('carrera_id')->where('carrera_nombre', $nombre)->where('anio_academico', $anio);
            $grupo = ['nombre' => $nombre, 'anio' => $anio];
        }

        foreach (preg_split('/\s+/u', trim($filtros['q'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $termino) {
            $query->where(function (Builder $busqueda) use ($termino): void {
                foreach (['primer_nombre', 'segundo_nombre', 'primer_apellido', 'segundo_apellido', 'documento_identidad', 'telefono_celular', 'correo'] as $campo) {
                    $busqueda->orWhereLike($campo, '%'.$termino.'%');
                }
            });
        }
        if (! empty($filtros['desde'])) {
            $query->whereDate('fecha_matricula', '>=', $filtros['desde']);
        }
        if (! empty($filtros['hasta'])) {
            $query->whereDate('fecha_matricula', '<=', $filtros['hasta']);
        }
        if (! empty($filtros['estado'])) {
            $query->where('estado', $filtros['estado']);
        }
        if (isset($filtros['vista'])) {
            $query->where('vista', (bool) $filtros['vista']);
        }
        match ($filtros['orden'] ?? 'recientes') {
            'nombre' => $query->orderBy('primer_nombre')->orderBy('primer_apellido')->orderBy('id'),
            'antiguas' => $query->orderBy('fecha_matricula')->orderBy('id'),
            default => $query->orderByDesc('fecha_matricula')->orderByDesc('id'),
        };
        $matriculas = $query->paginate(20)->withQueryString();
        $estados = Matricula::ESTADOS;

        return view('matriculas.listado', compact('matriculas', 'nombre', 'anio', 'grupo', 'filtros', 'estados'));
    }

    public function update(UpdateMatriculaEstadoRequest $request, Matricula $matricula): RedirectResponse
    {
        $estadoAnterior = $matricula->estado;
        $nuevoEstado = $request->validated('estado');

        $matricula->vista = $nuevoEstado === 'confirmada' ? true : $request->boolean('vista');
        $matricula->estado = $nuevoEstado;
        $matricula->save();

        $redireccion = back()->with('success', 'Seguimiento de matrícula actualizado.');

        if ($nuevoEstado === 'confirmada') {
            $whatsappUrl = $matricula->whatsappConfirmacionUrl();
            if ($whatsappUrl) {
                $redireccion
                    ->with('whatsapp_url', $whatsappUrl)
                    ->with('pdf_download_url', route('matriculas.pdf', $matricula, false))
                    ->with('pdf_filename', $matricula->nombreArchivoPdf())
                    ->with('whatsapp_participante', $matricula->nombreCompleto())
                    ->with('success', $estadoAnterior === 'confirmada'
                        ? 'Seguimiento actualizado. Se descargó nuevamente el PDF y se preparó WhatsApp.'
                        : '¡Matrícula confirmada! Se descargó el PDF oficial y se abrió WhatsApp para enviarlo al estudiante.');
            }
        }

        return $redireccion;
    }

    public function show(Matricula $matricula): Response
    {
        $esPdf = false;
        $modoNavegadorPdf = false;

        return response()->view('matriculas.print', compact('matricula', 'esPdf', 'modoNavegadorPdf'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function pdf(Matricula $matricula): Response
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        try {
            $contenidoPdf = $this->generarPdfConNavegador($matricula) ?? $this->generarPdfConDompdf($matricula);

            return response($contenidoPdf, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="'.$matricula->nombreArchivoPdf().'"',
                'Content-Length' => strlen($contenidoPdf),
                'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
            ]);
        } catch (Throwable $e) {
            return response('Error al generar PDF: '.$e->getMessage(), 500, [
                'Content-Type' => 'text/plain; charset=UTF-8',
            ]);
        }
    }

    private function generarPdfConNavegador(Matricula $matricula): ?string
    {
        if (! function_exists('proc_open')) {
            return null;
        }

        $navegador = $this->detectarNavegadorHeadless();
        if (! $navegador) {
            return null;
        }

        $directorioTemporal = storage_path('framework/cache/pdf_temp');
        if (! is_dir($directorioTemporal)) {
            @mkdir($directorioTemporal, 0775, true);
        }

        $token = Str::random(16);
        $rutaHtml = $directorioTemporal.DIRECTORY_SEPARATOR."hoja_{$token}.html";
        $rutaPdf = $directorioTemporal.DIRECTORY_SEPARATOR."hoja_{$token}.pdf";
        $perfilUsuario = $directorioTemporal.DIRECTORY_SEPARATOR.'browser_profile';

        try {
            $esPdf = true;
            $modoNavegadorPdf = true;
            $html = view('matriculas.print', compact('matricula', 'esPdf', 'modoNavegadorPdf'))->render();
            file_put_contents($rutaHtml, $html);

            $uriHtml = 'file:///'.ltrim(str_replace('\\', '/', $rutaHtml), '/');
            $comando = [
                $navegador,
                '--headless',
                '--disable-gpu',
                '--no-sandbox',
                '--disable-dev-shm-usage',
                '--no-first-run',
                '--no-default-browser-check',
                '--no-pdf-header-footer',
                '--user-data-dir='.$perfilUsuario,
                '--print-to-pdf='.$rutaPdf,
                $uriHtml,
            ];

            $proceso = proc_open($comando, [
                0 => ['pipe', 'r'],
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ], $pipes);

            if (! is_resource($proceso)) {
                return null;
            }

            fclose($pipes[0]);
            stream_get_contents($pipes[1]);
            stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            proc_close($proceso);

            if (! is_file($rutaPdf) or filesize($rutaPdf) < 1000) {
                return null;
            }

            return (string) file_get_contents($rutaPdf);
        } catch (Throwable) {
            return null;
        } finally {
            @unlink($rutaHtml);
            @unlink($rutaPdf);
        }
    }

    private function detectarNavegadorHeadless(): ?string
    {
        $localAppData = getenv('LOCALAPPDATA') ?: '';
        $rutas = [
            'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
            'C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe',
            'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
            'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
            'C:\\Program Files\\BraveSoftware\\Brave-Browser\\Application\\brave.exe',
            $localAppData.'\\Microsoft\\Edge\\Application\\msedge.exe',
            $localAppData.'\\Google\\Chrome\\Application\\chrome.exe',
            $localAppData.'\\BraveSoftware\\Brave-Browser\\Application\\brave.exe',
            '/usr/bin/microsoft-edge',
            '/usr/bin/google-chrome',
            '/usr/bin/chromium',
            '/usr/bin/chromium-browser',
        ];

        foreach ($rutas as $ruta) {
            if ($ruta !== '' && is_file($ruta)) {
                return $ruta;
            }
        }

        return null;
    }

    private function generarPdfConDompdf(Matricula $matricula): string
    {
        $esPdf = true;
        $modoNavegadorPdf = false;

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView('matriculas.print', compact('matricula', 'esPdf', 'modoNavegadorPdf'))
                ->setPaper('a4', 'portrait')
                ->output();
        }

        if (class_exists(\Dompdf\Dompdf::class)) {
            $html = view('matriculas.print', compact('matricula', 'esPdf', 'modoNavegadorPdf'))->render();
            $opciones = new \Dompdf\Options();
            $opciones->set('isRemoteEnabled', true);
            $opciones->set('defaultFont', 'Times-Roman');
            $dompdf = new \Dompdf\Dompdf($opciones);
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return $dompdf->output();
        }

        throw new RuntimeException('No se encontró un motor PDF disponible.');
    }

    public function create(): View
    {
        $carreras = Carrera::where('anio_academico', 2027)->orderBy('nombre')->get();

        return view('matriculas.create', compact('carreras'));
    }

    public function store(StoreMatriculaRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $carrera = Carrera::findOrFail($datos['carrera_id']);

        $matricula = Matricula::create(array_merge($datos, [
            'carrera_nombre' => mb_strtoupper($carrera->nombre, 'UTF-8'),
            'anio_academico' => $carrera->anio_academico,
            'centro_tecnologico' => 'CENTRO TECNOLÓGICO OLOF PALME',
            'fecha_matricula' => now('America/Managua')->toDateString(),
        ]));

        return redirect()
            ->route('inicio')
            ->with('success', '¡Solicitud de matrícula enviada correctamente! Pronto recibirá su Hoja de Matrícula en PDF por WhatsApp.')
            ->with('matricula_recibida', [
                'participante' => $matricula->nombreCompleto(),
                'carrera' => $matricula->carrera_nombre,
                'telefono' => $matricula->telefono_celular,
                'fecha' => $matricula->fecha_matricula->format('d/m/Y'),
            ]);
    }
}