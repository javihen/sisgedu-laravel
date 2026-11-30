@foreach ($courseGroups as $group)
    <article
        class="course-card bg-surface-container-lowest rounded-xl p-inset-card shadow-sm hover:shadow-md transition-all flex flex-col justify-between"
        data-level="{{ $group['nivel_slug'] }}" data-turno="{{ $group['turno'] }}"
        data-name="{{ mb_strtolower($group['titulo'].' '.$group['nivel_nombre']) }}"
        data-course-id="{{ $group['cursos']->first()->id }}">
        <div class="flex flex-col gap-3">
            <div class="flex items-start justify-between gap-2">
                <div class="flex flex-col">
                    <span class="font-label-md text-label-md text-primary font-semibold uppercase tracking-wider">
                        {{ $group['nivel_nombre'] }} • Turno {{ $group['turno'] === 'M' ? 'Mañana' : 'Tarde' }}
                    </span>
                    <h2 class="font-headline-md text-headline-md text-on-surface font-bold">
                        {{ $group['titulo'] }}
                    </h2>
                </div>
                <span
                    class="px-2.5 py-1 rounded bg-secondary-container text-on-secondary-container font-label-md text-label-md font-semibold flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                    {{ $group['total_estudiantes'] }} {{ $group['total_estudiantes'] === 1 ? 'Estudiante' : 'Estudiantes' }}
                </span>
            </div>

            <div class="flex flex-col gap-1.5">
                <span class="font-label-md text-label-md text-outline font-semibold">Paralelos disponibles:</span>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    @foreach ($group['cursos'] as $curso)
                        <a href="{{ route('estudiante.curso', $curso->id) }}"
                            class="flex flex-col items-center justify-center p-2 rounded-lg bg-surface-container-high hover:bg-primary hover:text-on-primary transition-all text-on-surface group">
                            <span class="font-headline-sm text-headline-sm font-bold">
                                Paralelo {{ $curso->paralelo }}
                            </span>
                            <span class="font-data-mono text-data-mono text-outline group-hover:text-on-primary">
                                {{ $curso->total_estudiantes }} est.
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="pt-table-row-standard mt-3 grid grid-cols-2 sm:grid-cols-4 gap-1.5">
            <button type="button" data-course-action="lista"
                class="h-8 px-2 bg-surface-container text-on-surface hover:bg-surface-container-high rounded font-label-md text-label-md flex items-center justify-center gap-1 transition-all">
                <span class="material-symbols-outlined text-[16px]">format_list_bulleted</span>
                Lista
            </button>
            <button type="button" data-course-action="boletines"
                class="h-8 px-2 bg-surface-container text-on-surface hover:bg-surface-container-high rounded font-label-md text-label-md flex items-center justify-center gap-1 transition-all">
                <span class="material-symbols-outlined text-[16px]">description</span>
                Boletines
            </button>
            <button type="button" data-course-action="riesgo"
                class="h-8 px-2 bg-surface-container text-on-surface hover:bg-surface-container-high rounded font-label-md text-label-md flex items-center justify-center gap-1 transition-all">
                <span class="material-symbols-outlined text-[16px]">monitoring</span>
                Riesgo
            </button>
            <button type="button" data-course-action="a3"
                class="h-8 px-2 bg-primary text-on-primary hover:opacity-90 rounded font-label-md text-label-md font-semibold flex items-center justify-center gap-1 shadow-sm transition-all">
                <span class="material-symbols-outlined text-[16px]">grid_on</span>
                A3
            </button>
        </div>
    </article>
@endforeach
