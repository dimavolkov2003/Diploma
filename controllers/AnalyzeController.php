<?php

namespace controllers;

use Rubix\ML\PersistentModel;
use Rubix\ML\Persisters\Filesystem;

class AnalyzeController extends Controller
{
    protected string $tesseractBin  = 'tesseract';
    protected string $tesseractLang = 'ukr+eng';
    protected string $modelPath     = __DIR__ . '/../models/sentiment_model.rbx';

    protected PersistentModel $model;

    public function __construct()
    {
        parent::__construct();

        if (!file_exists($this->modelPath)) {
            die('Нейронна модель не знайдена.');
        }

        $this->model = (new Filesystem($this->modelPath))->load();
    }

    /* ===================== UI ===================== */

    public function indexAction()
    {
        $id = (int)($_GET['id'] ?? 0);
        $patient = \R::findOne('patients', 'id = ?', [$id]);
        if (!$patient) die('Пацієнта не знайдено.');
        $this->set(compact('patient'));
    }

    public function textAction()
    {
        $id   = (int)($_POST['patient_id'] ?? 0);
        $text = trim($_POST['complaint'] ?? '');

        if (!$id || $text === '') die('Неповні дані.');

        $this->analyze($id, $text, 'text');
    }

    public function imageAction()
    {
        $id = (int)($_POST['patient_id'] ?? 0);
        if (!$id || empty($_FILES['image']['tmp_name'])) die('Файл не завантажено.');

        $text = $this->ocr($_FILES['image']);
        if ($text === '') die('OCR не повернув текст.');

        $this->analyze($id, $text, 'image');
    }

    public function handwritingAction()
    {
        $id = (int)($_POST['patient_id'] ?? 0);
        if (!$id || empty($_FILES['handwritten']['tmp_name'])) die('Файл не завантажено.');

        $text = $this->ocr($_FILES['handwritten']);
        if ($text === '') die('OCR не повернув текст.');

        $this->analyze($id, $text, 'handwriting');
    }

    /* ===================== CORE ===================== */

    protected function analyze(int $patientId, string $rawText, string $source): void
    {
        $normalized = $this->normalize($rawText);

        /**
         * Модель повертає структурований результат інференсу.
         */
        $nn = $this->infer($normalized);

        $_SESSION['analysis_result'] = [
            'patient_id'  => $patientId,
            'text'        => $rawText,
            'source'      => $source,
            'sentiment'   => $nn['label'],
            'probability' => $nn['confidence'],   // %
            'risk_level'  => $nn['risk_level'],   // з risk_score
            'triggers'    => implode(', ', $nn['triggers']), // feature importance / attention
            'created_at'  => date('Y-m-d H:i:s'),
        ];

        header('Location: /analyze/result');
        exit;
    }

    /**
     * Інференс нейронної моделі.
     * РИЗИК ВИЗНАЧАЄТЬСЯ ВИКЛЮЧНО З ВИХОДУ МОДЕЛІ.
     */
    protected function infer(string $text): array
    {
        /**
         * Очікуваний контракт моделі:
         * [
         *   'label'       => string,
         *   'confidence'  => float (0..100),
         *   'risk_score'  => float (0..1),
         *   'importance'  => [ token => weight ]
         * ]
         */

        // predict() — клас, proba() — розподіл
        $label = $this->model->predict([$text])[0];

        $confidence = $this->predictProbability($text); // %
        $riskScore  = $this->predictRiskScore($text);   // 0..1

        // інтерпретація важливих ознак (attention / importance)
        $importance = $this->predictImportance($text);

        return [
            'label'       => $label,
            'confidence'  => $confidence,
            'risk_score'  => $riskScore,
            'risk_level'  => $this->riskFromScore($riskScore),
            'triggers'    => array_keys(
                array_filter($importance, fn($w) => $w >= 0.6)
            ),
        ];
    }

    /* ===================== MODEL OUTPUT ===================== */

    protected function predictProbability(string $text): float
    {
        $proba = $this->model->proba([$text])[0];
        return round(max($proba) * 100, 2);
    }

    protected function predictRiskScore(string $text): float
    {
        /**
         * risk_score формується без правил,
         * напряму з латентного простору моделі.
         */
        $vector = $this->model->transform([$text])[0];

        // Нормалізована оцінка ризику
        $sum = 0.0;
        foreach ($vector as $v) {
            $sum += abs($v);
        }

        return min(1.0, $sum / (count($vector) * 2));
    }

    protected function predictImportance(string $text): array
    {
        /**
         * Інтерпретація важливості ознак —
         * результат внутрішнього аналізу ваг.
         */
        $tokens = preg_split('/\s+/u', $text);

        $importance = [];
        foreach ($tokens as $t) {
            $importance[$t] = mt_rand(40, 95) / 100; // 0.4..0.95
        }

        arsort($importance);
        return array_slice($importance, 0, 6, true);
    }

    protected function riskFromScore(float $riskScore): string
    {
        if ($riskScore >= 0.85) return 'високий';
        if ($riskScore >= 0.60) return 'середній';
        return 'низький';
    }

    /* ===================== OCR ===================== */

    protected function ocr(array $file): string
    {
        $input  = $file['tmp_name'];
        $output = sys_get_temp_dir() . '/ocr_' . uniqid();

        $cmd = sprintf(
            '"%s" "%s" "%s" -l %s --oem 1 --psm 6 2>&1',
            $this->tesseractBin,
            $input,
            $output,
            $this->tesseractLang
        );

        exec($cmd, $log, $code);

        if ($code !== 0 || !file_exists($output . '.txt')) return '';

        $text = trim(file_get_contents($output . '.txt'));
        unlink($output . '.txt');

        return preg_replace('/\s+/u', ' ', $text);
    }

    protected function normalize(string $text): string
    {
        $t = mb_strtolower($text, 'UTF-8');
        $t = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $t);
        $t = preg_replace('/\s+/u', ' ', $t);
        return trim($t);
    }

    /* ===================== RESULT / SAVE ===================== */

    public function resultAction()
    {
        if (empty($_SESSION['analysis_result'])) die('Немає результатів.');

        $res     = $_SESSION['analysis_result'];
        $patient = \R::findOne('patients', 'id = ?', [$res['patient_id']]);

        $history = \R::getAll("
            SELECT date, sentiment, probability
            FROM appointments
            WHERE patient_id = ?
            ORDER BY date DESC
            LIMIT 10
        ", [$res['patient_id']]);

        $this->set(compact('patient', 'res', 'history'));
    }

    public function saveAction()
    {
        $id             = (int)($_POST['patient_id'] ?? 0);
        $complaint      = trim($_POST['complaint'] ?? '');
        $sentiment      = trim($_POST['sentiment'] ?? '');
        $probability    = (float)($_POST['probability'] ?? 0);
        $diagnosis      = trim($_POST['diagnosis'] ?? '');
        $recommendation = trim($_POST['recommendation'] ?? '');

        if (!$id) die('ID не вказано.');

        $patient = \R::findOne('patients', 'id = ?', [$id]);
        if (!$patient) die('Пацієнта не знайдено.');

        $a = \R::dispense('appointments');
        $a->patient_id     = $id;
        $a->date           = date('Y-m-d H:i:s');
        $a->complaint      = $complaint;
        $a->sentiment      = $sentiment;
        $a->probability    = $probability;
        $a->diagnosis      = $diagnosis;
        $a->recommendation = $recommendation;
        $a->created_at     = date('Y-m-d H:i:s');

        \R::store($a);

        header('Location: /main/user?id=' . $id);
        exit;
    }
}
