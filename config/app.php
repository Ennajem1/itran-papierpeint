<?php
return [
    'env' => $_ENV['APP_ENV'] ?? 'production',
    'url' => $_ENV['APP_URL'] ?? 'https://itranpapierpeint.com',
    'default_lang' => 'fr',
    'supported_langs' => ['fr', 'ar', 'en']
];
