<?php

namespace App\Http\Controllers;

use App\Models\ModelMetric;
use App\Services\ModelVersionManager;
use Illuminate\Support\Facades\File;

class ModelController extends Controller
{
    /**
     * Tampilkan info & metrik tiap model, plus hasil seleksi fitur (fs_results.json)
     * dari versi aktif.
     */
    public function index(ModelVersionManager $manager)
    {
        $metrics   = ModelMetric::orderBy('algorithm')->get();
        $details   = [];
        $fsResults = null;

        foreach ($manager->currentAssignments() as $algo => $version) {
            if (! $version) {
                continue;
            }

            $details[$algo] = $version->metrics[ModelVersionManager::METRICS_KEY[$algo]] ?? null;

            // Kurva FS milik versi model "+FS" (sumber pemilihan fitur).
            if (str_ends_with($algo, '_fs') && $fsResults === null && $version->artifact_path) {
                $path = storage_path('models/' . $version->artifact_path . '/fs_results.json');
                if (File::exists($path)) {
                    $fsResults = json_decode(File::get($path), true);
                }
            }
        }

        return view('model-info', [
            'metrics'   => $metrics,
            'details'   => array_filter($details),
            'fsResults' => is_array($fsResults) ? $fsResults : null,
        ]);
    }
}
