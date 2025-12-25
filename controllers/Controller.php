<?php

namespace controllers;

use View;
use models\Model;
use Exception;

abstract class Controller
{
    public $route = [];
    public $view;
    public $layout;
    public $vars = [];

    protected string $aiModelPath;

    protected string $tesseractBin = '/usr/bin/tesseract';

    protected string $tesseractLang = 'ukr+eng';

    public function __construct($route)
    {
        Model::instance();

        $this->route = $route;
        $this->view  = $route['action'];

        $this->aiModelPath = ROOT . '/storage/ai_model.rbx';
    }

    public function getView()
    {
        $vObj = new View($this->route, $this->layout, $this->view);
        $vObj->render($this->vars);
    }

    public function set($vars)
    {
        $this->vars = $vars;
    }

    public function isAjax(): bool
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
            && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';
    }


    public function loadView($view, $vars = [])
    {
        extract($vars);
        require ROOT . "/views/{$this->route['prefix']}{$this->route['controller']}/{$view}.php";
    }

    protected function ocr(array $file): string
    {
        if (empty($file['tmp_name']) || !file_exists($file['tmp_name'])) {
            return '';
        }

        $input  = escapeshellarg($file['tmp_name']);
        $output = escapeshellarg(sys_get_temp_dir() . '/ocr_' . uniqid());

        $cmd = "{$this->tesseractBin} {$input} {$output} -l {$this->tesseractLang} --oem 1 --psm 6";

        exec($cmd, $log, $code);

        if ($code !== 0 || !file_exists(trim($output, "'") . '.txt')) {
            return '';
        }

        $text = file_get_contents(trim($output, "'") . '.txt');
        unlink(trim($output, "'") . '.txt');

        return $this->normalizeText($text);
    }

    protected function normalizeText(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^а-яa-z0-9\s]/ui', ' ', $text);
        $text = preg_replace('/\s+/u', ' ', $text);

        return trim($text);
    }

    protected function aiPredict(string $text): array
    {
        if (!file_exists($this->aiModelPath)) {
            throw new Exception('Нейронна модель не ініціалізована');
        }

        $ai = new \controllers\AiController($this->route);

        return $ai->predict($text);
    }

    protected function interpretPrediction(array $result): array
    {
        $label = $result['label'];
        $confidence = $result['confidence'];

        $risk = 'низький';

        if ($label === 'негативний' && $confidence > 0.85) {
            $risk = 'високий';
        } elseif ($label === 'негативний') {
            $risk = 'середній';
        }

        return [
            'sentiment'   => $label,
            'probability' => round($confidence * 100, 2),
            'risk_level'  => $risk,
            'distribution'=> $result['distribution']
        ];
    }

    protected function fail(string $message): void
    {
        throw new Exception($message);
    }
}
