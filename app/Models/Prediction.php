<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    use HasFactory;

    /**
     * Dataset dasar: Anonymized TPB-Based Feature Matrix from Lengthy Indonesian
     * Facebook Posts (Yuliazmi dkk., Mendeley Data, DOI 10.17632/6y6fgjcysj.1, CC BY 4.0).
     */
    public const DATASET_FILE = 'anonymized_features_S1_S21.csv';

    public const TARGET = 'label_KSC';

    /** Kode kelas -> label di dataset (label_KSC disimpan sebagai 0/1). */
    public const LABEL_CODES = [0 => 'NKSC', 1 => 'KSC'];

    /** 21 fitur TPB (input form / CSV), urutan sama dengan dataset. Semua numerik. */
    public const FEATURE_FIELDS = [
        'S1_Gender', 'S2_Age', 'S3_Job', 'S4_Education', 'S5_NumSocialMedia',
        'S6_TotalFBPosts', 'S7_LengthyFBPosts', 'S8_WordCount', 'S9_SentenceCount',
        'S10_DominantEmotion', 'S11_DominantSentiment', 'S12_PostType', 'S13_PostingTime',
        'S14_PostingDay', 'S15_LikesCount', 'S16_CommentsCount', 'S17_COVIDPeriod',
        'S18_MediaPresence', 'S19_TopicCategory', 'S20_MutualFriendshipType',
        'S21_TaggedFriends',
    ];

    /** Nama pendek fitur untuk tampilan, dikelompokkan per komponen TPB (README dataset). */
    public const TPB_GROUPS = [
        'Attitude' => [
            'S1_Gender' => 'Gender', 'S2_Age' => 'Usia', 'S3_Job' => 'Pekerjaan',
            'S4_Education' => 'Pendidikan', 'S5_NumSocialMedia' => 'Jumlah media sosial',
            'S6_TotalFBPosts' => 'Total postingan FB', 'S7_LengthyFBPosts' => 'Postingan panjang',
            'S8_WordCount' => 'Jumlah kata', 'S9_SentenceCount' => 'Jumlah kalimat',
        ],
        'Subjective Norm' => [
            'S10_DominantEmotion' => 'Emosi dominan', 'S11_DominantSentiment' => 'Sentimen dominan',
            'S12_PostType' => 'Jenis postingan', 'S13_PostingTime' => 'Waktu posting',
            'S14_PostingDay' => 'Hari posting', 'S15_LikesCount' => 'Jumlah like',
            'S16_CommentsCount' => 'Jumlah komentar',
        ],
        'Perceived Behavioral Control' => [
            'S17_COVIDPeriod' => 'Periode COVID', 'S18_MediaPresence' => 'Ada media',
            'S19_TopicCategory' => 'Topik LDA', 'S20_MutualFriendshipType' => 'Tipe pertemanan',
            'S21_TaggedFriends' => 'Teman di-tag',
        ],
    ];

    /** 'S8_WordCount' -> 'Jumlah kata' (nama asli bila tak dikenal). */
    public static function featureName(string $code): string
    {
        foreach (self::TPB_GROUPS as $features) {
            if (isset($features[$code])) {
                return $features[$code];
            }
        }

        return $code;
    }

    /** Prediksi dibuat dengan skema fitur dataset saat ini (bukan dataset lama). */
    public function usesCurrentSchema(): bool
    {
        $features = $this->input_features;

        return is_array($features)
            && count(array_diff(self::FEATURE_FIELDS, array_keys($features))) === 0;
    }

    protected $fillable = [
        'user_id',
        'selected_model',
        'input_features',
        'final_prediction',
        'confidence',
        // Kolom lama (nullable, diisi null untuk record baru dengan single-model)
        'knn_prediction', 'svm_prediction', 'dt_prediction',
        'knn_confidence', 'svm_confidence', 'dt_confidence',
    ];

    protected $casts = [
        'input_features'   => 'array',
        'final_prediction' => 'integer',
        'knn_prediction'   => 'integer',
        'svm_prediction'   => 'integer',
        'dt_prediction'    => 'integer',
        'confidence'       => 'float',
        'knn_confidence'   => 'float',
        'svm_confidence'   => 'float',
        'dt_confidence'    => 'float',
    ];

    /** Model aktif (tubes ILDAT) + key lama agar riwayat prediksi tetap terbaca. */
    public static array $modelLabels = [
        'rf_base'  => 'Random Forest',
        'rf_fs'    => 'Random Forest + FS',
        'xgb_base' => 'XGBoost',
        'xgb_fs'   => 'XGBoost + FS',
        'knn'     => 'KNN',
        'knn_hpo' => 'KNN + HPO',
        'svm'     => 'SVM',
        'svm_hpo' => 'SVM + HPO',
        'dt'      => 'Decision Tree',
        'dt_hpo'  => 'Decision Tree + HPO',
    ];

    public static function riskLabel(int $value): string
    {
        return match ($value) {
            0       => 'Bukan Berbagi Pengetahuan',
            1       => 'Berbagi Pengetahuan',
            default => 'Tidak diketahui',
        };
    }

    public function getModelLabelAttribute(): string
    {
        return self::$modelLabels[$this->selected_model] ?? strtoupper($this->selected_model ?? '-');
    }

    public function getFinalLabelAttribute(): string
    {
        // Riwayat dari dataset kesehatan mental lama punya kode kelas berbeda arti.
        if (! $this->usesCurrentSchema()) {
            return 'Data lama';
        }

        return self::riskLabel($this->final_prediction);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
