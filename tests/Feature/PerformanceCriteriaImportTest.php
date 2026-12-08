<?php

use App\Models\PerformanceCriteria;
use App\Models\PerformanceScaleDescription;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

function createPanduanWorkbookFile(): UploadedFile
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Panduan (Rev)');

    $sheet->setCellValue('A1', 'BSKP');
    $sheet->setCellValue('A3', 'Panduan Penilaian Karyawan (Kualitatif)');
    $sheet->setCellValue('A4', 'Bahasa Indonesia');

    $sheet->setCellValue('A5', 'No');
    $sheet->setCellValue('B5', 'Kode');
    $sheet->setCellValue('C5', 'Aspek Penilaian PA    ');
    $sheet->setCellValue('D5', 'Definisi');
    $sheet->setCellValue('E5', 'Kategori Penilaian');
    $sheet->mergeCells('A5:A7');
    $sheet->mergeCells('B5:B7');
    $sheet->mergeCells('C5:C7');
    $sheet->mergeCells('D5:D7');
    $sheet->mergeCells('E5:I5');

    $sheet->setCellValue('E6', 'Kurang');
    $sheet->setCellValue('F6', 'Cukup');
    $sheet->setCellValue('G6', 'Baik');
    $sheet->setCellValue('H6', 'Baik Sekali');
    $sheet->setCellValue('I6', 'Istimewa');

    $sheet->setCellValue('E7', 'I');
    $sheet->setCellValue('F7', 'II');
    $sheet->setCellValue('G7', 'III');
    $sheet->setCellValue('H7', 'IV');
    $sheet->setCellValue('I7', 'V');

    $rows = [
        8  => [1, 'Hasil Kerja'],
        9  => ['A', 'K1', 'Kuantitas (Ktt)', 'Definisi K1', 'K1-1', 'K1-2', 'K1-3', 'K1-4', 'K1-5'],
        10 => ['B', 'K2', 'Kualitas (Klt)', 'Definisi K2', 'K2-1', 'K2-2', 'K2-3', 'K2-4', 'K2-5'],
        11 => [2, 'Sikap Kerja'],
        12 => ['A', 'K3', 'Motivasi & Tanggung Jawab (MTj)', 'Definisi K3', 'K3-1', 'K3-2', 'K3-3', 'K3-4', 'K3-5'],
        13 => ['B', 'K4', 'Kepedulian (K)', 'Definisi K4', 'K4-1', 'K4-2', 'K4-3', 'K4-4', 'K4-5'],
        14 => [3, 'Kepatuhan'],
        15 => ['A', 'K5', 'Patuh terhadap SOP', 'Definisi K5', 'K5-1', 'K5-2', 'K5-3', 'K5-4', 'K5-5'],
        16 => [4, 'Kerjasama'],
        17 => ['A', 'K6', 'Kesediaan Membantu di Bidang Pekerjaan (Ksd)', 'Definisi K6', 'K6-1', 'K6-2', 'K6-3', 'K6-4', 'K6-5'],
        18 => [5, 'Kematangan/ Kedewasaan'],
        19 => ['A', 'K7', 'Objektivitas Terhadap Masalah pekerjaan (Obj)', 'Definisi K7', 'K7-1', 'K7-2', 'K7-3', 'K7-4', 'K7-5'],
        20 => [6, 'Inisiatif'],
        21 => ['A', 'K8', 'Inisiatif', 'Definisi K8', 'K8-1', 'K8-2', 'K8-3', 'K8-4', 'K8-5'],
        22 => [7, 'Kreativitas'],
        23 => ['A', 'K9', 'Kreativitas', 'Definisi K9', 'K9-1', 'K9-2', 'K9-3', 'K9-4', 'K9-5'],
        24 => [8, 'Kemampuan Manajerial'],
        25 => ['A', 'K10', 'Penerapan PDCA', 'Definisi K10', 'K10-1', 'K10-2', 'K10-3', 'K10-4', 'K10-5'],
    ];

    foreach ($rows as $rowNum => $cols) {
        foreach ($cols as $idx => $value) {
            $colLetter = chr(ord('A') + $idx);
            $sheet->setCellValue("{$colLetter}{$rowNum}", $value);
        }
    }

    $sheet->mergeCells('B24:D24');

    $tmpPath = tempnam(sys_get_temp_dir(), 'criteria_') . '.xlsx';
    (new Xlsx($spreadsheet))->save($tmpPath);

    return new UploadedFile(
        $tmpPath,
        'panduan.xlsx',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        null,
        true
    );
}

test('can import criteria and scale descriptions from panduan excel format and render index', function () {
    $user = User::factory()->create();

    $file = createPanduanWorkbookFile();

    $response = $this->actingAs($user)
        ->post(route('criteria.import'), [
            'file' => $file,
        ]);

    $response->assertRedirect(route('criteria.index'));
    $response->assertSessionHas('success');

    expect(PerformanceCriteria::count())->toBe(10);
    expect(PerformanceScaleDescription::count())->toBe(50);

    $k1 = PerformanceCriteria::where('code', 'K1')->with('scales')->first();
    expect($k1->section)->toBe('Hasil Kerja')
        ->and($k1->name)->toBe('Kuantitas (Ktt)')
        ->and($k1->description)->toBe('Definisi K1')
        ->and((float) $k1->weight)->toBe(0.0)
        ->and($k1->scales->firstWhere('score', 1)->description)->toBe('K1-1')
        ->and($k1->scales->firstWhere('score', 5)->description)->toBe('K1-5');

    $k5 = PerformanceCriteria::where('code', 'K5')->first();
    expect($k5->section)->toBe('Kepatuhan');

    $k7 = PerformanceCriteria::where('code', 'K7')->first();
    expect($k7->section)->toBe('Kematangan/ Kedewasaan');

    $k10 = PerformanceCriteria::where('code', 'K10')->first();
    expect($k10->section)->toBe('Kemampuan Manajerial')
        ->and($k10->name)->toBe('Penerapan PDCA');

    // Verify index page renders without UnhandledMatchError
    $indexResponse = $this->actingAs($user)->get(route('criteria.index'));
    $indexResponse->assertOk()
        ->assertSee('Hasil Kerja')
        ->assertSee('Kepatuhan')
        ->assertSee('Kematangan/ Kedewasaan')
        ->assertSee('Kemampuan Manajerial')
        ->assertSee('Penerapan PDCA');
});

test('re-importing existing criteria updates details while preserving id and weight', function () {
    $user = User::factory()->create();

    $existing = PerformanceCriteria::create([
        'section'     => 'Old Section',
        'code'        => 'K1',
        'name'        => 'Old Name',
        'description' => 'Old Desc',
        'weight'      => 25,
    ]);

    $file = createPanduanWorkbookFile();

    $this->actingAs($user)
        ->post(route('criteria.import'), ['file' => $file])
        ->assertRedirect(route('criteria.index'));

    $updated = PerformanceCriteria::where('code', 'K1')->first();

    expect($updated->id)->toBe($existing->id)
        ->and((float) $updated->weight)->toBe(25.0)
        ->and($updated->section)->toBe('Hasil Kerja')
        ->and($updated->name)->toBe('Kuantitas (Ktt)')
        ->and($updated->description)->toBe('Definisi K1');
});

test('import rejects invalid empty workbook with error message', function () {
    $user = User::factory()->create();

    $spreadsheet = new Spreadsheet();
    $spreadsheet->getActiveSheet()->setCellValue('A1', 'Empty Sheet');
    $tmpPath = tempnam(sys_get_temp_dir(), 'empty_') . '.xlsx';
    (new Xlsx($spreadsheet))->save($tmpPath);

    $file = new UploadedFile(
        $tmpPath,
        'empty.xlsx',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        null,
        true
    );

    $response = $this->actingAs($user)
        ->from(route('criteria.index'))
        ->post(route('criteria.import'), ['file' => $file]);

    $response->assertRedirect(route('criteria.index'))
        ->assertSessionHas('error');
});
