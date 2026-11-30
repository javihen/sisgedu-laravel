@extends('layouts.navhorizontal')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&amp;family=JetBrains+Mono:wght@400;500;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        @layer base {

            html,
            body {
                margin: 0;
                padding: 0;
            }

            body {
                overscroll-behavior: none;
            }

            main>:first-child {
                margin-top: 0 !important;
            }

            main>:last-child {
                margin-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "inverse-on-surface": "#eef0ff",
                        "primary-container": "#0056d2",
                        "on-secondary-fixed": "#002113",
                        "tertiary": "#6e3900",
                        "on-surface": "#131b2e",
                        "inverse-surface": "#283044",
                        "tertiary-fixed-dim": "#ffb77d",
                        "on-primary-fixed-variant": "#0040a1",
                        "primary-fixed": "#dae2ff",
                        "on-tertiary-fixed-variant": "#6e3900",
                        "inverse-primary": "#b2c5ff",
                        "secondary": "#006c47",
                        "on-error-container": "#93000a",
                        "secondary-container": "#8af5be",
                        "on-primary": "#ffffff",
                        "outline": "#737785",
                        "surface-dim": "#d2d9f4",
                        "background": "#faf8ff",
                        "surface-variant": "#dae2fd",
                        "on-secondary-container": "#00714b",
                        "surface-container-highest": "#dae2fd",
                        "secondary-fixed-dim": "#71dba6",
                        "primary": "#0040a1",
                        "error": "#ba1a1a",
                        "on-secondary-fixed-variant": "#005235",
                        "tertiary-container": "#914d00",
                        "on-tertiary-container": "#ffd0ad",
                        "surface-container-lowest": "#ffffff",
                        "secondary-fixed": "#8df7c1",
                        "on-surface-variant": "#424654",
                        "on-background": "#131b2e",
                        "tertiary-fixed": "#ffdcc3",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed": "#2f1500",
                        "surface-tint": "#0056d2",
                        "primary-fixed-dim": "#b2c5ff",
                        "on-secondary": "#ffffff",
                        "surface-container": "#eaedff",
                        "on-error": "#ffffff",
                        "surface-bright": "#faf8ff",
                        "surface": "#faf8ff",
                        "on-primary-container": "#ccd8ff",
                        "surface-container-high": "#e2e7ff",
                        "outline-variant": "#c3c6d6",
                        "on-tertiary": "#ffffff",
                        "surface-container-low": "#f2f3ff",
                        "on-primary-fixed": "#001847"
                    },
                    borderRadius: {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    spacing: {
                        "table-row-compact": "0.25rem",
                        "table-row-standard": "0.5rem",
                        "gutter-lg": "1.5rem",
                        "gutter-md": "1rem",
                        "inset-card": "1.25rem",
                        "margin-page": "1.5rem",
                        "gutter-sm": "0.75rem"
                    },
                    fontFamily: {
                        "label-md": ["Public Sans"],
                        "body-md": ["Public Sans"],
                        "headline-lg": ["Public Sans"],
                        "display": ["Public Sans"],
                        "data-mono-bold": ["JetBrains Mono"],
                        "body-sm": ["Public Sans"],
                        "label-lg": ["Public Sans"],
                        "headline-lg-mobile": ["Public Sans"],
                        "headline-sm": ["Public Sans"],
                        "headline-md": ["Public Sans"],
                        "body-lg": ["Public Sans"],
                        "data-mono": ["JetBrains Mono"]
                    },
                    fontSize: {
                        "label-md": ["0.75rem", {
                            "lineHeight": "1rem",
                            "letterSpacing": "0.02em",
                            "fontWeight": "500"
                        }],
                        "body-md": ["0.875rem", {
                            "lineHeight": "1.25rem",
                            "fontWeight": "400"
                        }],
                        "headline-lg": ["1.5rem", {
                            "lineHeight": "2rem",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "600"
                        }],
                        "display": ["2rem", {
                            "lineHeight": "2.5rem",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "data-mono-bold": ["0.8125rem", {
                            "lineHeight": "1rem",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "700"
                        }],
                        "body-sm": ["0.75rem", {
                            "lineHeight": "1rem",
                            "fontWeight": "400"
                        }],
                        "label-lg": ["0.875rem", {
                            "lineHeight": "1.25rem",
                            "fontWeight": "500"
                        }],
                        "headline-lg-mobile": ["1.25rem", {
                            "lineHeight": "1.75rem",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "600"
                        }],
                        "headline-sm": ["1.125rem", {
                            "lineHeight": "1.5rem",
                            "fontWeight": "600"
                        }],
                        "headline-md": ["1.25rem", {
                            "lineHeight": "1.75rem",
                            "fontWeight": "600"
                        }],
                        "body-lg": ["1rem", {
                            "lineHeight": "1.5rem",
                            "fontWeight": "400"
                        }],
                        "data-mono": ["0.8125rem", {
                            "lineHeight": "1rem",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "500"
                        }]
                    }
                }
            }
        }
    </script>
    <div class=" w-[calc(100%)] absolute" style="font-family: 'poppins'">
        <main class="w-full  min-h-screen">
            <div class="flex flex-col w-full">
                <div class="p-margin-page space-y-gutter-lg max-w-[1720px] mx-auto w-full">
                    <!-- Header Section with Search and Fast Actions -->
                    <div
                        class="flex flex-col xl:flex-row xl:items-center justify-between gap-gutter-md bg-surface-container-lowest p-gutter-lg rounded-xl shadow-sm">
                        <div class="flex flex-col gap-1">
                            <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">
                                Panel de Gestión y Navegación de Cursos
                            </h1>
                            <p class="font-body-md text-body-md text-on-surface-variant">
                                Unidad Educativa Cristiano "Vida Nueva" • Gestión Académica 2026
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <!-- Turn Filter Selector -->
                            <div class="flex items-center bg-surface-container-low p-1 rounded-lg">
                                <button
                                    class="px-3 py-1.5 rounded-lg bg-surface-container-lowest font-label-md text-label-md font-semibold text-primary shadow-sm transition-all flex items-center gap-1.5"
                                    id="btnTurnoManana" type="button" aria-pressed="true">
                                    <span class="material-symbols-outlined text-[16px]">light_mode</span>
                                    Mañana
                                </button>
                                <button
                                    class="px-3 py-1.5 rounded-lg text-on-surface-variant font-label-md text-label-md font-medium hover:text-on-surface transition-all flex items-center gap-1.5"
                                    id="btnTurnoTarde" type="button" aria-pressed="false">
                                    <span class="material-symbols-outlined text-[16px]">wb_twilight</span>
                                    Tarde
                                </button>
                            </div>
                            <!-- Export General Report Button -->
                            <a href="{{ route('curso.reporte-matricula') }}"
                                class="h-10 px-4 bg-secondary text-on-secondary font-label-lg text-label-lg rounded-lg shadow-sm hover:opacity-95 transition-all flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">download_for_offline</span>
                                <span>Reporte General de Matrícula</span>
                            </a>
                        </div>
                    </div>

                    <!-- Multi-level Navigation Tabs -->
                    <div
                        class="flex flex-col md:flex-row md:items-center justify-between gap-3 bg-surface-container-lowest p-2 rounded-xl shadow-sm">
                        <div class="flex flex-wrap items-center gap-2" id="levelTabsContainer">
                            <!-- Tab Todos -->
                            <button
                                class="level-tab px-4 py-2 rounded-lg font-label-lg text-label-lg transition-all text-on-surface-variant hover:bg-surface-container-high font-medium"
                                data-filter="todos" type="button">
                                <span>Todos los Niveles</span>
                                <span
                                    class="ml-1.5 px-2 py-0.5 rounded-full bg-surface-container text-outline font-data-mono text-data-mono">{{ number_format($totalEstudiantes) }}</span>
                            </button>
                            <!-- Tab Inicial -->
                            <button
                                class="level-tab px-4 py-2 rounded-lg font-label-lg text-label-lg transition-all text-on-surface-variant hover:bg-surface-container-high font-medium flex items-center gap-2"
                                data-filter="inicial" type="button">
                                <span>Educación Inicial en Familia Comunitaria</span>
                                <span
                                    class="px-2 py-0.5 rounded-full bg-surface-container text-outline font-data-mono text-data-mono">{{ number_format($totalesPorNivel->get(0, 0)) }}</span>
                            </button>
                            <!-- Tab Primaria -->
                            <button
                                class="level-tab px-4 py-2 rounded-lg font-label-lg text-label-lg transition-all text-on-surface-variant hover:bg-surface-container-high font-medium flex items-center gap-2"
                                data-filter="primaria" type="button">
                                <span>Primaria Comunitaria Vocacional</span>
                                <span
                                    class="px-2 py-0.5 rounded-full bg-surface-container text-outline font-data-mono text-data-mono">{{ number_format($totalesPorNivel->get(1, 0)) }}</span>
                            </button>
                            <!-- Tab Secundaria (Active Default) -->
                            <button
                                class="level-tab active px-4 py-2 rounded-lg font-label-lg text-label-lg transition-all bg-primary-container text-on-primary font-semibold shadow-sm flex items-center gap-2"
                                data-filter="secundaria" type="button">
                                <span class="material-symbols-outlined text-[18px]">verified</span>
                                <span>Secundaria Comunitaria Productiva</span>
                                <span
                                    class="px-2 py-0.5 rounded-full bg-on-primary/20 text-on-primary font-data-mono-bold text-data-mono-bold">{{ number_format($totalesPorNivel->get(2, 0)) }}</span>
                            </button>
                        </div>
                    </div>
                    <!-- Interactive Course Card Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-3 gap-gutter-md" id="courseCardsGrid">
                        @include('curso.partials.course-cards')
                        <div id="courseCardsEmpty" class="hidden col-span-full rounded-xl bg-surface-container-lowest p-6 text-center text-on-surface-variant shadow-sm">
                            No hay cursos disponibles para el nivel y turno seleccionados.
                        </div>
                    </div>
                    <!-- Quick Navigation Bottom Ledger Notice -->
                    <div
                        class="bg-surface-container-lowest p-gutter-md rounded-xl shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[22px]">policy</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-label-lg text-label-lg font-semibold text-on-surface">Cierre del 3er
                                    Trimestre y Generación de Libretas Electrónicas</span>
                                <span class="font-body-sm text-body-sm text-on-surface-variant">
                                    Plazo ministerial de sincronización con servidor departamental SIE vence el 30 de
                                    Noviembre.
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 w-full md:w-auto justify-end">
                            <a href="{{ route('notas.index', ['id_gestion' => session('gestion_activa')]) }}"
                                class="px-4 py-2 bg-surface-container-high text-on-surface rounded-lg font-label-lg text-label-lg font-semibold hover:bg-surface-variant transition-all">
                                Historial de Actas
                            </a>
                            <a href="{{ route('curso.validar-rude') }}"
                                class="px-4 py-2 bg-primary text-on-primary rounded-lg font-label-lg text-label-lg font-semibold hover:opacity-90 shadow-sm transition-all flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">verified</span>
                                <span>Validar Consistencia RUDE</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                // Course Card Filter & Tab Switcher Micro-Interactions
                document.addEventListener('DOMContentLoaded', () => {
                    const tabs = document.querySelectorAll('.level-tab');
                    const cards = document.querySelectorAll('.course-card');
                    const searchInput = document.getElementById('courseSearchInput');
                    const btnManana = document.getElementById('btnTurnoManana');
                    const btnTarde = document.getElementById('btnTurnoTarde');
                    const emptyState = document.getElementById('courseCardsEmpty');
                    const courseActionRoutes = {
                        lista: @json(route('estudiante.curso', '__COURSE_ID__')),
                        boletines: @json(route('notas.centralizador', '__COURSE_ID__')),
                        riesgo: @json(route('curso.reprobaciones', '__COURSE_ID__')),
                        a3: @json(route('curso.reprobaciones.centralizador', '__COURSE_ID__')),
                    };

                    let currentFilter = 'secundaria'; // Default to secundaria as requested
                    let currentTurno = 'M';

                    function updateCardVisibility() {
                        const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';
                        let visibleCards = 0;

                        cards.forEach(card => {
                            const cardLevel = card.getAttribute('data-level');
                            const cardTurno = card.getAttribute('data-turno');
                            const cardName = (card.getAttribute('data-name') || '').toLowerCase();

                            const matchesLevel = (currentFilter === 'todos') || (cardLevel === currentFilter);
                            const matchesTurno = cardTurno === currentTurno;
                            const matchesSearch = !searchTerm || cardName.includes(searchTerm);

                            if (matchesLevel && matchesTurno && matchesSearch) {
                                card.style.display = 'flex';
                                visibleCards++;
                            } else {
                                card.style.display = 'none';
                            }
                        });
                        emptyState?.classList.toggle('hidden', visibleCards > 0);
                    }

                    function navigateToCourseAction(card, action) {
                        const route = courseActionRoutes[action];
                        const courseId = card.dataset.courseId;
                        if (!route || !courseId) {
                            window.alert('No se pudo determinar el curso para esta acción.');
                            return;
                        }

                        window.location.href = route.replace('__COURSE_ID__', encodeURIComponent(courseId));
                    }

                    document.addEventListener('click', event => {
                        const button = event.target.closest('.course-card [data-course-action]');
                        if (!button) return;

                        const card = button.closest('.course-card');
                        navigateToCourseAction(card, button.dataset.courseAction);
                    });

                    tabs.forEach(tab => {
                        tab.addEventListener('click', () => {
                            tabs.forEach(t => {
                                t.classList.remove('bg-primary-container', 'text-on-primary',
                                    'font-semibold', 'shadow-sm', 'active');
                                t.classList.add('text-on-surface-variant', 'font-medium');
                            });

                            tab.classList.remove('text-on-surface-variant', 'font-medium');
                            tab.classList.add('bg-primary-container', 'text-on-primary', 'font-semibold',
                                'shadow-sm', 'active');

                            currentFilter = tab.getAttribute('data-filter');
                            updateCardVisibility();
                        });
                    });

                    if (searchInput) {
                        searchInput.addEventListener('input', updateCardVisibility);
                    }

                    // Turn toggle styling
                    if (btnManana && btnTarde) {
                        btnManana.addEventListener('click', () => {
                            currentTurno = 'M';
                            btnManana.setAttribute('aria-pressed', 'true');
                            btnTarde.setAttribute('aria-pressed', 'false');
                            btnManana.className =
                                'px-3 py-1.5 rounded-lg bg-surface-container-lowest font-label-md text-label-md font-semibold text-primary shadow-sm transition-all flex items-center gap-1.5';
                            btnTarde.className =
                                'px-3 py-1.5 rounded-lg text-on-surface-variant font-label-md text-label-md font-medium hover:text-on-surface transition-all flex items-center gap-1.5';
                            updateCardVisibility();
                        });

                        btnTarde.addEventListener('click', () => {
                            currentTurno = 'T';
                            btnTarde.setAttribute('aria-pressed', 'true');
                            btnManana.setAttribute('aria-pressed', 'false');
                            btnTarde.className =
                                'px-3 py-1.5 rounded-lg bg-surface-container-lowest font-label-md text-label-md font-semibold text-primary shadow-sm transition-all flex items-center gap-1.5';
                            btnManana.className =
                                'px-3 py-1.5 rounded-lg text-on-surface-variant font-label-md text-label-md font-medium hover:text-on-surface transition-all flex items-center gap-1.5';
                            updateCardVisibility();
                        });
                    }

                    // Initial render execution
                    updateCardVisibility();
                });
            </script>
        </main>



        {{-- Antiguo contenedor de cursos como base para el nuevo --}}



        {{-- <div class=" ml-3 w-full mt-2 h-12 bg-[#38BC9B] rounded-md flex justify-center items-center ">
            <p class="text-white text-sm ">LISTADO DE CURSOS</p>
        </div> --}}
        @if (session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition class="w-full  my-4">
                <div
                    class="mt-2 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded shadow-md flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false"
                        class="ml-4 font-bold text-green-700 hover:text-green-900">&times;</button>
                </div>
            </div>
        @endif


        {{-- <div class="fixed bottom-16 right-5 animate-bounce ">
            <a href="#" id="openModal"
                class="px-5 py-2 text-blue-600 border border-blue-600 bg-white rounded-lg hover:text-white hover:bg-blue-700 text-md transition-all">
                Nuevo
                curso </a>
        </div> --}}
        @if (session('error'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                x-transition:enter="transition transform ease-out duration-300"
                x-transition:enter-start="translate-y-[-20px] opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition transform ease-in duration-300"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="translate-y-[-20px] opacity-0" class="fixed top-20 right-5 w-full max-w-sm z-50">
                <div
                    class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded shadow-md flex items-center justify-between">
                    <span>{{ session('error') }}</span>
                    <button @click="show = false" class="ml-4 text-red-700 hover:text-red-900 font-bold">&times;</button>
                </div>
            </div>
        @endif

        <div id="modal"
            class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
            <!-- Contenedor del modal -->
            <div id="modalContent"
                class="bg-white rounded-md shadow-lg w-[622px] p-4 transform transition-all scale-95 opacity-0">

                <!-- Título -->
                <h2 class="text-md font-semibold mb-2 text-left">Nuevo curso</h2>
                <hr class="border border-slate-200">
                <!-- Formulario -->
                <form class="space-y-4" action="{{ route('curso.store') }}" method="post">
                    @csrf
                    <div class="flex flex-row mt-4">
                        <div class="basis-1/2">
                            <img src="./images/estudents.png" alt="">
                        </div>
                        <div class="basis-1/2">
                            <div>
                                <label for="" class="text-xs block">Turno</label>
                                <select name="turno" id="turno"
                                    class="text-md w-full mt-2 p-2 block h-11 border border-slate-500 rounded">
                                    <option value=""> Seleccione ...</option>
                                    <option value="M">MANANA</option>
                                    <option value="T">TARDE</option>
                                </select>
                                <label for="" class="text-xs block mt-2">Nivel</label>
                                <select name="nivel" id="nivel"
                                    class=" text-md w-full mt-2 p-2 block h-11 border border-slate-500 rounded">
                                    <option value=""> Seleccione ...</option>
                                    <option value="0">INICIAL EN FAMILIA COMUNITARIA</option>
                                    <option value="1">PRIMARIA COMUNITARIA VOCACIONAL</option>
                                    <option value="2">SECUNDARIA COMUNITARIA PRODUCTIVA</option>
                                </select>
                                <label for="" class="text-xs block mt-2">Grado</label>
                                <select name="grado" id="grado"
                                    class="text-md w-full mt-2 p-2 block h-11 border border-slate-500 rounded">
                                    <option value=""> Seleccione ...</option>
                                    <option value="1">PRIMERO</option>
                                    <option value="2">SEGUNDO</option>
                                    <option value="3">TERCERO</option>
                                    <option value="4">CUARTO</option>
                                    <option value="5">QUINTO</option>
                                    <option value="6">SEXTO</option>
                                </select>
                                <label for="" class="text-xs block mt-2">Paralelo</label>
                                <select name="paralelo" id="paralelo"
                                    class="text-md w-full mt-2 p-2 block h-11 border border-slate-500 rounded">
                                    <option value=""> Seleccione ...</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <hr class="border-slate-200 border">
                    <!-- Botones -->
                    <div class="flex justify-end space-x-2  ">
                        <button type="button" id="closeModal"
                            class="px-4 py-2 border border-gray-300 rounded-md w-1/2 hover:bg-gray-400 hover:text-white hover:cursor-pointer transition">Cancelar</button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white w-1/2 rounded-lg hover:bg-blue-700 transition hover:cursor-pointer">Guardar</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            const openBtn = document.getElementById('openModal');
            const closeBtn = document.getElementById('closeModal');
            const modal = document.getElementById('modal');
            const modalContent = document.getElementById('modalContent');

            // Abrir modal
            openBtn.addEventListener('click', () => {
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modalContent.classList.remove('opacity-0', 'scale-95');
                    modalContent.classList.add('opacity-100', 'scale-100');
                }, 10);
            });

            // Cerrar modal
            closeBtn.addEventListener('click', () => {
                modalContent.classList.remove('opacity-100', 'scale-100');
                modalContent.classList.add('opacity-0', 'scale-95');
                setTimeout(() => modal.classList.add('hidden'), 200);
            });
        </script>
        <script>
            console.log(@json(session()->all()));
        </script>
    </div>
@endsection
