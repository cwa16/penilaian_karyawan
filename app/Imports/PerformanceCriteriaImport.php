<?php

namespace App\Imports;

use App\Models\PerformanceCriteria;
use App\Models\PerformanceScaleDescription;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PerformanceCriteriaImport implements ToCollection, WithMultipleSheets
{
    private int $importedCount = 0;

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function collection(Collection $rows): void
    {
        $currentSection = null;

        foreach ($rows as $row) {
            $colA = $this->cleanText($row[0] ?? null); // No / Sub-letter
            $colB = $this->cleanText($row[1] ?? null); // Section title / Kode (K1..K10)
            $colC = $this->cleanText($row[2] ?? null); // Aspek Penilaian PA
            $colD = $this->cleanText($row[3] ?? null); // Definisi

            $scales = [
                1 => $this->cleanText($row[4] ?? null), // Kurang (I)
                2 => $this->cleanText($row[5] ?? null), // Cukup (II)
                3 => $this->cleanText($row[6] ?? null), // Baik (III)
                4 => $this->cleanText($row[7] ?? null), // Baik Sekali (IV)
                5 => $this->cleanText($row[8] ?? null), // Istimewa (V)
            ];

            if ($colB === '') {
                continue;
            }

            // Skip header row (No | Kode | Aspek Penilaian PA | Definisi | ...)
            if (
                strcasecmp($colB, 'Kode') === 0 ||
                strcasecmp($colA, 'No') === 0 ||
                stripos($colC, 'Aspek Penilaian') !== false
            ) {
                continue;
            }

            // Section header row: Col B has section name, Col C..I are empty
            if ($colC === '' && $colD === '' && implode('', $scales) === '') {
                $currentSection = mb_substr($colB, 0, 100);
                continue;
            }

            // Criteria row requires both Kode (Col B) and Aspek Penilaian PA (Col C)
            if ($colC === '') {
                continue;
            }

            $criteria = PerformanceCriteria::where('code', $colB)->first();

            if ($criteria) {
                $criteria->update([
                    'section'     => $currentSection,
                    'name'        => $colC,
                    'description' => $colD !== '' ? $colD : null,
                ]);
            } else {
                $criteria = PerformanceCriteria::create([
                    'section'     => $currentSection,
                    'code'        => $colB,
                    'name'        => $colC,
                    'description' => $colD !== '' ? $colD : null,
                    'weight'      => 0,
                ]);
            }

            foreach ($scales as $score => $description) {
                PerformanceScaleDescription::updateOrCreate(
                    [
                        'criteria_id' => $criteria->id,
                        'score'       => $score,
                    ],
                    [
                        'description' => $description !== '' ? $description : '-',
                    ]
                );
            }

            $this->importedCount++;
        }
    }

    public function getImportedCount(): int
    {
        return $this->importedCount;
    }

    private function cleanText(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        $text = str_replace("\xC2\xA0", ' ', (string) $value);

        return trim($text);
    }
}
