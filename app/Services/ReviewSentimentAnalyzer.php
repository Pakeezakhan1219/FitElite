<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class ReviewSentimentAnalyzer
{
    public function analyze(string $text): ?array
    {
        $python = base_path('ml/.venv/Scripts/python.exe');
        $script = base_path(
            'ml/review_sentiment/scripts/predict_sentiment.py'
        );

        if (!is_file($python) || !is_file($script)) {
            Log::error('Sentiment analyzer: Python or script not found', [
                'python_exists' => is_file($python),
                'script_exists' => is_file($script),
            ]);

            return null;
        }

        try {

            $systemRoot = getenv('SystemRoot')
                ?: ($_SERVER['SystemRoot'] ?? $_SERVER['SYSTEMROOT'] ?? null)
                ?: 'C:\\Windows';

            $process = new Process([$python, $script, $text], base_path());

            $process->setTimeout(30);

            $process->setEnv([
                'SystemRoot'       => $systemRoot,
                'WINDIR'           => $systemRoot,
                'PYTHONIOENCODING' => 'utf-8',
                'PYTHONUTF8'       => '1',
            ]);

            $process->run();


            if (!$process->isSuccessful()) {
                Log::error('Sentiment analyzer failed', [
                    'error' => $process->getErrorOutput(),
                    'exit_code' => $process->getExitCode(),
                ]);

                return null;
            }

            $result = json_decode($process->getOutput(), true);

            if (
                !is_array($result) ||
                !isset($result['sentiment'], $result['confidence']) ||
                !is_numeric($result['confidence'])
            ) {
                Log::error('Invalid sentiment prediction output');
                return null;
            }

            return [
                'sentiment' => $result['sentiment'],
                'confidence' => (float) $result['confidence'],
            ];
        } catch (\Throwable $e) {
            Log::error('Sentiment analyzer exception', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
