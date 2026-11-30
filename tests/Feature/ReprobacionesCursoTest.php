<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class ReprobacionesCursoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        foreach (['notas', 'asignaciones', 'materias', 'profesores', 'inscripciones', 'estudiantes', 'cursos', 'gestiones'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('gestiones', function (Blueprint $table) {
            $table->id('id_gestion');
            $table->integer('anio');
            $table->date('fechaI');
            $table->date('fechaF');
            $table->char('estado', 1)->default('I');
            $table->timestamps();
        });

        Schema::create('cursos', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('nombre_curso');
            $table->char('turno');
            $table->integer('nivel');
            $table->integer('grado');
            $table->char('paralelo');
            $table->timestamps();
        });

        Schema::create('estudiantes', function (Blueprint $table) {
            $table->string('id_estudiante')->primary();
            $table->string('rude')->nullable();
            $table->string('ci')->nullable();
            $table->string('nombres');
            $table->string('appaterno');
            $table->string('apmaterno');
            $table->char('genero', 1)->nullable();
            $table->char('estado', 1);
            $table->date('fecha_nacimiento')->nullable();
            $table->string('observacion')->nullable();
            $table->timestamps();
        });

        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id('id_inscripcion');
            $table->string('id_estudiante');
            $table->string('id_curso');
            $table->unsignedBigInteger('id_gestion');
            $table->timestamps();
        });

        Schema::create('materias', function (Blueprint $table) {
            $table->integer('id_materia')->primary();
            $table->integer('nivel');
            $table->string('campo');
            $table->string('area');
            $table->string('abreviatura');
            $table->integer('orden');
            $table->timestamps();
        });

        Schema::create('profesores', function (Blueprint $table) {
            $table->id('id_profesor');
            $table->string('ci');
            $table->string('rda');
            $table->string('nombres');
            $table->string('appaterno');
            $table->string('apmaterno');
            $table->char('genero', 1);
            $table->date('fechaNac')->nullable();
            $table->string('fuenteFinan');
            $table->string('nivelFormacion');
            $table->char('estado', 1)->default('I');
            $table->string('observacion')->nullable();
            $table->timestamps();
        });

        Schema::create('asignaciones', function (Blueprint $table) {
            $table->id('idAsignacion');
            $table->integer('id_materia');
            $table->string('idcurso');
            $table->unsignedBigInteger('id_profesor');
            $table->unsignedBigInteger('id_gestion');
            $table->timestamps();
        });

        Schema::create('notas', function (Blueprint $table) {
            $table->id();
            $table->decimal('calificacion', 5, 2);
            $table->integer('periodo');
            $table->string('id_estudiante');
            $table->unsignedBigInteger('idAsignacion');
            $table->unsignedBigInteger('id_gestion');
            $table->timestamps();
        });

        $this->createAcademicFixture();
    }

    public function test_it_lists_only_failing_subjects_for_enrolled_students_in_the_selected_course(): void
    {
        $response = $this->withSession(['gestion_activa' => 1])
            ->get('/curso/C21A/reprobaciones');

        $response->assertOk()
            ->assertSee('Estudiante Uno Reprobado')
            ->assertSee('Materia reprobada')
            ->assertDontSee('Estudiante Dos Aprobado')
            ->assertDontSee('Estudiante Tres Limite')
            ->assertDontSee('Materia aprobada')
            ->assertDontSee('Materia de otro curso')
            ->assertSee('50 pts')
            ->assertDontSee('50.33')
            ->assertDontSee('50.99')
            ->assertSee('materia reprobada')
            ->assertSee('Generar Excel Centralizador')
            ->assertSee(route('curso.reprobaciones.centralizador.excel', 'C21A'), false);
    }

    public function test_the_report_card_can_be_limited_to_the_selected_course(): void
    {
        $response = $this->withSession(['gestion_activa' => 1])
            ->getJson('/boletin/E001/json?id_curso=C21A');

        $response->assertOk()
            ->assertJsonCount(2, 'asignaciones')
            ->assertJsonPath('asignaciones.0.idAsignacion', 1)
            ->assertJsonPath('asignaciones.0.materia', 'Materia reprobada')
            ->assertJsonPath('asignaciones.0.notas.1', 51);

        $this->assertNotContains(
            'Materia de otro curso',
            array_column($response->json('asignaciones'), 'materia')
        );
    }

    public function test_it_updates_and_clears_grades_for_the_enrolled_student(): void
    {
        $response = $this->withSession(['gestion_activa' => 1])
            ->putJson('/boletin/E001/calificaciones', [
                'id_curso' => 'C21A',
                'calificaciones' => [
                    1 => [1 => 88, 2 => null, 3 => 77],
                    2 => [1 => null, 2 => null, 3 => null],
                ],
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('notas', [
            'id_estudiante' => 'E001',
            'idAsignacion' => 1,
            'id_gestion' => 1,
            'periodo' => 1,
            'calificacion' => 88,
        ]);
        $this->assertDatabaseHas('notas', [
            'id_estudiante' => 'E001',
            'idAsignacion' => 1,
            'id_gestion' => 1,
            'periodo' => 3,
            'calificacion' => 77,
        ]);
        $this->assertDatabaseMissing('notas', [
            'id_estudiante' => 'E001',
            'idAsignacion' => 1,
            'id_gestion' => 1,
            'periodo' => 2,
        ]);
        $this->assertDatabaseMissing('notas', [
            'id_estudiante' => 'E001',
            'idAsignacion' => 2,
            'id_gestion' => 1,
        ]);
    }

    public function test_it_rejects_grades_for_an_assignment_outside_the_selected_course(): void
    {
        $response = $this->withSession(['gestion_activa' => 1])
            ->putJson('/boletin/E001/calificaciones', [
                'id_curso' => 'C21A',
                'calificaciones' => [
                    3 => [1 => 100, 2 => null, 3 => null],
                ],
            ]);

        $response->assertForbidden()
            ->assertJsonPath('error', 'Una o más materias no pertenecen al curso y gestión seleccionados.');

        $this->assertDatabaseMissing('notas', [
            'id_estudiante' => 'E001',
            'idAsignacion' => 3,
            'id_gestion' => 1,
        ]);
    }

    public function test_it_can_add_a_grade_to_a_subject_without_existing_grades(): void
    {
        $this->withSession(['gestion_activa' => 1])
            ->getJson('/boletin/E003/json?id_curso=C21A')
            ->assertOk()
            ->assertJsonCount(2, 'asignaciones')
            ->assertJsonPath('asignaciones.1.idAsignacion', 2)
            ->assertJsonPath('asignaciones.1.notas.1', null);

        $response = $this->withSession(['gestion_activa' => 1])
            ->putJson('/boletin/E003/calificaciones', [
                'id_curso' => 'C21A',
                'calificaciones' => [
                    2 => [1 => 64, 2 => null, 3 => null],
                ],
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('notas', [
            'id_estudiante' => 'E003',
            'idAsignacion' => 2,
            'id_gestion' => 1,
            'periodo' => 1,
            'calificacion' => 64,
        ]);
    }

    public function test_editing_a_grade_preserves_other_scores_with_decimal_precision(): void
    {
        $this->withSession(['gestion_activa' => 1])
            ->getJson('/boletin/E003/json?id_curso=C21A')
            ->assertOk()
            ->assertJsonPath('asignaciones.0.notas.3', 51)
            ->assertJsonPath('asignaciones.0.notasOriginales.3', '50.50');

        $this->withSession(['gestion_activa' => 1])
            ->putJson('/boletin/E003/calificaciones', [
                'id_curso' => 'C21A',
                'calificaciones' => [
                    1 => [1 => 60, 2 => 50, 3 => '50.50'],
                ],
            ])
            ->assertOk();

        $this->assertDatabaseHas('notas', [
            'id_estudiante' => 'E003',
            'idAsignacion' => 1,
            'id_gestion' => 1,
            'periodo' => 3,
            'calificacion' => '50.50',
        ]);
    }

    public function test_course_navigation_page_renders_routes_for_its_actions(): void
    {
        $response = $this->withSession(['gestion_activa' => 1])
            ->get('/curso');

        $response->assertOk()
            ->assertSee(route('curso.reporte-matricula'), false)
            ->assertSee(route('curso.validar-rude'), false)
            ->assertSee(route('notas.index', ['id_gestion' => 1]), false)
            ->assertSee('__COURSE_ID__')
            ->assertSee('C21A');
    }

    public function test_it_generates_a_course_centralizer_pdf(): void
    {
        $response = $this->withSession(['gestion_activa' => 1])
            ->get('/curso/C21A/centralizador-notas.pdf');

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_it_generates_a_course_excel_centralizer_with_students_and_all_period_averages(): void
    {
        $response = $this->withSession(['gestion_activa' => 1])
            ->get('/curso/C21A/centralizador-notas.xlsx');

        $response->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->assertHeader('content-disposition', 'attachment; filename=centralizador_C21A_2026.xlsx');

        $archivoTemporal = $response->baseResponse->getFile()->getPathname();

        try {
            $hoja = IOFactory::createReader('Xlsx')->load($archivoTemporal)->getActiveSheet();

            $this->assertSame('CENTRALIZADOR DE CALIFICACIONES', $hoja->getCell('A1')->getValue());
            $this->assertSame('Materia reprobada', $hoja->getCell('E5')->getValue());
            $this->assertSame('1er trimestre', $hoja->getCell('E6')->getValue());
            $this->assertSame('Promedio final', $hoja->getCell('H6')->getValue());
            $this->assertSame(51, $hoja->getCell('H7')->getValue());
            $this->assertContains('E5:H5', $hoja->getMergeCells());
            $this->assertSame('Estudiante Dos Aprobado', $hoja->getCell('C7')->getValue());
            $this->assertSame('DCFCE7', $hoja->getStyle('H7')->getFill()->getStartColor()->getRGB());
            $this->assertSame('FEE2E2', $hoja->getStyle('F8')->getFill()->getStartColor()->getRGB());
            $this->assertSame('E7', $hoja->getFreezePane());
        } finally {
            unlink($archivoTemporal);
        }
    }

    public function test_it_generates_the_general_enrollment_report_for_the_active_management(): void
    {
        $response = $this->withSession(['gestion_activa' => 1])
            ->get('/curso/reporte-matricula');

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_it_reports_missing_and_duplicate_rudes_for_the_active_management(): void
    {
        DB::table('estudiantes')->where('id_estudiante', 'E001')->update(['rude' => ' RUDE-2 ']);
        DB::table('estudiantes')->where('id_estudiante', 'E003')->update(['rude' => null]);

        $response = $this->withSession(['gestion_activa' => 1])
            ->get('/curso/validar-rude');

        $response->assertOk()
            ->assertSee('Estudiante Uno Reprobado')
            ->assertSee('Estudiante Tres Limite')
            ->assertSee('RUDE-2')
            ->assertSee('RUDE duplicados')
            ->assertSee('sin RUDE');
    }

    private function createAcademicFixture(): void
    {
        DB::table('gestiones')->insert([
            'id_gestion' => 1,
            'anio' => 2026,
            'fechaI' => '2026-01-01',
            'fechaF' => '2026-12-31',
            'estado' => 'A',
        ]);

        DB::table('cursos')->insert([
            ['id' => 'C21A', 'nombre_curso' => 'M21A', 'turno' => 'M', 'nivel' => 2, 'grado' => 1, 'paralelo' => 'A'],
            ['id' => 'C21B', 'nombre_curso' => 'M21B', 'turno' => 'M', 'nivel' => 2, 'grado' => 1, 'paralelo' => 'B'],
        ]);

        DB::table('estudiantes')->insert([
            ['id_estudiante' => 'E001', 'rude' => 'RUDE-1', 'nombres' => 'Reprobado', 'appaterno' => 'Estudiante', 'apmaterno' => 'Uno', 'estado' => 'E'],
            ['id_estudiante' => 'E002', 'rude' => 'RUDE-2', 'nombres' => 'Aprobado', 'appaterno' => 'Estudiante', 'apmaterno' => 'Dos', 'estado' => 'E'],
            ['id_estudiante' => 'E003', 'rude' => 'RUDE-3', 'nombres' => 'Limite', 'appaterno' => 'Estudiante', 'apmaterno' => 'Tres', 'estado' => 'E'],
        ]);

        DB::table('inscripciones')->insert([
            ['id_estudiante' => 'E001', 'id_curso' => 'C21A', 'id_gestion' => 1],
            ['id_estudiante' => 'E002', 'id_curso' => 'C21A', 'id_gestion' => 1],
            ['id_estudiante' => 'E003', 'id_curso' => 'C21A', 'id_gestion' => 1],
        ]);

        DB::table('profesores')->insert([
            'id_profesor' => 1,
            'ci' => 'CI-1',
            'rda' => 'RDA-1',
            'nombres' => 'Docente',
            'appaterno' => 'Prueba',
            'apmaterno' => 'Uno',
            'genero' => 'M',
            'fuenteFinan' => 'Fiscal',
            'nivelFormacion' => 'Licenciatura',
        ]);

        DB::table('materias')->insert([
            ['id_materia' => 1, 'nivel' => 2, 'campo' => 'Campo', 'area' => 'Materia reprobada', 'abreviatura' => 'MR', 'orden' => 1],
            ['id_materia' => 2, 'nivel' => 2, 'campo' => 'Campo', 'area' => 'Materia aprobada', 'abreviatura' => 'MA', 'orden' => 2],
            ['id_materia' => 3, 'nivel' => 2, 'campo' => 'Campo', 'area' => 'Materia de otro curso', 'abreviatura' => 'MO', 'orden' => 3],
        ]);

        DB::table('asignaciones')->insert([
            ['idAsignacion' => 1, 'id_materia' => 1, 'idcurso' => 'C21A', 'id_profesor' => 1, 'id_gestion' => 1],
            ['idAsignacion' => 2, 'id_materia' => 2, 'idcurso' => 'C21A', 'id_profesor' => 1, 'id_gestion' => 1],
            ['idAsignacion' => 3, 'id_materia' => 3, 'idcurso' => 'C21B', 'id_profesor' => 1, 'id_gestion' => 1],
        ]);

        $notas = [];
        foreach ([1 => [50.99, 50, 50], 2 => [70, 70, 70]] as $asignacionId => $calificaciones) {
            foreach ($calificaciones as $indice => $calificacion) {
                $notas[] = [
                    'calificacion' => $calificacion,
                    'periodo' => $indice + 1,
                    'id_estudiante' => 'E001',
                    'idAsignacion' => $asignacionId,
                    'id_gestion' => 1,
                ];
            }
        }

        foreach ([1 => [51, 51, 51], 2 => [60, 60, 60], 3 => [10, 10, 10]] as $asignacionId => $calificaciones) {
            foreach ($calificaciones as $indice => $calificacion) {
                $notas[] = [
                    'calificacion' => $calificacion,
                    'periodo' => $indice + 1,
                    'id_estudiante' => 'E002',
                    'idAsignacion' => $asignacionId,
                    'id_gestion' => 1,
                ];
            }
        }

        foreach ([51, 50, 50.5] as $indice => $calificacion) {
            $notas[] = [
                'calificacion' => $calificacion,
                'periodo' => $indice + 1,
                'id_estudiante' => 'E003',
                'idAsignacion' => 1,
                'id_gestion' => 1,
            ];
        }

        DB::table('notas')->insert($notas);
    }
}
