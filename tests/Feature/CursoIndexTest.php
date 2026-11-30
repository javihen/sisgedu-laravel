<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CursoIndexTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('inscripciones');
        Schema::dropIfExists('cursos');

        Schema::create('cursos', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->integer('nivel');
            $table->integer('grado');
            $table->string('paralelo');
            $table->string('turno');
        });
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id('id_inscripcion');
            $table->string('id_curso');
            $table->unsignedBigInteger('id_gestion');
        });

        DB::table('cursos')->insert([
            ['id' => 'S1AM', 'nivel' => 2, 'grado' => 1, 'paralelo' => 'A', 'turno' => 'M'],
            ['id' => 'S1BM', 'nivel' => 2, 'grado' => 1, 'paralelo' => 'B', 'turno' => 'M'],
            ['id' => 'S1AT', 'nivel' => 2, 'grado' => 1, 'paralelo' => 'A', 'turno' => 'T'],
            ['id' => 'P6AM', 'nivel' => 1, 'grado' => 6, 'paralelo' => 'A', 'turno' => 'M'],
        ]);
        DB::table('inscripciones')->insert([
            ['id_curso' => 'S1AM', 'id_gestion' => 2026],
            ['id_curso' => 'S1AM', 'id_gestion' => 2026],
            ['id_curso' => 'S1BM', 'id_gestion' => 2026],
            ['id_curso' => 'S1AT', 'id_gestion' => 2026],
            ['id_curso' => 'S1AT', 'id_gestion' => 2025],
        ]);
    }

    public function test_it_renders_course_cards_and_counts_from_the_database_by_level_and_shift(): void
    {
        $response = $this->withSession(['gestion_activa' => 2026])->get('/curso');

        $response->assertOk()
            ->assertSee('data-filter="inicial"', false)
            ->assertSee('data-filter="primaria"', false)
            ->assertSee('data-filter="secundaria"', false)
            ->assertSee('data-level="secundaria" data-turno="M"', false)
            ->assertSee('data-level="secundaria" data-turno="T"', false)
            ->assertSee('data-course-id="S1AM"', false)
            ->assertSee('data-course-id="S1AT"', false)
            ->assertSee('3 Estudiantes')
            ->assertSee('1 Estudiante')
            ->assertSee('>4</span>', false);

        $this->assertSame(3, substr_count($response->getContent(), 'class="course-card bg-surface-container-lowest'));
    }
}
