<?php

namespace Tests\Feature;

use App\Exports\BthExcelenciaCursoExport;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class BthExcelenciaExportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        foreach (['promedios_historicos_bth', 'notas', 'asignaciones', 'materias', 'inscripciones', 'estudiantes', 'cursos', 'gestiones'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('gestiones', function (Blueprint $table) {
            $table->unsignedBigInteger('id_gestion')->primary();
            $table->integer('anio');
        });
        Schema::create('cursos', function (Blueprint $table) {
            $table->string('id')->primary();
        });
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->string('id_estudiante')->primary();
            $table->string('rude')->nullable();
            $table->string('ci')->nullable();
            $table->string('nombres');
            $table->string('appaterno');
            $table->string('apmaterno');
            $table->date('fecha_nacimiento')->nullable();
        });
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id('id_inscripcion');
            $table->string('id_estudiante');
            $table->string('id_curso');
            $table->unsignedBigInteger('id_gestion');
        });
        Schema::create('materias', function (Blueprint $table) {
            $table->integer('id_materia')->primary();
            $table->string('area');
        });
        Schema::create('asignaciones', function (Blueprint $table) {
            $table->id('idAsignacion');
            $table->integer('id_materia');
            $table->string('idcurso');
            $table->unsignedBigInteger('id_gestion');
        });
        Schema::create('notas', function (Blueprint $table) {
            $table->id();
            $table->decimal('calificacion', 5, 2);
            $table->integer('periodo');
            $table->string('id_estudiante');
            $table->unsignedBigInteger('idAsignacion');
            $table->unsignedBigInteger('id_gestion');
        });
        Schema::create('promedios_historicos_bth', function (Blueprint $table) {
            $table->id();
            $table->string('id_estudiante', 10);
            $table->integer('id_materia');
            $table->unsignedSmallInteger('anio');
            $table->decimal('promedio', 5, 2);
            $table->timestamps();
        });

        DB::table('gestiones')->insert(['id_gestion' => 1, 'anio' => 2026]);
        DB::table('cursos')->insert(['id' => 'C1']);
        DB::table('estudiantes')->insert([
            'id_estudiante' => 'E001',
            'rude' => '001234',
            'ci' => '000789',
            'nombres' => 'Ana',
            'appaterno' => 'Paz',
            'apmaterno' => 'Lopez',
            'fecha_nacimiento' => '2010-03-15',
        ]);
        DB::table('inscripciones')->insert([
            'id_estudiante' => 'E001',
            'id_curso' => 'C1',
            'id_gestion' => 1,
        ]);
        DB::table('materias')->insert([
            ['id_materia' => 10, 'area' => 'Técnica Tecnológica General'],
            ['id_materia' => 20, 'area' => 'Matemática'],
        ]);
        DB::table('asignaciones')->insert([
            ['id_materia' => 10, 'idcurso' => 'C1', 'id_gestion' => 1],
            ['id_materia' => 20, 'idcurso' => 'C1', 'id_gestion' => 1],
        ]);
        DB::table('promedios_historicos_bth')->insert([
            ['id_estudiante' => 'E001', 'id_materia' => 10, 'anio' => 2024, 'promedio' => 79.6],
            ['id_estudiante' => 'E001', 'id_materia' => 10, 'anio' => 2025, 'promedio' => 87.4],
            ['id_estudiante' => 'E001', 'id_materia' => 10, 'anio' => 2026, 'promedio' => 99],
            ['id_estudiante' => 'E001', 'id_materia' => 20, 'anio' => 2024, 'promedio' => 100],
        ]);
        DB::table('notas')->insert([
            ['calificacion' => 80.4, 'periodo' => 1, 'id_estudiante' => 'E001', 'idAsignacion' => 1, 'id_gestion' => 1],
            ['calificacion' => 90.2, 'periodo' => 2, 'id_estudiante' => 'E001', 'idAsignacion' => 1, 'id_gestion' => 1],
            ['calificacion' => 100, 'periodo' => 3, 'id_estudiante' => 'E001', 'idAsignacion' => 1, 'id_gestion' => 1],
        ]);

        Carbon::setTestNow('2026-11-29');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_it_downloads_integer_averages_and_student_details_for_the_technical_subject(): void
    {
        Excel::fake();

        $this->withSession(['gestion_activa' => 1])
            ->get('/curso/C1/bth-excelencia.xlsx')
            ->assertOk();

        Excel::assertDownloaded('BTH_Excelencia_C1_2026.xlsx', function ($export) {
            $this->assertSame([
                'N.º',
                'Estudiante',
                'RUDE',
                'CI',
                'Fecha de nacimiento',
                'Edad',
                'Promedio 2024',
                'Promedio 2025',
                'Promedio 2026',
                'Promedio final',
            ], $export->headings());

            $this->assertSame([
                1,
                'Paz Lopez Ana',
                '001234',
                '000789',
                '15/03/2010',
                '16 años 8 meses',
                80,
                87,
                90,
                86,
            ], $export->array()[0]);

            return true;
        });
    }

    public function test_it_rejects_export_when_the_course_has_no_technical_subject(): void
    {
        DB::table('materias')->where('id_materia', 10)->update(['area' => 'Matemática']);

        $this->withSession(['gestion_activa' => 1])
            ->get('/curso/C1/bth-excelencia.xlsx')
            ->assertNotFound();
    }

    public function test_it_writes_identifiers_as_text_and_averages_as_numeric_cells(): void
    {
        $contenido = Excel::raw(new BthExcelenciaCursoExport([[
            'nombre' => 'Paz Lopez Ana',
            'rude' => '001234',
            'ci' => '000789',
            'fecha_nacimiento' => '15/03/2010',
            'edad' => '16 años 8 meses',
            'promedio_2024' => 80,
            'promedio_2025' => 87,
            'promedio_2026' => 90,
            'promedio_final' => 86,
        ]]), ExcelWriter::XLSX);
        $archivoTemporal = tempnam(sys_get_temp_dir(), 'bth_');

        $this->assertNotFalse($archivoTemporal);

        try {
            file_put_contents($archivoTemporal, $contenido);
            $hoja = IOFactory::load($archivoTemporal)->getActiveSheet();

            $this->assertSame(DataType::TYPE_STRING, $hoja->getCell('C2')->getDataType());
            $this->assertSame('001234', $hoja->getCell('C2')->getValue());
            $this->assertSame(DataType::TYPE_NUMERIC, $hoja->getCell('G2')->getDataType());
            $this->assertSame(80, $hoja->getCell('G2')->getValue());
        } finally {
            if (is_string($archivoTemporal) && file_exists($archivoTemporal)) {
                unlink($archivoTemporal);
            }
        }
    }
}
