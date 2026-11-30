<?php

namespace App\Exports;

use App\Models\Curso;
use App\Models\Gestion;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class CentralizadorCursoExport implements FromArray, WithColumnWidths, WithCustomStartCell, WithEvents, WithTitle
{
    public function __construct(
        private Curso $curso,
        private ?Gestion $gestion,
        private Collection $asignaciones,
        private Collection $inscripciones,
        private array $calificaciones,
    ) {}

    public function array(): array
    {
        return $this->inscripciones
            ->values()
            ->map(function ($inscripcion, $indice) {
                $estudiante = $inscripcion->estudiante;
                $fila = [
                    $indice + 1,
                    $estudiante->id_estudiante,
                    trim("{$estudiante->appaterno} {$estudiante->apmaterno} {$estudiante->nombres}"),
                    $estudiante->rude,
                ];

                foreach ($this->asignaciones as $asignacion) {
                    $notas = $this->calificaciones[$estudiante->id_estudiante][$asignacion->idAsignacion] ?? [];
                    $registradas = array_filter($notas, fn ($nota) => is_numeric($nota));

                    foreach ([1, 2, 3] as $periodo) {
                        $fila[] = isset($notas[$periodo]) && is_numeric($notas[$periodo])
                            ? (int) round($notas[$periodo])
                            : null;
                    }

                    $fila[] = $registradas !== []
                        ? (int) round(array_sum($registradas) / count($registradas))
                        : null;
                }

                return $fila;
            })
            ->all();
    }

    public function startCell(): string
    {
        return 'A7';
    }

    public function title(): string
    {
        return 'Centralizador';
    }

    public function columnWidths(): array
    {
        $anchos = [
            'A' => 7,
            'B' => 15,
            'C' => 34,
            'D' => 20,
        ];

        for ($columna = 5; $columna <= 4 + ($this->asignaciones->count() * 4); $columna++) {
            $anchos[Coordinate::stringFromColumnIndex($columna)] = 13;
        }

        return $anchos;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $ultimaColumna = Coordinate::stringFromColumnIndex(max(4, 4 + ($this->asignaciones->count() * 4)));
                $ultimaFila = 6 + $this->inscripciones->count();

                $sheet->mergeCells("A1:{$ultimaColumna}1");
                $sheet->setCellValue('A1', 'CENTRALIZADOR DE CALIFICACIONES');
                $sheet->mergeCells("A2:{$ultimaColumna}2");
                $sheet->setCellValue('A2', "Curso: {$this->curso->display_name}");
                $sheet->mergeCells("A3:{$ultimaColumna}3");
                $sheet->setCellValue(
                    'A3',
                    'Gestión: '.($this->gestion?->anio ?? 'Sin gestión activa').' | Estudiantes: '.$this->inscripciones->count()
                );

                foreach ([
                    'A' => 'N.º',
                    'B' => 'Código',
                    'C' => 'Estudiante',
                    'D' => 'RUDE',
                ] as $columna => $encabezado) {
                    $sheet->mergeCells("{$columna}5:{$columna}6");
                    $sheet->setCellValue("{$columna}5", $encabezado);
                }

                $columna = 5;
                foreach ($this->asignaciones as $asignacion) {
                    $primeraColumna = Coordinate::stringFromColumnIndex($columna);
                    $ultimaColumnaMateria = Coordinate::stringFromColumnIndex($columna + 3);
                    $sheet->mergeCells("{$primeraColumna}5:{$ultimaColumnaMateria}5");
                    $sheet->setCellValue("{$primeraColumna}5", $asignacion->materia->area);

                    foreach (['1er trimestre', '2do trimestre', '3er trimestre', 'Promedio final'] as $indice => $periodo) {
                        $sheet->setCellValue(Coordinate::stringFromColumnIndex($columna + $indice).'6', $periodo);
                    }

                    $columna += 4;
                }

                $sheet->getStyle("A1:{$ultimaColumna}1")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '123B70']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getStyle("A2:{$ultimaColumna}3")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => '1E293B']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getStyle("A5:{$ultimaColumna}5")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);
                $sheet->getStyle("A6:{$ultimaColumna}6")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '1E3A8A']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);
                $sheet->getStyle("A5:{$ultimaColumna}{$ultimaFila}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'CBD5E1'],
                        ],
                    ],
                ]);
                if ($this->inscripciones->isNotEmpty()) {
                    $sheet->getStyle("A7:{$ultimaColumna}{$ultimaFila}")
                        ->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER);
                    $sheet->getStyle("C7:C{$ultimaFila}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                    foreach ($this->array() as $indiceFila => $fila) {
                        foreach (array_slice($fila, 4, null, true) as $indiceColumna => $nota) {
                            $celda = Coordinate::stringFromColumnIndex($indiceColumna + 1).($indiceFila + 7);
                            $color = $nota === null
                                ? ['F1F5F9', '64748B']
                                : ($nota < 51 ? ['FEE2E2', 'B91C1C'] : ['DCFCE7', '15803D']);
                            $sheet->getStyle($celda)->applyFromArray([
                                'font' => ['bold' => true, 'color' => ['rgb' => $color[1]]],
                                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $color[0]]],
                                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                            ]);
                        }
                    }
                }

                $sheet->getRowDimension(1)->setRowHeight(28);
                $sheet->getRowDimension(5)->setRowHeight(32);
                $sheet->getRowDimension(6)->setRowHeight(36);
                $sheet->freezePane('E7');
                $sheet->setShowGridlines(false);
                $sheet->getSheetView()->setZoomScale(80);
                $sheet->getPageSetup()
                    ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
                    ->setPaperSize(PageSetup::PAPERSIZE_A3)
                    ->setFitToWidth(1)
                    ->setFitToHeight(0)
                    ->setFitToPage(true);
                $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5, 6);
            },
        ];
    }
}
