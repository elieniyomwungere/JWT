<?php
// Chargeur simple de fichier .env local (facilite le déploiement multi-environnement)
$envPath = __DIR__ . '/.env';
if (!file_exists($envPath)) {
    $envPath = dirname(__DIR__) . '/.env';
}

if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Ignorer les commentaires
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        // Séparer clef/valeur au premier signe "="
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            
            // Enlever les guillemets éventuels
            $value = trim($value, '"\'');
            
            if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                putenv("{$name}={$value}");
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}

return [
    'DB_HOST' => getenv('DB_HOST') ?: 'localhost',
    'DB_NAME' => getenv('DB_NAME') ?: 'oauth',
    'DB_USER' => getenv('DB_USER') ?: 'root',
    'DB_PASS' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    'SMTP_HOST' => getenv('SMTP_HOST') ?: 'smtp.gmail.com',
    'SMTP_USER' => getenv('SMTP_USER') ?: 'elieniyomwuger@gmail.com',
    'SMTP_PASS' => getenv('SMTP_PASS') ?: 'rpzuboxbeekoduyb',
    'SMTP_PORT' => getenv('SMTP_PORT') ?: 587,
    'SMTP_FROM' => getenv('SMTP_FROM') ?: 'elieniyomwuger@gmail.com',
    'SMTP_FROM_NAME' => getenv('SMTP_FROM_NAME') ?: 'DevPro WorkSpace',
];
?>
