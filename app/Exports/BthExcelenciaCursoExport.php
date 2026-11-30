<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BthExcelenciaCursoExport extends DefaultValueBinder implements FromArray, WithColumnFormatting, WithColumnWidths, WithCustomValueBinder, WithHeadings, WithStyles, WithTitle
{
    public function __construct(private array $filas) {}

    public function array(): array
    {
        return array_map(
            fn (int $indice, array $fila) => [
                $indice + 1,
                $fila['nombre'],
                $fila['rude'],
                $fila['ci'],
                $fila['fecha_nacimiento'],
                $fila['edad'],
                $fila['promedio_2024'],
                $fila['promedio_2025'],
                $fila['promedio_2026'],
                $fila['promedio_final'],
            ],
            array_keys($this->filas),
            $this->filas,
        );
    }

    public function headings(): array
    {
        return [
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
        ];
    }

    public function title(): string
    {
        return 'BTH Excelencia';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 7,
            'B' => 36,
            'C' => 20,
            'D' => 16,
            'E' => 20,
            'F' => 19,
            'G' => 16,
            'H' => 16,
            'I' => 16,
            'J' => 16,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'G' => '0',
            'H' => '0',
            'I' => '0',
            'J' => '0',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
            ],
            'A:J' => [
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ],
            'A:A' => [
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            'G:J' => [
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }

    public function bindValue(Cell $cell, $value): bool
    {
        if ($cell->getRow() > 1 && in_array($cell->getColumn(), ['C', 'D'], true) && $value !== null) {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }
}
