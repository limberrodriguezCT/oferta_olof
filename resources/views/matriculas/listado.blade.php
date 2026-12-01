<x-app-layout>
    @php
        $opcionesOrden = [
            'recientes' => 'Más recientes',
            'antiguas' => 'Más antiguas',
            'nombre' => 'Nombre',
        ];
        $listaErrores = session('errors')?->all() ?? [];
    @endphp

    <div class="w-full min-w-0 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col gap-5">

        <!-- Encabezado de la especialidad -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 border-l-8 border-l-[#003876] px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('matriculas.index', [], false) }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider text-[#0089D0] hover:text-[#003876] transition mb-1">
                    <span>← Volver a especialidades</span>
                </a>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl md:text-2xl font-black text-[#003876]">{{ $nombre }}</h1>
                    <span class="bg-blue-50 text-[#0089D0] border border-blue-200 text-xs font-extrabold px-2.5 py-0.5 rounded-full uppercase">
                        Oferta {{ $anio }}
                    </span>
                </div>
            </div>
            <div class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 text-right">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-gray-500">Total registradas</span>
                <span class="text-xl font-black text-[#003876]">{{ $matriculas->total() }}</span>
            </div>
        </div>

        @if (count($listaErrores))
            <div role="alert" class="bg-red-50 border border-red-200 p-4 rounded-xl text-red-700 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($listaErrores as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <p role="status" class="bg-green-50 text-green-800 border border-green-200 px-4 py-3 rounded-xl text-sm font-semibold">
                {{ session('success') }}
            </p>
        @endif

        @if (session('whatsapp_url'))
            <div role="status" class="bg-emerald-50 border-2 border-emerald-500 px-5 py-4 rounded-2xl flex flex-wrap items-center justify-between gap-4 shadow-sm">
                <div class="max-w-2xl">
                    <p class="font-extrabold text-emerald-900 text-sm md:text-base">Confirmación lista para {{ session('whatsapp_participante') }}</p>
                    <p class="text-xs md:text-sm text-emerald-800 mt-0.5">Se descargó el PDF oficial y se abrió WhatsApp. Solo adjunte el PDF recién descargado en el chat del estudiante.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if (session('pdf_download_url'))
                        <button type="button"
                                onclick="compartirPaqueteWhatsApp(this)"
                                data-pdf-url="{{ session('pdf_download_url') }}"
                                data-whatsapp-url="{{ session('whatsapp_url') }}"
                                data-filename="{{ session('pdf_filename', 'HOJA_MATRICULA.pdf') }}"
                                data-participante="{{ session('whatsapp_participante') }}"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs md:text-sm px-4 py-2.5 rounded-xl shadow transition">
                            Enviar PDF + Mensaje por WhatsApp
                        </button>
                    @endif
                </div>
            </div>
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    @if (session('pdf_download_url'))
                        const enlacePdf = document.createElement('a');
                        enlacePdf.href = @json(session('pdf_download_url'));
                        enlacePdf.download = @json(session('pdf_filename', 'HOJA_MATRICULA.pdf'));
                        document.body.appendChild(enlacePdf);
                        enlacePdf.click();
                        enlacePdf.remove();
                    @endif

                    setTimeout(() => {
                        window.open(@json(session('whatsapp_url')), '_blank', 'noopener');
                    }, 600);
                });
            </script>
        @endif

        <!-- Filtros compactos -->
        <form method="GET" action="{{ route('matriculas.listado', [], false) }}" class="min-w-0 bg-white px-5 py-4 rounded-2xl shadow-sm border border-gray-200 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-3">
            @foreach ($grupo as $clave => $valor)
                <input type="hidden" name="{{ $clave }}" value="{{ $valor }}">
            @endforeach

            <div class="md:col-span-2 lg:col-span-3">
                <label for="q" class="block text-[11px] font-extrabold uppercase tracking-wider text-[#003876] mb-1">Buscar participante</label>
                <input id="q" name="q" value="{{ $filtros['q'] ?? '' }}" placeholder="Nombre, apellidos, cédula, teléfono o correo" maxlength="120" class="w-full rounded-xl border-gray-300 py-2 text-sm focus:ring-[#0089D0] focus:border-[#0089D0]">
            </div>

            <div class="lg:col-span-1">
                <label for="desde" class="block text-[11px] font-extrabold uppercase tracking-wider text-[#003876] mb-1">Desde</label>
                <input type="date" id="desde" name="desde" value="{{ $filtros['desde'] ?? '' }}" class="w-full rounded-xl border-gray-300 py-2 text-sm">
            </div>

            <div class="lg:col-span-1">
                <label for="hasta" class="block text-[11px] font-extrabold uppercase tracking-wider text-[#003876] mb-1">Hasta</label>
                <input type="date" id="hasta" name="hasta" value="{{ $filtros['hasta'] ?? '' }}" class="w-full rounded-xl border-gray-300 py-2 text-sm">
            </div>

            <div class="lg:col-span-1">
                <label for="estado" class="block text-[11px] font-extrabold uppercase tracking-wider text-[#003876] mb-1">Estado</label>
                <select id="estado" name="estado" class="w-full rounded-xl border-gray-300 py-2 text-sm">
                    <option value="">Todos</option>
                    @foreach ($estados as $estadoValor => $estadoEtiqueta)
                        <option value="{{ $estadoValor }}" @selected(($filtros['estado'] ?? '') === $estadoValor)>{{ $estadoEtiqueta }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="vista" class="block text-[11px] font-extrabold uppercase tracking-wider text-[#003876] mb-1">Lectura</label>
                <select id="vista" name="vista" class="w-full rounded-xl border-gray-300 py-2 text-sm">
                    <option value="">Todas</option>
                    <option value="0" @selected((string) ($filtros['vista'] ?? '') === '0')>No vistas</option>
                    <option value="1" @selected((string) ($filtros['vista'] ?? '') === '1')>Vistas</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="orden" class="block text-[11px] font-extrabold uppercase tracking-wider text-[#003876] mb-1">Ordenar por</label>
                <select id="orden" name="orden" class="w-full rounded-xl border-gray-300 py-2 text-sm">
                    @foreach ($opcionesOrden as $ordenValor => $ordenEtiqueta)
                        <option value="{{ $ordenValor }}" @selected(($filtros['orden'] ?? 'recientes') === $ordenValor)>{{ $ordenEtiqueta }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 lg:col-span-2 flex items-end gap-2">
                <button class="flex-1 bg-[#0089D0] hover:bg-[#003876] text-white font-bold text-sm px-4 py-2 rounded-xl transition shadow-sm">
                    Filtrar
                </button>
                <a href="{{ route('matriculas.listado', $grupo, false) }}" class="border border-gray-300 bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold text-sm px-4 py-2 rounded-xl transition">
                    Limpiar
                </a>
            </div>
        </form>

        <!-- Tabla de Matrículas -->
        <div class="min-w-0 overflow-hidden bg-white rounded-2xl shadow-md border border-gray-200">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#003876] text-white text-xs uppercase tracking-wider">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">Participante</th>
                            <th scope="col" class="px-4 py-3.5">Contacto</th>
                            <th scope="col" class="px-4 py-3.5">Fecha</th>
                            <th scope="col" class="px-4 py-3.5">Seguimiento</th>
                            <th scope="col" class="px-5 py-3.5">Hoja Oficial y Envío</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse ($matriculas as $matricula)
                        @php
                            $urlWhatsapp = $matricula->whatsappConfirmacionUrl();
                            $urlPdfRelativa = route('matriculas.pdf', $matricula, false);
                            $urlPrintRelativa = route('matriculas.print', $matricula, false);
                        @endphp
                        <tr class="{{ $matricula->vista ? 'bg-white hover:bg-gray-50' : 'bg-blue-50/60 hover:bg-blue-50' }} transition">
                            <td class="px-5 py-3.5 align-middle">
                                <p class="font-extrabold text-[#003876] text-sm">{{ $matricula->nombreCompleto() }}</p>
                                @if ($matricula->documento_identidad)
                                    <p class="text-xs text-gray-500 mt-0.5">ID: {{ $matricula->documento_identidad }}</p>
                                @endif
                                <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-bold {{ $matricula->vista ? 'bg-gray-100 text-gray-600' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $matricula->vista ? 'Vista' : 'No vista' }}
                                    </span>
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-bold {{ $matricula->estado === 'confirmada' ? 'bg-emerald-100 text-emerald-800' : ($matricula->estado === 'cancelada' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $estados[$matricula->estado] ?? $matricula->estado }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 align-middle">
                                <p class="font-bold text-gray-800">{{ $matricula->telefono_celular }}</p>
                                @if ($matricula->correo)
                                    <p class="text-xs text-gray-500">{{ $matricula->correo }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-middle whitespace-nowrap text-gray-700 font-medium">
                                {{ $matricula->fecha_matricula->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3.5 align-middle">
                                <form method="POST" action="{{ route('matriculas.update', $matricula, false) }}" class="flex flex-col gap-1.5 min-w-[180px]">
                                    @csrf
                                    @method('PATCH')
                                    <div class="grid grid-cols-2 gap-1.5">
                                        <select name="vista" aria-label="Lectura de {{ $matricula->primer_nombre }}" class="rounded-lg text-xs py-1.5 border-gray-300">
                                            <option value="0" @selected(!$matricula->vista)>No vista</option>
                                            <option value="1" @selected($matricula->vista)>Vista</option>
                                        </select>
                                        <select name="estado" aria-label="Estado de {{ $matricula->primer_nombre }}" class="rounded-lg text-xs py-1.5 border-gray-300">
                                            @foreach ($estados as $estadoValor => $estadoEtiqueta)
                                                <option value="{{ $estadoValor }}" @selected($matricula->estado === $estadoValor)>{{ $estadoEtiqueta }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button class="bg-[#003876] hover:bg-[#0089D0] text-white text-xs rounded-lg px-3 py-1.5 font-bold transition">
                                        Guardar seguimiento
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 align-middle">
                                <div class="flex flex-col gap-1.5 min-w-[175px]">
                                    <div class="grid grid-cols-2 gap-1.5">
                                        <a href="{{ $urlPrintRelativa }}" target="_blank" rel="noopener" class="text-center whitespace-nowrap bg-[#0089D0] hover:bg-[#0074B2] text-white text-xs font-bold px-2.5 py-1.5 rounded-lg transition">
                                            Imprimir
                                        </a>
                                        <a href="{{ $urlPdfRelativa }}" class="text-center whitespace-nowrap bg-[#003876] hover:bg-slate-800 text-white text-xs font-bold px-2.5 py-1.5 rounded-lg transition">
                                            Bajar PDF
                                        </a>
                                    </div>
                                    @if ($matricula->estado === 'confirmada' && $urlWhatsapp)
                                        <button type="button"
                                                onclick="compartirPaqueteWhatsApp(this)"
                                                data-pdf-url="{{ $urlPdfRelativa }}"
                                                data-whatsapp-url="{{ $urlWhatsapp }}"
                                                data-filename="{{ $matricula->nombreArchivoPdf() }}"
                                                data-participante="{{ $matricula->nombreCompleto() }}"
                                                class="w-full text-center whitespace-nowrap bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition shadow-sm">
                                            Enviar PDF por WhatsApp
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-gray-500">No hay matrículas que coincidan con los filtros.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($matriculas->hasPages())
                <div class="px-5 py-4 border-t border-gray-200">{{ $matriculas->links() }}</div>
            @endif
        </div>
    </div>

    <script>
        async function compartirPaqueteWhatsApp(boton) {
            const pdfUrl = boton.dataset.pdfUrl;
            const whatsappUrl = boton.dataset.whatsappUrl;
            const filename = boton.dataset.filename || 'HOJA_MATRICULA.pdf';
            const textoOriginal = boton.textContent;

            boton.disabled = true;
            boton.textContent = 'Preparando paquete...';

            try {
                const respuesta = await fetch(pdfUrl, { credentials: 'same-origin' });
                const tipoContenido = respuesta.headers.get('content-type') || '';

                if (!respuesta.ok || !tipoContenido.includes('application/pdf')) {
                    const detalleError = await respuesta.text();
                    throw new Error(detalleError.slice(0, 220) || 'Respuesta inválida del servidor.');
                }

                const blob = await respuesta.blob();
                const archivoPdf = new File([blob], filename, { type: 'application/pdf' });
                const textoMensaje = decodeURIComponent((whatsappUrl.split('?text=')[1] || '').replace(/\+/g, ' '));

                if (navigator.canShare && navigator.canShare({ files: [archivoPdf] })) {
                    await navigator.share({
                        files: [archivoPdf],
                        title: 'Hoja de Matrícula Oficial',
                        text: textoMensaje,
                    });
                    return;
                }

                const urlTemporal = URL.createObjectURL(blob);
                const descarga = document.createElement('a');
                descarga.href = urlTemporal;
                descarga.download = filename;
                document.body.appendChild(descarga);
                descarga.click();
                descarga.remove();
                setTimeout(() => URL.revokeObjectURL(urlTemporal), 10000);

                window.open(whatsappUrl, '_blank', 'noopener');
            } catch (error) {
                alert('Error al generar el PDF: ' + error.message);
            } finally {
                boton.disabled = false;
                boton.textContent = textoOriginal;
            }
        }
    </script>
</x-app-layout>