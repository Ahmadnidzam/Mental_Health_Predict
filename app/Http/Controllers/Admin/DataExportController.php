<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prediction;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataExportController extends Controller
{
    /**
     * 21 kolom fitur + label. Urutan baku sesuai dataset & predict pipeline.
     */
    private const HEADER = [...Prediction::FEATURE_FIELDS, Prediction::TARGET];

    public function export(): StreamedResponse
    {
        $base = storage_path('models/data/' . Prediction::DATASET_FILE);
        $user = storage_path('models/data/user_contributions.csv');
        $filename = 'total_records_' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($base, $user): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, self::HEADER);

            $this->streamCsv($out, $base);
            $this->streamCsv($out, $user);

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Stream baris data dari sebuah CSV, memetakan tiap baris ke urutan HEADER
     * berdasarkan nama kolom di baris header sumber. Header sumber dilewati.
     */
    private function streamCsv($out, string $path): void
    {
        if (! is_file($path)) {
            return;
        }

        $handle = fopen($path, 'r');
        if ($handle === false) {
            return;
        }

        $sourceHeader = fgetcsv($handle);
        if ($sourceHeader === false) {
            fclose($handle);
            return;
        }
        $sourceHeader = array_map('trim', $sourceHeader);

        // Lewati file berskema lama (mis. user_contributions.csv sebelum retrain pertama).
        if (array_diff(self::HEADER, $sourceHeader) !== []) {
            fclose($handle);
            return;
        }

        while (($row = fgetcsv($handle)) !== false) {
            $assoc = @array_combine($sourceHeader, $row);
            if ($assoc === false) {
                continue;
            }

            $mapped = [];
            foreach (self::HEADER as $col) {
                $mapped[] = $assoc[$col] ?? '';
            }

            fputcsv($out, $mapped);
        }

        fclose($handle);
    }
}
