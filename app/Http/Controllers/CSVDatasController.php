<?php

namespace App\Http\Controllers;

use App\Models\FromExcel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class CSVDatasController extends Controller
{
    /**
     * Menampilkan halaman Excel.
     */
    public function index()
    {
        $import = FromExcel::latest('id')->first();

        return view('/dokumen/xlsheet', [
            'filename' => $import?->filename,
            'headers' => $import?->headers ?? [],
            'excelData' => collect($import?->rows ?? []),
        ]);
    }

    /**
     * Mengunggah dan mengimpor file Excel.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file_excel' => [
                'required',
                'file',
                'mimes:xlsx,xls',
                'max:10240',
            ],
        ], [
            'file_excel.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'file_excel.file' => 'File yang diunggah tidak valid.',
            'file_excel.mimes' => 'Format file harus .xlsx atau .xls.',
            'file_excel.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        $file = $request->file('file_excel');

        try {
            // Membaca file Excel.
            $spreadsheet = IOFactory::load($file->getRealPath());

            // Mengambil worksheet pertama yang aktif.
            $sheet = $spreadsheet->getActiveSheet();

            // Mengubah isi worksheet menjadi array.
            $rawRows = $sheet->toArray(
                null,
                true,
                true,
                false
            );

            if (empty($rawRows)) {
                return back()->withErrors([
                    'file_excel' => 'File Excel tidak memiliki data.',
                ]);
            }

            // Menentukan jumlah kolom berdasarkan isi worksheet.
            $columnCount = max(array_map('count', $rawRows));

            // Mengambil baris pertama sebagai header.
            $rawHeaders = array_pad(
                array_values($rawRows[0]),
                $columnCount,
                null
            );

            // Memastikan header tidak sepenuhnya kosong.
            $hasHeader = collect($rawHeaders)->contains(
                fn ($header) => trim((string) ($header ?? '')) !== ''
            );

            if (!$hasHeader) {
                return back()->withErrors([
                    'file_excel' => 'Baris pertama harus berisi header kolom.',
                ]);
            }

            // Membersihkan dan menyiapkan header.
            $headers = [];

            foreach ($rawHeaders as $index => $header) {
                $header = trim((string) ($header ?? ''));

                $headers[] = $header !== ''
                    ? $header
                    : 'Kolom ' . ($index + 1);
            }

            // Mengambil seluruh baris setelah header.
            $rows = [];

            foreach (array_slice($rawRows, 1) as $row) {
                $row = array_values($row);

                // Menyamakan jumlah nilai dengan jumlah header.
                $row = array_pad(
                    array_slice($row, 0, $columnCount),
                    $columnCount,
                    null
                );

                // Melewati baris yang sepenuhnya kosong.
                $hasData = collect($row)->contains(
                    fn ($value) => $value !== null
                        && trim((string) $value) !== ''
                );

                if (!$hasData) {
                    continue;
                }

                $rows[] = $row;
            }

            // Mengganti data lama dengan data baru secara atomik.
            DB::transaction(function () use ($file, $headers, $rows) {
                FromExcel::query()->delete();

                FromExcel::create([
                    'filename' => $file->getClientOriginalName(),
                    'headers' => $headers,
                    'rows' => $rows,
                ]);
            });

            $spreadsheet->disconnectWorksheets();

            return redirect()
                ->route('xlsheet.index')
                ->with('success', 'Data Excel berhasil diimpor.');

        } catch (\Throwable $exception) {

            report($exception);

            return back()->withErrors([
                'file_excel' => 'Gagal membaca atau mengimpor file Excel. Pastikan file tidak rusak dan formatnya benar. \n '.$exception,
            ]);
        }
    }

    /**
     * Mengekspor data MySQL menjadi file Excel.
     */
    public function export()
    {
        $import = FromExcel::latest('id')->first();

        if (!$import) {
            return redirect()
                ->route('xlsheet.index')
                ->withErrors([
                    'file_excel' => 'Belum ada data Excel untuk diekspor.',
                ]);
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Data Excel');

        // Menuliskan header.
        foreach ($import->headers as $index => $header) {
            $column = Coordinate::stringFromColumnIndex($index + 1);

            $this->writeCell(
                $sheet,
                $column . '1',
                $header
            );
        }

        // Menuliskan isi data.
        foreach ($import->rows as $rowIndex => $row) {
            foreach ($row as $columnIndex => $value) {
                $column = Coordinate::stringFromColumnIndex(
                    $columnIndex + 1
                );

                $cell = $column . ($rowIndex + 2);

                $this->writeCell($sheet, $cell, $value);
            }
        }

        // Mengirim file Excel langsung ke browser.
        return response()->streamDownload(
            function () use ($spreadsheet) {
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');

                $spreadsheet->disconnectWorksheets();
            },
            'data_excel.xlsx',
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        );
    }

    private function writeCell($sheet, string $cell, $value): void
    {
        if (
            is_string($value)
            && preg_match('/^[\s]*[=+\-@]/u', $value)
        ) {
            $sheet->setCellValueExplicit(
                $cell,
                $value,
                DataType::TYPE_STRING
            );

            return;
        }

        $sheet->setCellValue($cell, $value);
    }
}
