<?php

return [
    'provider' => env('AI_PROVIDER', 'local'),
    'ollama_url' => env('OLLAMA_URL', 'http://127.0.0.1:11434'),
    'ollama_model' => env('OLLAMA_MODEL', 'llama3.2:3b'),
    'timeout' => (int) env('AI_TIMEOUT', 20),
];
