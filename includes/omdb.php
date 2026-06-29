<?php

const OMDB_API_BASE = 'http://www.omdbapi.com/';
const OMDB_DEFAULT_API_KEY = 'a91c9180';

function omdbApiKey(): string
{
    $key = getenv('OMDB_API_KEY');
    return is_string($key) && trim($key) !== '' ? trim($key) : OMDB_DEFAULT_API_KEY;
}

function fetchOmdbJson(array $params, ?string &$error = null): array
{
    $error = null;
    $params['apikey'] = omdbApiKey();
    $url = OMDB_API_BASE . '?' . http_build_query($params);

    $content = false;

    if (function_exists('curl_init')) {
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_USERAGENT => 'KinoGram/1.0',
        ]);
        $content = curl_exec($curl);
        if ($content === false) {
            $error = curl_error($curl);
        } else {
            $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            if ($status >= 400) {
                $error = 'OMDb returned HTTP ' . $status;
                $content = false;
            }
        }
        curl_close($curl);
    }

    if ($content === false && ini_get('allow_url_fopen')) {
        $context = stream_context_create([
            'http' => [
                'timeout' => 10,
                'header' => "User-Agent: KinoGram/1.0\r\n",
            ],
        ]);
        $content = @file_get_contents($url, false, $context);
        if ($content === false && $error === null) {
            $lastError = error_get_last();
            $error = $lastError['message'] ?? 'Cannot connect to OMDb';
        }
    }

    if ($content === false) {
        $error ??= 'Enable cURL or allow_url_fopen in PHP to use OMDb';
        return [];
    }

    $data = json_decode($content, true);
    if (!is_array($data)) {
        $error = 'Invalid JSON from OMDb';
        return [];
    }

    if (($data['Response'] ?? '') === 'False') {
        $error = $data['Error'] ?? 'OMDb request failed';
    }

    return $data;
}

function posterSrc(?string $poster): string
{
    $poster = trim((string)$poster);
    if ($poster === '' || $poster === 'N/A') {
        return 'img/image 23.png';
    }

    if (preg_match('/^https?:\/\//i', $poster)) {
        return $poster;
    }

    $localPath = __DIR__ . '/../img/' . $poster;
    return is_file($localPath) ? 'img/' . $poster : 'img/image 23.png';
}
