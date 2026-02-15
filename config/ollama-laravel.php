<?php

return [
    'model' => env('OLLAMA_MODEL', 'qwen2.5:14b'),
    'url' => env('OLLAMA_URL', 'http://host.docker.internal:11434'),
    'connection' => [
        'timeout' => 300,
    ],
];
