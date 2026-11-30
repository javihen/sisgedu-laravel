<?php

namespace App\Http\Controllers;

use App\Exports\BthExcelenciaCursoExport;
use App\Models\Asignacion;
use App\Models\Curso;
use App\Models\Estudiante;
use App\Models\Gestion;
use App\Models\Inscripcion;
use App\Models\Nota;
use App\Models\PromedioHistoricoBth;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class HistorialBthController extends Controller
{
    private const ANIOS = [2022, 2023, 2024, 2025, 2026];

    public function obtener(Request $request, string $idEstudiante): JsonResponse
    {
        $validated = $request->validate([
            'id_curso' => 'required|string|exists:cursos,id',
        ]);
        $estudiante = Estudiante::find($idEstudiante);

        if (! $estudiante) {
            return response()->json(['error' => 'Estudiante no encontrado.'], 404);
        }

        if (! $this->estaInscritoEnCurso($estudiante, $validated['id_curso'])) {
            return response()->json(['error' => 'El estudiante no está inscrito en este curso durante la gestión activa.'], 403);
        }

        $materias = $this->materiasDelCurso($validated['id_curso']);
        $promedios = PromedioHistoricoBth::query()
            ->where('id_estudiante', $idEstudiante)
            ->whereIn('id_materia', $materias->pluck('id_materia'))
            ->whereIn('anio', self::ANIOS)
            ->get()
            ->groupBy('id_materia');
        $promediosFinales = $this->promediosFinalesGestion($idEstudiante, $validated['id_curso']);

        $filas = $materias->map(function ($materia) use ($promedios, $promediosFinales) {
            $valores = $promedios->get($materia->id_materia, collect())
                ->keyBy('anio')
                ->map(fn (PromedioHistoricoBth $registro) => (int) round((float) $registro->promedio));
            $promedioFinalGestion = $promediosFinales->get($materia->id_materia);
            $promediosAnuales = collect(self::ANIOS)
                ->mapWithKeys(fn (int $anio) => [
                    $anio => $anio === 2026 && $promedioFinalGestion !== null
                        ? $promedioFinalGestion
                        : $valores->get($anio),
                ]);
            $ultimasTres = collect([
                $valores->get(2024),
                $valores->get(2025),
                $promedioFinalGestion ?? $valores->get(2026),
            ])->filter(fn ($promedio) => $promedio !== null);

            return [
                'id_materia' => $materia->id_materia,
                'materia' => trim($materia->area),
                'promedios' => $promediosAnuales->all(),
                'promedio_2026_automatico' => $promedioFinalGestion !== null,
                'promedio_ultimas_tres' => $ultimasTres->isNotEmpty()
                    ? round($ultimasTres->avg(), 2)
                    : null,
            ];
        })->values();

        return response()->json([
            'estudiante' => [
                'id' => $estudiante->id_estudiante,
                'nombre' => trim("{$estudiante->appaterno} {$estudiante->apmaterno} {$estudiante->nombres}"),
            ],
            'anios' => self::ANIOS,
            'materias' => $filas,
        ]);
    }

    public function actualizar(Request $request, string $idEstudiante): JsonResponse
    {
        $reglas = [
            'id_curso' => 'required|string|exists:cursos,id',
            'promedios' => 'required|array|min:1',
            'promedios.*' => 'required|array:'.implode(',', self::ANIOS),
        ];

        foreach (self::ANIOS as $anio) {
            $reglas["promedios.*.{$anio}"] = [
                $anio === 2026 ? 'sometimes' : 'present',
                'nullable',
                'integer',
                'between:0,100',
            ];
        }

        $validated = $request->validate($reglas, [
            'promedios.*.*.integer' => 'Cada promedio debe ser un número entero.',
            'promedios.*.*.between' => 'Cada promedio debe estar entre 0 y 100.',
        ]);
        $idGestion = session('gestion_activa');

        if (! $idGestion) {
            return response()->json(['error' => 'No hay una gestión activa para verificar el curso.'], 422);
        }

        $estudiante = Estudiante::find($idEstudiante);
        if (! $estudiante) {
            return response()->json(['error' => 'Estudiante no encontrado.'], 404);
        }

        if (! $this->estaInscritoEnCurso($estudiante, $validated['id_curso'])) {
            return response()->json(['error' => 'El estudiante no está inscrito en este curso durante la gestión activa.'], 403);
        }

        $idsMaterias = array_map('intval', array_keys($validated['promedios']));
        $idsMateriasPermitidos = $this->materiasDelCurso($validated['id_curso'])
            ->pluck('id_materia')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (array_diff($idsMaterias, $idsMateriasPermitidos)) {
            return response()->json(['error' => 'Una o más materias no pertenecen al curso seleccionado.'], 403);
        }

        $promediosFinales = $this->promediosFinalesGestion($idEstudiante, $validated['id_curso']);

        DB::transaction(function () use ($validated, $idEstudiante, $promediosFinales) {
            foreach ($validated['promedios'] as $idMateria => $promediosPorAnio) {
                foreach (self::ANIOS as $anio) {
                    if ($anio === 2026 && $promediosFinales->has($idMateria)) {
                        PromedioHistoricoBth::query()
                            ->where('id_estudiante', $idEstudiante)
                            ->where('id_materia', $idMateria)
                            ->where('anio', $anio)
                            ->delete();

                        continue;
                    }

                    if (! array_key_exists($anio, $promediosPorAnio)) {
                        continue;
                    }

                    $promedio = $promediosPorAnio[$anio];
                    $consulta = PromedioHistoricoBth::query()
                        ->where('id_estudiante', $idEstudiante)
                        ->where('id_materia', $idMateria)
                        ->where('anio', $anio);

                    if ($promedio === null || $promedio === '') {
                        $consulta->delete();

                        continue;
                    }

                    $consulta->updateOrCreate([
                        'id_estudiante' => $idEstudiante,
                        'id_materia' => $idMateria,
                        'anio' => $anio,
                    ], ['promedio' => $promedio]);
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Los promedios históricos se guardaron correctamente.',
        ]);
    }

    public function obtenerMasivo(Request $request, string $idCurso): JsonResponse
    {
        $validated = $request->validate([
            'id_materia' => 'sometimes|integer',
        ]);
        $idGestion = session('gestion_activa');

        if (! $idGestion) {
            return response()->json(['error' => 'No hay una gestión activa para consultar el curso.'], 422);
        }

        $materias = $this->materiasDelCurso($idCurso);
        $tieneMateriaSolicitada = isset($validated['id_materia']);
        $idMateria = $tieneMateriaSolicitada
            ? (int) $validated['id_materia']
            : (int) $materias->first()?->id_materia;
        $idsMaterias = $materias->pluck('id_materia')->map(fn ($id) => (int) $id)->all();

        if ($tieneMateriaSolicitada && ! in_array($idMateria, $idsMaterias, true)) {
            return response()->json(['error' => 'La materia seleccionada no pertenece al curso.'], 403);
        }

        $estudiantes = Inscripcion::query()
            ->with('estudiante')
            ->where('id_curso', $idCurso)
            ->where('id_gestion', $idGestion)
            ->get()
            ->pluck('estudiante')
            ->filter()
            ->unique('id_estudiante')
            ->sortBy(fn (Estudiante $estudiante) => trim("{$estudiante->appaterno} {$estudiante->apmaterno} {$estudiante->nombres}"))
            ->values();
        $idsEstudiantes = $estudiantes->pluck('id_estudiante')->all();
        $historicos = $idMateria
            ? PromedioHistoricoBth::query()
                ->whereIn('id_estudiante', $idsEstudiantes)
                ->where('id_materia', $idMateria)
                ->whereIn('anio', [2024, 2025, 2026])
                ->get()
                ->keyBy(fn (PromedioHistoricoBth $registro) => "{$registro->id_estudiante}|{$registro->anio}")
            : collect();
        $promediosFinales = $idMateria
            ? $this->promediosFinalesGestionMasivos($idsEstudiantes, $idCurso, $idMateria)
            : collect();

        return response()->json([
            'materia_seleccionada' => $idMateria ?: null,
            'materias' => $materias->map(fn ($materia) => [
                'id' => (int) $materia->id_materia,
                'nombre' => trim($materia->area),
            ])->values(),
            'estudiantes' => $estudiantes->map(function (Estudiante $estudiante) use ($historicos, $promediosFinales) {
                $idEstudiante = $estudiante->id_estudiante;
                $promedio2026 = $promediosFinales->get($idEstudiante)
                    ?? $historicos->get("{$idEstudiante}|2026")?->promedio;

                return [
                    'id' => $idEstudiante,
                    'nombre' => trim("{$estudiante->appaterno} {$estudiante->apmaterno} {$estudiante->nombres}"),
                    'promedio_2024' => $historicos->get("{$idEstudiante}|2024")?->promedio,
                    'promedio_2025' => $historicos->get("{$idEstudiante}|2025")?->promedio,
                    'promedio_2026' => $promedio2026 === null ? null : (int) round((float) $promedio2026),
                    'promedio_2026_automatico' => $promediosFinales->has($idEstudiante),
                ];
            }),
        ]);
    }

    public function exportarExcel(string $idCurso)
    {
        $idGestion = session('gestion_activa');
        abort_if(! $idGestion, 409, 'No hay una gestión activa para generar el reporte.');

        $curso = Curso::findOrFail($idCurso);
        $gestion = Gestion::findOrFail($idGestion);
        $materiasTecnicas = $this->materiasDelCurso($idCurso)
            ->filter(fn ($materia) => str_contains(
                Str::ascii(mb_strtolower(trim($materia->area), 'UTF-8')),
                'tecnica tecnologica'
            ))
            ->values();
        $materiasExactas = $materiasTecnicas
            ->filter(fn ($materia) => Str::ascii(mb_strtolower(trim($materia->area), 'UTF-8')) === 'tecnica tecnologica')
            ->values();
        $materiasCandidatas = $materiasExactas->isNotEmpty() ? $materiasExactas : $materiasTecnicas;

        abort_if(
            $materiasCandidatas->isEmpty(),
            404,
            'El curso no tiene asignada la materia Técnica Tecnológica en la gestión activa.'
        );
        abort_if(
            $materiasCandidatas->count() > 1,
            409,
            'El curso tiene más de una materia Técnica Tecnológica asignada; no se puede determinar cuál exportar.'
        );

        $materia = $materiasCandidatas->first();
        $inscripciones = Inscripcion::query()
            ->with('estudiante')
            ->where('id_curso', $idCurso)
            ->where('id_gestion', $idGestion)
            ->whereHas('estudiante')
            ->get()
            ->unique('id_estudiante')
            ->sortBy(fn (Inscripcion $inscripcion) => mb_strtolower(trim(
                $inscripcion->estudiante->appaterno.' '.$inscripcion->estudiante->apmaterno.' '.$inscripcion->estudiante->nombres
            )))
            ->values();
        $idsEstudiantes = $inscripciones->pluck('id_estudiante')->all();
        $historicos = PromedioHistoricoBth::query()
            ->whereIn('id_estudiante', $idsEstudiantes)
            ->where('id_materia', $materia->id_materia)
            ->whereIn('anio', [2024, 2025, 2026])
            ->get()
            ->keyBy(fn (PromedioHistoricoBth $registro) => "{$registro->id_estudiante}|{$registro->anio}");
        $promedios2026 = $this->promediosFinalesGestionMasivos(
            $idsEstudiantes,
            $idCurso,
            (int) $materia->id_materia
        );

        $filas = $inscripciones->map(function (Inscripcion $inscripcion) use ($historicos, $promedios2026) {
            $estudiante = $inscripcion->estudiante;
            $idEstudiante = $estudiante->id_estudiante;
            $promedios = [];

            foreach ([2024, 2025] as $anio) {
                $promedio = $historicos->get("{$idEstudiante}|{$anio}")?->promedio;
                $promedios[$anio] = $promedio === null ? null : (int) round((float) $promedio);
            }

            $promedio2026 = $promedios2026->get($idEstudiante)
                ?? $historicos->get("{$idEstudiante}|2026")?->promedio;
            $promedios[2026] = $promedio2026 === null ? null : (int) round((float) $promedio2026);
            $promediosDisponibles = collect($promedios)->filter(fn ($promedio) => $promedio !== null);
            $fechaNacimiento = $estudiante->fecha_nacimiento;

            return [
                'nombre' => trim("{$estudiante->appaterno} {$estudiante->apmaterno} {$estudiante->nombres}"),
                'rude' => $estudiante->rude,
                'ci' => $estudiante->ci,
                'fecha_nacimiento' => $fechaNacimiento
                    ? Carbon::parse($fechaNacimiento)->format('d/m/Y')
                    : null,
                'edad' => $fechaNacimiento
                    ? Carbon::parse($fechaNacimiento)->diff(Carbon::today())->format('%y años %m meses')
                    : null,
                'promedio_2024' => $promedios[2024],
                'promedio_2025' => $promedios[2025],
                'promedio_2026' => $promedios[2026],
                'promedio_final' => $promediosDisponibles->isNotEmpty()
                    ? (int) round($promediosDisponibles->avg())
                    : null,
            ];
        })->all();

        $idArchivo = preg_replace('/[^A-Za-z0-9_-]/', '_', $curso->id);

        return Excel::download(
            new BthExcelenciaCursoExport($filas),
            "BTH_Excelencia_{$idArchivo}_{$gestion->anio}.xlsx",
        );
    }

    public function actualizarMasivo(Request $request, string $idCurso): JsonResponse
    {
        $validated = $request->validate([
            'id_materia' => 'required|integer',
            'estudiantes' => 'required|array|min:1',
            'estudiantes.*' => 'required|array:id_estudiante,2024,2025',
            'estudiantes.*.id_estudiante' => 'required|string|distinct',
            'estudiantes.*.2024' => 'nullable|integer|between:0,100',
            'estudiantes.*.2025' => 'nullable|integer|between:0,100',
        ], [
            'estudiantes.*.*.integer' => 'Cada promedio debe ser un número entero.',
            'estudiantes.*.*.between' => 'Cada promedio debe estar entre 0 y 100.',
        ]);
        $idGestion = session('gestion_activa');

        if (! $idGestion) {
            return response()->json(['error' => 'No hay una gestión activa para guardar los promedios.'], 422);
        }

        $idsMateriasPermitidos = $this->materiasDelCurso($idCurso)
            ->pluck('id_materia')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (! in_array((int) $validated['id_materia'], $idsMateriasPermitidos, true)) {
            return response()->json(['error' => 'La materia seleccionada no pertenece al curso.'], 403);
        }

        $idsEstudiantes = collect($validated['estudiantes'])
            ->pluck('id_estudiante')
            ->all();
        $idsInscritos = Inscripcion::query()
            ->where('id_curso', $idCurso)
            ->where('id_gestion', $idGestion)
            ->whereIn('id_estudiante', $idsEstudiantes)
            ->pluck('id_estudiante')
            ->all();

        if (count($idsInscritos) !== count($idsEstudiantes)) {
            return response()->json(['error' => 'Uno o más estudiantes no están inscritos en este curso durante la gestión activa.'], 403);
        }

        DB::transaction(function () use ($validated) {
            foreach ($validated['estudiantes'] as $fila) {
                foreach ([2024, 2025] as $anio) {
                    $promedio = $fila[(string) $anio] ?? null;

                    if ($promedio === null || $promedio === '') {
                        continue;
                    }

                    PromedioHistoricoBth::query()->updateOrCreate([
                        'id_estudiante' => $fila['id_estudiante'],
                        'id_materia' => $validated['id_materia'],
                        'anio' => $anio,
                    ], ['promedio' => $promedio]);
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Los promedios históricos se guardaron correctamente para el curso.',
        ]);
    }

    private function estaInscritoEnCurso(Estudiante $estudiante, string $idCurso): bool
    {
        $idGestion = session('gestion_activa');

        return $idGestion && $estudiante->inscripciones()
            ->where('id_curso', $idCurso)
            ->where('id_gestion', $idGestion)
            ->exists();
    }

    private function materiasDelCurso(string $idCurso): Collection
    {
        return Asignacion::query()
            ->with('materia')
            ->where('idcurso', $idCurso)
            ->where('id_gestion', session('gestion_activa'))
            ->get()
            ->pluck('materia')
            ->filter()
            ->unique('id_materia')
            ->values();
    }

    private function promediosFinalesGestion(string $idEstudiante, string $idCurso): Collection
    {
        $gestionId = session('gestion_activa');
        $gestion = $gestionId ? Gestion::find($gestionId) : null;

        if (! $gestion || (int) $gestion->anio !== 2026) {
            return collect();
        }

        $notasPorMateria = Nota::query()
            ->join('asignaciones', 'notas.idAsignacion', '=', 'asignaciones.idAsignacion')
            ->where('notas.id_estudiante', $idEstudiante)
            ->where('notas.id_gestion', $gestionId)
            ->where('asignaciones.idcurso', $idCurso)
            ->where('asignaciones.id_gestion', $gestionId)
            ->whereIn('notas.periodo', [1, 2, 3])
            ->get([
                'asignaciones.id_materia',
                'notas.periodo',
                'notas.calificacion',
            ])
            ->groupBy('id_materia');

        return $notasPorMateria
            ->map(function (Collection $notasMateria) {
                $promediosTrimestrales = $notasMateria
                    ->groupBy('periodo')
                    ->map(fn (Collection $notasTrimestre) => $notasTrimestre->avg('calificacion'));

                if ($promediosTrimestrales->count() !== 3) {
                    return null;
                }

                return (int) round($promediosTrimestrales->avg());
            })
            ->filter(fn ($promedio) => $promedio !== null);
    }

    private function promediosFinalesGestionMasivos(array $idsEstudiantes, string $idCurso, int $idMateria): Collection
    {
        $gestionId = session('gestion_activa');
        $gestion = $gestionId ? Gestion::find($gestionId) : null;

        if (! $gestion || (int) $gestion->anio !== 2026 || $idsEstudiantes === []) {
            return collect();
        }

        return Nota::query()
            ->join('asignaciones', 'notas.idAsignacion', '=', 'asignaciones.idAsignacion')
            ->whereIn('notas.id_estudiante', $idsEstudiantes)
            ->where('notas.id_gestion', $gestionId)
            ->where('asignaciones.idcurso', $idCurso)
            ->where('asignaciones.id_gestion', $gestionId)
            ->where('asignaciones.id_materia', $idMateria)
            ->whereIn('notas.periodo', [1, 2, 3])
            ->get([
                'notas.id_estudiante',
                'notas.periodo',
                'notas.calificacion',
            ])
            ->groupBy('id_estudiante')
            ->map(function (Collection $notasEstudiante) {
                $promediosTrimestrales = $notasEstudiante
                    ->groupBy('periodo')
                    ->map(fn (Collection $notasTrimestre) => $notasTrimestre->avg('calificacion'));

                return $promediosTrimestrales->count() === 3
                    ? (int) round($promediosTrimestrales->avg())
                    : null;
            })
            ->filter(fn ($promedio) => $promedio !== null);
    }
}
