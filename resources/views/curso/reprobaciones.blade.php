@extends('layouts.navhorizontal')

@section('content')
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#005edb',
                        secondary: '#00875a',
                        error: '#ba1a1a',
                        'error-container': '#ffdad6',
                        'on-error-container': '#93000a',
                        'surface-container-low': '#f2f3ff',
                        'surface-container-lowest': '#ffffff',
                        'on-surface': '#131b2e',
                        outline: '#737785',
                    }
                }
            }
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />

    <main class="flex-1 overflow-y-auto p-6">
        <div class="mx-auto flex w-full max-w-[1720px] flex-col gap-4">
            <section class="rounded-lg bg-white p-5 shadow-sm">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                    <div>
                        <div class="mb-1 flex items-center gap-2 text-xs">
                            <span class="inline-flex items-center gap-1 rounded bg-error-container px-2.5 py-1 font-semibold text-on-error-container">
                                <span class="material-symbols-outlined text-[15px]">error</span>
                                ALERTA ACADÉMICA - CIERRE ANUAL
                            </span>
                            <span class="text-outline">Calificaciones consolidadas de 3 trimestres</span>
                        </div>
                        <h1 class="text-2xl font-bold tracking-tight text-on-surface">Estudiantes reprobados con promedio final</h1>
                        <p class="mt-1 text-sm text-outline">Estudiantes con una o más materias cuyo promedio final es menor a 51 puntos.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <button id="abrirPromediosMasivos" type="button"
                            class="inline-flex items-center gap-1.5 rounded bg-secondary px-3.5 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-green-800">
                            <span class="material-symbols-outlined text-[18px]">edit_note</span>
                            Promedios históricos
                        </button>
                        <div class="flex items-center gap-3 rounded bg-surface-container-low px-4 py-2">
                            <div>
                                <span class="block text-[11px] uppercase tracking-wider text-outline">Curso seleccionado</span>
                                <span class="font-semibold text-on-surface">{{ $curso->display_name }}</span>
                            </div>
                            <div class="h-8 w-px bg-slate-300"></div>
                            <div>
                                <span class="block text-[11px] uppercase tracking-wider text-outline">En riesgo crítico</span>
                                <span class="font-mono font-bold text-error">
                                    {{ $estudiantes->count() }} casos
                                    <span class="text-xs font-normal text-outline">/ {{ $totalAlumnos }} alumnos</span>
                                </span>
                            </div>
                        </div>
                        <button id="printReprobaciones" type="button"
                            class="inline-flex items-center gap-1.5 rounded bg-surface-container-low px-3.5 py-2 text-sm font-medium text-on-surface shadow-sm transition hover:bg-slate-200">
                            <span class="material-symbols-outlined text-[18px]">print</span>
                            Imprimir
                        </button>
                        <a href="{{ route('curso.reprobaciones.centralizador', $curso->id) }}" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-1.5 rounded bg-primary px-3.5 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-800">
                            <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
                            PDF centralizador
                        </a>
                        <a href="{{ route('curso.reprobaciones.centralizador.excel', $curso->id) }}"
                            class="inline-flex items-center gap-1.5 rounded bg-emerald-700 px-3.5 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-emerald-800">
                            <span class="material-symbols-outlined text-[18px]">table_view</span>
                            Generar Excel Centralizador
                        </a>
                    </div>
                </div>
            </section>

            <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
                <section class="flex flex-col xl:col-span-9">
                    <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 bg-surface-container-low px-4 py-3">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary">table_chart</span>
                                <span class="font-semibold text-on-surface">Nómina de materias no promovidas</span>
                                <span class="ml-1 rounded bg-error px-2 py-0.5 text-xs font-bold text-white">Promedio &lt; 51 pts</span>
                            </div>
                            <span class="text-sm text-outline">
                                Gestión escolar:
                                <strong class="font-mono text-on-surface">{{ $gestion?->anio ?? 'Sin gestión activa' }}</strong>
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse text-left">
                                <thead>
                                    <tr class="bg-primary text-white">
                                        <th class="w-12 px-3 py-3 text-center text-xs uppercase tracking-wider">No</th>
                                        <th class="min-w-[210px] px-4 py-3 text-xs uppercase tracking-wider">Estudiante</th>
                                        <th class="min-w-[220px] px-4 py-3 text-xs uppercase tracking-wider">Materia / Docente</th>
                                        <th class="w-16 px-3 py-3 text-center text-xs uppercase tracking-wider">1er</th>
                                        <th class="w-16 px-3 py-3 text-center text-xs uppercase tracking-wider">2do</th>
                                        <th class="w-16 px-3 py-3 text-center text-xs uppercase tracking-wider">3er</th>
                                        <th class="w-32 bg-blue-700 px-4 py-3 text-center text-xs uppercase tracking-wider">Promedio final</th>
                                        <th class="w-52 px-4 py-3 text-center text-xs uppercase tracking-wider">Acción</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm text-on-surface">
                                    @forelse ($estudiantes as $estudiante)
                                        @foreach ($estudiante['materias'] as $indiceMateria => $materia)
                                            <tr class="border-b border-slate-100 transition-colors hover:bg-slate-50">
                                                @if ($indiceMateria === 0)
                                                    <td rowspan="{{ $estudiante['materias']->count() }}"
                                                        class="bg-surface-container-low px-3 py-3 text-center align-middle font-mono text-outline">
                                                        {{ str_pad($loop->parent->iteration, 2, '0', STR_PAD_LEFT) }}
                                                    </td>
                                                    <td rowspan="{{ $estudiante['materias']->count() }}"
                                                        class="bg-slate-50 px-4 py-3 align-middle">
                                                        <div class="flex flex-col">
                                                            <span class="font-bold uppercase leading-tight">{{ $estudiante['nombre'] }}</span>
                                                            @if ($estudiante['rude'])
                                                                <span class="mt-1 font-mono text-[11px] text-outline">RUDE: {{ $estudiante['rude'] }}</span>
                                                            @endif
                                                            <span class="mt-1 inline-flex items-center gap-1 text-[11px] font-medium text-error">
                                                                <span class="h-1.5 w-1.5 rounded-full bg-error"></span>
                                                                {{ $estudiante['materias']->count() }}
                                                                {{ $estudiante['materias']->count() === 1 ? 'materia reprobada' : 'materias reprobadas' }}
                                                            </span>
                                                        </div>
                                                    </td>
                                                @endif
                                                <td class="px-4 py-2.5 align-middle">
                                                    <div class="font-medium">{{ $materia['materia'] }}</div>
                                                    <div class="text-xs text-outline">Prof. {{ $materia['profesor'] }}</div>
                                                </td>
                                                @foreach ([1, 2, 3] as $periodo)
                                                    <td class="px-3 py-2.5 text-center align-middle font-mono {{ ($materia['notas'][$periodo] ?? null) !== null && $materia['notas'][$periodo] < 51 ? 'font-semibold text-error' : '' }}">
                                                        {{ ($materia['notas'][$periodo] ?? null) !== null ? round($materia['notas'][$periodo]) : '—' }}
                                                    </td>
                                                @endforeach
                                                <td class="bg-red-50 px-4 py-2.5 text-center align-middle">
                                                    <span class="inline-block rounded bg-error-container px-3 py-1 font-mono text-sm font-bold text-on-error-container">
                                                        {{ round($materia['promedio_final']) }} pts
                                                    </span>
                                                </td>
                                                @if ($indiceMateria === 0)
                                                    <td rowspan="{{ $estudiante['materias']->count() }}"
                                                        class="bg-white px-4 py-3 text-center align-middle">
                                                        <button type="button"
                                                            class="btn-ver-boletin inline-flex w-full items-center justify-center gap-1.5 rounded bg-secondary px-3 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-green-800"
                                                            data-id-estudiante="{{ $estudiante['id'] }}">
                                                            <span class="material-symbols-outlined text-[17px]">description</span>
                                                            <span>Boletín de calificaciones</span>
                                                        </button>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    @empty
                                        <tr>
                                            <td colspan="8" class="px-4 py-12 text-center text-sm text-outline">
                                                No hay estudiantes con promedio final reprobado en este curso y gestión.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="flex flex-col items-center justify-between gap-3 bg-surface-container-low p-4 text-sm md:flex-row">
                            <span class="inline-flex items-center gap-2 text-outline">
                                <span class="h-3 w-3 rounded bg-error-container"></span>
                                Reprobado definitivo (&lt; 51 pts)
                            </span>
                            <span class="text-outline">Total de materias reprobadas:
                                <strong class="text-on-surface">{{ $totalMateriasReprobadas }}</strong>
                            </span>
                        </div>
                    </div>
                </section>

                <aside class="flex flex-col gap-4 xl:col-span-3">
                    <div class="rounded-lg bg-white p-5 text-center shadow-sm">
                        <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-blue-100 text-primary">
                            <span class="material-symbols-outlined text-[32px]">school</span>
                        </div>
                        <h2 class="font-bold uppercase tracking-tight text-on-surface">Unidad Educativa Cristiano</h2>
                        <p class="text-lg font-bold text-primary">"Vida Nueva"</p>
                        <div class="mt-3 rounded bg-surface-container-low px-2 py-2 text-xs text-outline">
                            <span class="block font-semibold text-on-surface">{{ $curso->display_name }}</span>
                            <span>Gestión {{ $gestion?->anio ?? 'Sin gestión activa' }}</span>
                        </div>
                    </div>
                    <div class="rounded-lg bg-white p-5 shadow-sm">
                        <h3 class="mb-3 text-sm font-bold uppercase tracking-wider text-on-surface">Resumen del curso</h3>
                        <dl class="space-y-2 text-sm">
                            <div class="flex justify-between gap-3">
                                <dt class="text-outline">Estudiantes inscritos</dt>
                                <dd class="font-mono font-semibold text-on-surface">{{ $totalAlumnos }}</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-outline">Estudiantes reprobados</dt>
                                <dd class="font-mono font-bold text-error">{{ $estudiantes->count() }}</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-outline">Materias reprobadas</dt>
                                <dd class="font-mono font-bold text-error">{{ $totalMateriasReprobadas }}</dd>
                            </div>
                        </dl>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <div id="boletinModal" aria-labelledby="boletinTitulo" aria-modal="true" aria-hidden="true"
        class="invisible pointer-events-none fixed inset-0 z-[9999] flex items-center justify-center overflow-y-auto bg-slate-900/60 p-2 font-[poppins] opacity-0 backdrop-blur-sm transition-opacity duration-300 sm:p-4"
        role="dialog" tabindex="-1">
        <div class="my-auto flex max-h-[92vh] w-full max-w-6xl translate-y-4 scale-95 flex-col overflow-hidden rounded-xl border border-slate-200 bg-white opacity-0 shadow-2xl transition-all duration-300">
            <header class="flex flex-shrink-0 items-center justify-between bg-[#005edb] px-6 py-4 text-white shadow-sm">
                <div>
                    <h2 id="boletinTitulo" class="text-base font-bold">Boletín de calificaciones</h2>
                    <p id="boletinSubtitulo" class="mt-0.5 text-xs text-blue-100">Cargando datos...</p>
                </div>
                <button id="closeBoletinModal" type="button" aria-label="Cerrar"
                    class="rounded-lg p-2 text-blue-100 transition-colors hover:bg-white/10 hover:text-white">&times;</button>
            </header>
            <div class="print-area flex-1 space-y-5 overflow-y-auto bg-slate-50/50 p-4 sm:p-6">
                <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2 md:grid-cols-4">
                        <div class="sm:col-span-2">
                            <span class="mb-0.5 block text-slate-400">Estudiante:</span>
                            <div class="flex items-center gap-2 text-sm font-bold text-slate-900">
                                <span id="boletinCodigo" class="font-medium text-slate-500">—</span>
                                <span id="boletinEstudiante">Cargando...</span>
                            </div>
                        </div>
                        <div><span class="mb-0.5 block text-slate-400">Código RUDE:</span><span id="boletinRude" class="font-mono font-semibold text-slate-800">—</span></div>
                        <div><span class="mb-0.5 block text-slate-400">Estado de Gestión:</span><span id="boletinEstado" class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-semibold">Cargando...</span></div>
                        <div><span class="mb-0.5 block text-slate-400">Curso y Paralelo:</span><span id="boletinCurso" class="font-semibold text-slate-800">—</span></div>
                        <div><span class="mb-0.5 block text-slate-400">Nivel Educativo:</span><span id="boletinNivel" class="font-medium text-slate-700">—</span></div>
                        <div><span class="mb-0.5 block text-slate-400">Turno:</span><span id="boletinTurno" class="font-medium text-slate-700">—</span></div>
                    </div>
                </section>
                <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] text-left text-xs">
                            <thead class="border-b border-slate-200 bg-slate-100/90 text-[11px] uppercase tracking-wider text-slate-700">
                                <tr>
                                    <th class="px-4 py-2.5">Área / Asignatura</th>
                                    <th class="px-3 py-2.5">Docente</th>
                                    <th class="w-16 px-2 py-2.5 text-center">1er T.</th>
                                    <th class="w-16 px-2 py-2.5 text-center">2do T.</th>
                                    <th class="w-16 px-2 py-2.5 text-center">3er T.</th>
                                    <th class="w-24 px-3 py-2.5 text-center">Promedio</th>
                                </tr>
                            </thead>
                            <tbody id="boletinBody" class="divide-y divide-slate-100 bg-white"></tbody>
                        </table>
                    </div>
                </section>
                <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                    <div class="flex items-center gap-3 rounded-lg border border-slate-200 bg-white p-3">
                        <span id="boletinPromedio" class="flex h-10 w-10 items-center justify-center rounded-lg border border-blue-100 bg-blue-50 text-sm font-bold text-blue-700">—</span>
                        <div><span class="block text-[11px] text-slate-400">Promedio general</span><span class="text-xs font-bold text-slate-800">Escala 1 a 100</span></div>
                    </div>
                    <div class="flex items-center gap-3 rounded-lg border border-slate-200 bg-white p-3">
                        <span id="boletinAprobadas" class="flex h-10 w-10 items-center justify-center rounded-lg border border-emerald-100 bg-emerald-50 text-sm font-bold text-emerald-700">— / —</span>
                        <div><span class="block text-[11px] text-slate-400">Materias aprobadas</span><span id="boletinPorcentaje" class="text-xs font-bold text-slate-800">—</span></div>
                    </div>
                    <div class="flex items-center gap-3 rounded-lg border border-slate-200 bg-white p-3">
                        <span id="boletinReprobadas" class="flex h-10 w-10 items-center justify-center rounded-lg border border-rose-100 bg-rose-50 text-sm font-bold text-rose-700">—</span>
                        <div><span class="block text-[11px] text-slate-400">En riesgo / reprobadas</span><span id="boletinRiesgo" class="text-xs font-bold text-rose-600">—</span></div>
                    </div>
                </div>
                <div class="flex items-start gap-2.5 rounded-lg border border-amber-200 bg-amber-50/70 p-3 text-xs">
                    <span class="font-bold text-amber-900">Observaciones pedagógicas:</span>
                    <p id="boletinObservaciones" class="leading-relaxed text-amber-800">Cargando observaciones...</p>
                </div>
            </div>
            <footer class="flex flex-shrink-0 flex-wrap items-center justify-between gap-3 border-t border-slate-200 bg-slate-50 px-6 py-3.5">
                <button id="closeBoletinModalFooter" type="button" class="rounded border border-slate-300 bg-white px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">Cerrar</button>
                <button id="btnImprimirBoletin" type="button" class="rounded bg-[#00875a] px-4 py-2 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-[#00754e]">Imprimir boletín</button>
            </footer>
        </div>
    </div>

    <div id="historialMasivoModal" aria-labelledby="historialMasivoTitulo" aria-modal="true" aria-hidden="true"
        class="invisible pointer-events-none fixed inset-0 z-[10000] flex items-center justify-center overflow-y-auto bg-slate-900/60 p-2 opacity-0 backdrop-blur-sm transition-opacity duration-300 sm:p-4"
        role="dialog" tabindex="-1">
        <div class="my-auto flex max-h-[92vh] w-full max-w-6xl translate-y-4 scale-95 flex-col overflow-hidden rounded-xl border border-slate-200 bg-white opacity-0 shadow-2xl transition-all duration-300">
            <header class="flex flex-shrink-0 items-center justify-between bg-[#8B00FF] px-6 py-4 text-white">
                <div>
                    <h2 id="historialMasivoTitulo" class="text-base font-bold">Promedios históricos del curso</h2>
                    <p class="mt-1 text-xs text-purple-100">{{ $curso->display_name }} · Gestión {{ $gestion?->anio ?? 'activa' }}</p>
                </div>
                <button id="cerrarHistorialMasivo" type="button" aria-label="Cerrar"
                    class="rounded-lg p-2 text-purple-100 hover:bg-white/10 hover:text-white">&times;</button>
            </header>
            <div class="flex-1 space-y-4 overflow-auto bg-slate-50 p-4 sm:p-6">
                <div class="flex flex-col justify-between gap-3 rounded-lg border border-slate-200 bg-white p-4 sm:flex-row sm:items-end">
                    <label class="flex w-full flex-col gap-1 text-sm font-medium text-slate-700 sm:max-w-md">
                        Materia
                        <select id="historialMasivoMateria" class="rounded-md border-slate-300 text-sm focus:border-purple-500 focus:ring-purple-500">
                            <option value="">Cargando materias...</option>
                        </select>
                    </label>
                    <p class="text-xs text-slate-500">Los campos vacíos no modifican promedios existentes. El promedio 2026 se muestra automáticamente y no es editable.</p>
                </div>
                <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
                    <table class="w-full min-w-[760px] text-sm">
                        <thead class="bg-slate-100 text-center text-xs uppercase tracking-wider text-slate-600">
                            <tr>
                                <th class="px-4 py-3 text-left">Estudiante</th>
                                <th class="w-36 px-3 py-3">Gestión 2024</th>
                                <th class="w-36 px-3 py-3">Gestión 2025</th>
                                <th class="w-36 px-3 py-3">Promedio 2026</th>
                            </tr>
                        </thead>
                        <tbody id="historialMasivoFilas" class="divide-y divide-slate-100">
                            <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Seleccione una materia para cargar estudiantes.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 bg-white px-6 py-4">
                <div id="historialMasivoAlerta" class="hidden rounded-md border px-3 py-2 text-xs" role="status" aria-live="polite"></div>
                <div class="ml-auto flex gap-2">
                    <button id="cerrarHistorialMasivoFooter" type="button" class="rounded border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Cerrar</button>
                    <button id="guardarHistorialMasivo" type="button" disabled class="rounded bg-[#8B00FF] px-4 py-2 text-sm font-semibold text-white hover:bg-purple-800 disabled:cursor-not-allowed disabled:opacity-50">Guardar promedios</button>
                </div>
            </footer>
        </div>
    </div>

    <style>
        .boletin-score-low {
            color: #b91c1c;
            font-weight: 700;
        }

        @media print {
            body.printing-boletin * {
                visibility: hidden;
            }

            body.printing-boletin #boletinModal,
            body.printing-boletin #boletinModal * {
                visibility: visible;
            }

            body.printing-boletin #boletinModal {
                position: static;
                display: block !important;
                background: white;
                opacity: 1;
            }

            body.printing-boletin #boletinModal .print-area {
                max-height: none;
                overflow: visible;
            }
        }
    </style>

    <script>
        (() => {
            const boletinUrlTemplate = @json(route('boletin.obtener', ['idEstudiante' => '__STUDENT_ID__', 'id_curso' => $curso->id]));
            const modal = document.getElementById('boletinModal');
            const modalPanel = modal.firstElementChild;
            const body = document.getElementById('boletinBody');
            const titulo = document.getElementById('boletinTitulo');
            const subtitulo = document.getElementById('boletinSubtitulo');
            const historialModal = document.getElementById('historialMasivoModal');
            const historialPanel = historialModal.firstElementChild;
            const historialMateria = document.getElementById('historialMasivoMateria');
            const historialFilas = document.getElementById('historialMasivoFilas');
            const historialAlerta = document.getElementById('historialMasivoAlerta');
            const historialGuardar = document.getElementById('guardarHistorialMasivo');
            const historialUrl = @json(route('curso.historial-bth-masivo.obtener', ['idCurso' => $curso->id]));
            const historialActualizarUrl = @json(route('curso.historial-bth-masivo.actualizar', ['idCurso' => $curso->id]));
            let estudiantesMasivos = [];
            let materiaMasivaId = null;

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, character => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;',
                })[character]);
            }

            function formatNota(value) {
                if (value === null || value === undefined || value === '') {
                    return '—';
                }

                const nota = Number(value);
                return Number.isFinite(nota) ? String(Number.isInteger(nota) ? nota : nota.toFixed(1)) : escapeHtml(value);
            }

            function mostrarModal(elemento, panel) {
                elemento.classList.remove('invisible', 'pointer-events-none', 'opacity-0');
                elemento.classList.add('opacity-100');
                elemento.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
                requestAnimationFrame(() => {
                    panel.classList.remove('translate-y-4', 'scale-95', 'opacity-0');
                    panel.classList.add('translate-y-0', 'scale-100', 'opacity-100');
                });
                elemento.focus();
            }

            function cerrarModal(elemento, panel) {
                elemento.classList.remove('opacity-100');
                elemento.classList.add('opacity-0', 'pointer-events-none');
                panel.classList.remove('translate-y-0', 'scale-100', 'opacity-100');
                panel.classList.add('translate-y-4', 'scale-95', 'opacity-0');
                elemento.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
                window.setTimeout(() => {
                    if (elemento.getAttribute('aria-hidden') === 'true') {
                        elemento.classList.add('invisible');
                    }
                }, 300);
            }

            function actualizarResumen(estudiante, asignaciones) {
                const promedios = asignaciones
                    .map(asignacion => Number(asignacion.promedio_final))
                    .filter(Number.isFinite);
                const aprobadas = promedios.filter(nota => nota >= 51).length;
                const reprobadas = promedios.length - aprobadas;
                const promedio = promedios.length
                    ? (promedios.reduce((suma, nota) => suma + nota, 0) / promedios.length).toFixed(1)
                    : '—';
                const estados = {
                    E: ['Efectivo', 'border-emerald-200 bg-emerald-100 text-emerald-700'],
                    R: ['Retirado', 'border-rose-200 bg-rose-100 text-rose-700'],
                    A: ['Abandono', 'border-slate-200 bg-slate-100 text-slate-700'],
                };
                const estado = estados[estudiante.estado] || ['No registrado', 'border-slate-200 bg-slate-100 text-slate-700'];
                const estadoElemento = document.getElementById('boletinEstado');
                estadoElemento.textContent = estado[0];
                estadoElemento.className = `inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-semibold ${estado[1]}`;
                document.getElementById('boletinCodigo').textContent = estudiante.id || '—';
                document.getElementById('boletinEstudiante').textContent = estudiante.nombre_completo || 'Estudiante';
                document.getElementById('boletinRude').textContent = estudiante.rude || 'No registrado';
                document.getElementById('boletinCurso').textContent = estudiante.curso || 'Sin curso asignado';
                document.getElementById('boletinNivel').textContent = estudiante.nivel || 'No disponible';
                document.getElementById('boletinTurno').textContent = estudiante.turno || 'No disponible';
                document.getElementById('boletinPromedio').textContent = promedio;
                document.getElementById('boletinAprobadas').textContent = `${aprobadas} / ${promedios.length}`;
                document.getElementById('boletinPorcentaje').textContent = promedios.length
                    ? `${Math.round((aprobadas / promedios.length) * 100)}% de asignaturas`
                    : 'Sin calificaciones';
                document.getElementById('boletinReprobadas').textContent = reprobadas;
                document.getElementById('boletinRiesgo').textContent = reprobadas ? 'Atención prioritaria' : 'Sin materias reprobadas';
                const materiasEnRiesgo = asignaciones
                    .filter(asignacion => Number.isFinite(Number(asignacion.promedio_final)) && Number(asignacion.promedio_final) < 51)
                    .map(asignacion => asignacion.materia);
                document.getElementById('boletinObservaciones').textContent = estudiante.observacion?.trim()
                    || (materiasEnRiesgo.length
                        ? `Se recomienda reforzar las siguientes áreas: ${materiasEnRiesgo.join(', ')}.`
                        : 'No hay observaciones registradas para este estudiante.');
            }

            document.addEventListener('click', async event => {
                const button = event.target.closest('.btn-ver-boletin');
                if (button) {
                    const studentId = button.dataset.idEstudiante;
                    body.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Cargando boletín...</td></tr>';
                    titulo.textContent = 'Boletín de calificaciones';
                    subtitulo.textContent = 'Cargando datos...';
                    mostrarModal(modal, modalPanel);

                    try {
                        const url = boletinUrlTemplate.replace('__STUDENT_ID__', encodeURIComponent(studentId));
                        const response = await fetch(url, { headers: { Accept: 'application/json' } });
                        const data = await response.json();

                        if (!response.ok) {
                            throw new Error(data.error || 'No se pudo cargar el boletín.');
                        }

                        const estudiante = data.estudiante || {};
                        const asignaciones = data.asignaciones || [];
                        titulo.textContent = `Boletín de calificaciones · ${estudiante.nombre_completo || 'Estudiante'}`;
                        subtitulo.textContent = `${estudiante.curso || 'Sin curso'} · Gestión ${estudiante.gestion || 'Sin gestión'}`;
                        actualizarResumen(estudiante, asignaciones);

                        if (!asignaciones.length) {
                            body.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Este estudiante no tiene calificaciones registradas en este curso y gestión.</td></tr>';
                            return;
                        }

                        body.innerHTML = asignaciones.map(asignacion => {
                            const notas = asignacion.notas || {};
                            const celdasNotas = ['1', '2', '3'].map(periodo => {
                                const nota = notas[periodo];
                                const clase = nota !== null && nota !== undefined && nota < 51
                                    ? 'font-bold text-rose-600 bg-rose-50/60'
                                    : 'font-medium text-slate-700';
                                return `<td class="px-2 py-2.5 text-center ${clase}">${formatNota(nota)}</td>`;
                            }).join('');
                            const promedio = asignacion.promedio_final;

                            return `<tr class="transition-colors ${promedio !== null && promedio < 51 ? 'bg-rose-50/20 hover:bg-rose-50/40' : 'hover:bg-slate-50'}">
                                <td class="px-4 py-2.5 font-medium text-slate-900">${escapeHtml(asignacion.materia)}</td>
                                <td class="px-3 py-2.5 text-[11px] text-slate-500">Prof. ${escapeHtml(asignacion.profesor)}</td>
                                ${celdasNotas}
                                <td class="px-3 py-2.5 text-center font-bold ${promedio !== null && promedio < 51 ? 'text-rose-600' : 'text-slate-800'}">${formatNota(promedio)}</td>
                            </tr>`;
                        }).join('');
                    } catch (error) {
                        console.error('Error cargando boletín:', error);
                        body.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-red-600">No se pudo cargar el boletín. Intente de nuevo.</td></tr>';
                    }
                    return;
                }

                if (event.target === modal || event.target.closest('#closeBoletinModal, #closeBoletinModalFooter')) {
                    cerrarModal(modal, modalPanel);
                }
                if (event.target === historialModal || event.target.closest('#cerrarHistorialMasivo, #cerrarHistorialMasivoFooter')) {
                    cerrarModal(historialModal, historialPanel);
                }
            });

            async function cargarPromediosMasivos(idMateria = '') {
                historialFilas.innerHTML = '<tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Cargando listado del curso...</td></tr>';
                historialGuardar.disabled = true;
                ocultarAlertaMasiva();

                try {
                    const url = new URL(historialUrl, window.location.origin);
                    if (idMateria) {
                        url.searchParams.set('id_materia', idMateria);
                    }
                    const response = await fetch(url, { headers: { Accept: 'application/json' } });
                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.error || 'No se pudo cargar el listado del curso.');
                    }

                    const materiaActual = data.materia_seleccionada ? String(data.materia_seleccionada) : '';
                    if (!idMateria) {
                        historialMateria.innerHTML = data.materias.length
                            ? data.materias.map(materia => `<option value="${materia.id}">${escapeHtml(materia.nombre)}</option>`).join('')
                            : '<option value="">No hay materias asignadas</option>';
                    }
                    historialMateria.value = materiaActual;
                    materiaMasivaId = materiaActual;
                    estudiantesMasivos = data.estudiantes || [];

                    if (!materiaActual) {
                        historialFilas.innerHTML = '<tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Este curso no tiene materias asignadas en la gestión activa.</td></tr>';
                        return;
                    }
                    if (!estudiantesMasivos.length) {
                        historialFilas.innerHTML = '<tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">No hay estudiantes inscritos en este curso.</td></tr>';
                        return;
                    }

                    historialFilas.innerHTML = estudiantesMasivos.map(estudiante => `
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">${escapeHtml(estudiante.nombre)}</div>
                                <div class="mt-0.5 font-mono text-xs text-slate-500">${escapeHtml(estudiante.id)}</div>
                            </td>
                            ${[2024, 2025].map(anio => `<td class="px-3 py-2 text-center">
                                <input aria-label="Promedio ${anio} de ${escapeHtml(estudiante.nombre)}" type="number" min="0" max="100" step="1"
                                    value="${estudiante[`promedio_${anio}`] ?? ''}" data-estudiante-id="${escapeHtml(estudiante.id)}" data-anio="${anio}"
                                    class="w-24 rounded-md border-slate-300 text-center text-sm focus:border-purple-500 focus:ring-purple-500">
                            </td>`).join('')}
                            <td class="px-3 py-3 text-center font-semibold ${estudiante.promedio_2026 !== null && estudiante.promedio_2026 !== undefined ? 'text-slate-800' : 'text-slate-400'}"
                                title="${estudiante.promedio_2026_automatico ? 'Calculado automáticamente con los tres trimestres' : (estudiante.promedio_2026 !== null && estudiante.promedio_2026 !== undefined ? 'Promedio histórico registrado' : 'Promedio no disponible')}">
                                ${formatNota(estudiante.promedio_2026)}
                            </td>
                        </tr>`).join('');
                    historialGuardar.disabled = false;
                } catch (error) {
                    console.error('Error cargando promedios masivos:', error);
                    historialFilas.innerHTML = `<tr><td colspan="4" class="px-4 py-8 text-center text-red-600">${escapeHtml(error.message)}</td></tr>`;
                    mostrarAlertaMasiva(error.message, true);
                }
            }

            function mostrarAlertaMasiva(mensaje, error = false) {
                historialAlerta.className = `rounded-md border px-3 py-2 text-xs ${error ? 'border-red-200 bg-red-50 text-red-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700'}`;
                historialAlerta.textContent = mensaje;
            }

            function ocultarAlertaMasiva() {
                historialAlerta.className = 'hidden rounded-md border px-3 py-2 text-xs';
                historialAlerta.textContent = '';
            }

            document.getElementById('abrirPromediosMasivos').addEventListener('click', () => {
                mostrarModal(historialModal, historialPanel);
                cargarPromediosMasivos();
            });
            historialMateria.addEventListener('change', () => cargarPromediosMasivos(historialMateria.value));
            historialGuardar.addEventListener('click', async () => {
                const estudiantes = estudiantesMasivos.map(estudiante => {
                    const promedios = {};
                    historialFilas.querySelectorAll(`[data-estudiante-id="${CSS.escape(estudiante.id)}"]`).forEach(input => {
                        promedios[input.dataset.anio] = input.value === '' ? null : input.value;
                    });
                    return { id_estudiante: estudiante.id, ...promedios };
                });

                historialGuardar.disabled = true;
                historialGuardar.textContent = 'Guardando...';
                ocultarAlertaMasiva();
                try {
                    const response = await fetch(historialActualizarUrl, {
                        method: 'PUT',
                        headers: {
                            Accept: 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({ id_materia: materiaMasivaId, estudiantes }),
                    });
                    const data = await response.json();

                    if (!response.ok) {
                        const validationError = data.errors ? Object.values(data.errors).flat()[0] : null;
                        throw new Error(validationError || data.error || data.message || 'No se pudieron guardar los promedios.');
                    }

                    await cargarPromediosMasivos(materiaMasivaId);
                    mostrarAlertaMasiva(data.message || 'Los promedios se guardaron correctamente.');
                } catch (error) {
                    console.error('Error guardando promedios masivos:', error);
                    mostrarAlertaMasiva(error.message, true);
                } finally {
                    historialGuardar.disabled = false;
                    historialGuardar.textContent = 'Guardar promedios';
                }
            });

            document.getElementById('btnImprimirBoletin').addEventListener('click', () => {
                document.body.classList.add('printing-boletin');
                window.print();
            });
            window.addEventListener('afterprint', () => document.body.classList.remove('printing-boletin'));
            document.getElementById('printReprobaciones').addEventListener('click', () => window.print());
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    if (modal.getAttribute('aria-hidden') === 'false') {
                        cerrarModal(modal, modalPanel);
                    }
                    if (historialModal.getAttribute('aria-hidden') === 'false') {
                        cerrarModal(historialModal, historialPanel);
                    }
                }
            });
        })();
    </script>
@endsection
