<?php

return [
    'model' => env('OLLAMA_MODEL', 'qwen2.5:14b'),
    'url' => env('OLLAMA_URL', 'http://host.docker.internal:11434'),
    'connection' => [
        'timeout' => 300,
    ],
    'options' => [
        'temperature' => (float) env('OLLAMA_TEMPERATURE', 0.12),
        'num_predict' => (int) env('OLLAMA_NUM_PREDICT', 220),
        'num_ctx' => (int) env('OLLAMA_NUM_CTX', 8192),
    ],
];
