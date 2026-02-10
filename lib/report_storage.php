<?php

function load_forms_config()
{
    $forms = require __DIR__ . '/../config/forms.php';
    if (!is_array($forms) || !$forms) {
        return [];
    }
    return $forms;
}

function first_array_key(array $array)
{
    foreach ($array as $key => $value) {
        return $key;
    }
    return null;
}

function ensure_storage_dir($dir)
{
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

function report_safe_id($id)
{
    return preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$id);
}

function report_file_path($dir, $id)
{
    $safeId = report_safe_id($id);
    if ($safeId === '') {
        return null;
    }
    return rtrim($dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $safeId . '.json';
}

function list_reports($dir)
{
    ensure_storage_dir($dir);
    $files = glob(rtrim($dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '*.json');
    if (!$files) {
        return [];
    }

    $reports = [];
    foreach ($files as $filePath) {
        $basename = basename($filePath, '.json');
        $mtime = filemtime($filePath);
        $reports[] = [
            'id' => $basename,
            'filename' => basename($filePath),
            'updated_at' => date('Y-m-d H:i:s', $mtime),
            'updated_at_ts' => $mtime,
        ];
    }

    usort($reports, function ($a, $b) {
        if ($a['updated_at_ts'] === $b['updated_at_ts']) {
            return strcmp($b['id'], $a['id']);
        }
        return ($a['updated_at_ts'] < $b['updated_at_ts']) ? 1 : -1;
    });

    return $reports;
}

function save_report($dir, $payload, $reportId = null, $prefix = 'report')
{
    ensure_storage_dir($dir);

    $id = report_safe_id($reportId);
    if ($id === '') {
        $safePrefix = report_safe_id($prefix);
        if ($safePrefix === '') {
            $safePrefix = 'report';
        }
        $id = $safePrefix . '_' . date('Ymd_His') . '_' . substr(bin2hex(random_bytes(4)), 0, 6);
    }

    $path = report_file_path($dir, $id);
    if ($path === null) {
        throw new RuntimeException('ID report non valido.');
    }

    $record = [
        'id' => $id,
        'saved_at' => date('c'),
        'payload' => is_array($payload) ? $payload : [],
    ];

    $json = json_encode($record, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        throw new RuntimeException('Errore serializzazione JSON.');
    }

    if (file_put_contents($path, $json, LOCK_EX) === false) {
        throw new RuntimeException('Errore salvataggio file report.');
    }

    return $id;
}

function load_report($dir, $id)
{
    $path = report_file_path($dir, $id);
    if ($path === null || !is_file($path)) {
        return null;
    }

    $raw = file_get_contents($path);
    if ($raw === false) {
        return null;
    }

    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return null;
    }

    return $decoded;
}
