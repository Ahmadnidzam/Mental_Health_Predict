<?php

namespace App\Http\Controllers;

use App\Models\ModelMetric;
use App\Models\Prediction;
use App\Services\ModelVersionManager;

class HomeController extends Controller
{
    private const BASE_DATASET_SIZE = 1841;

    public function index(ModelVersionManager $manager)
    {
        $totalPredictions = Prediction::count();
        $bestModel        = ModelMetric::orderByDesc('accuracy')->first();

        // Detail model terbaik (jumlah fitur, metode FS) dari versi aktifnya.
        $bestDetail = null;
        if ($bestModel) {
            $algo    = array_search($bestModel->algorithm, ModelVersionManager::METRICS_KEY, true);
            $version = $algo ? ($manager->currentAssignments()[$algo] ?? null) : null;
            $bestDetail = $version?->metrics[$bestModel->algorithm] ?? null;
        }

        // Metrik lengkap (F1, AUC lintas pengguna, fitur) tiap model dari versi aktifnya.
        $details = [];
        foreach ($manager->currentAssignments() as $algo => $version) {
            $key = ModelVersionManager::METRICS_KEY[$algo];
            if ($version && is_array($version->metrics[$key] ?? null)) {
                $details[$algo] = $version->metrics[$key];
            }
        }

        // Baca retrain_metadata.json untuk dataset size yang akurat
        $retrainMeta  = $this->readRetrainMeta();
        $datasetSize  = $retrainMeta['last_retrain_dataset_size'] ?? self::BASE_DATASET_SIZE;
        $lastRetrain  = $retrainMeta['last_retrain_timestamp']    ?? null;
        $retrainCount = $retrainMeta['retrains_count']            ?? 0;
        $userRows     = $retrainMeta['user_data_rows_used']       ?? 0;

        return view('home', [
            'totalPredictions' => $totalPredictions,
            'bestModel'        => $bestModel,
            'bestDetail'       => $bestDetail,
            'details'          => $details,
            'datasetSize'      => $datasetSize,
            'lastRetrain'      => $lastRetrain,
            'retrainCount'     => $retrainCount,
            'userRows'         => $userRows,
        ]);
    }

    private function readRetrainMeta(): array
    {
        $path = storage_path('models/retrain_metadata.json');
        if (! file_exists($path)) {
            return [];
        }
        $decoded = json_decode(file_get_contents($path), true);
        return is_array($decoded) ? $decoded : [];
    }
}
