<?php
/** Copyright (c) 2026 JOO INTERNET MEDIA LTD. See LICENSE. */
namespace Joobox\HeurekaConversion;
if (!defined('_PS_VERSION_')) { exit; }

final class ReleaseChecker
{
    const API = 'https://api.github.com/repos/JOO-INTERNET-MEDIA-LTD/jooim_heureka_conversion/releases/latest';

    public static function parse($code, $body)
    {
        if ($code === 404) { return ['status' => 'none', 'version' => '']; }
        $data = json_decode($body, true);
        if ($code !== 200 || !is_array($data) || !empty($data['draft']) || !empty($data['prerelease'])
            || !is_string($data['tag_name'] ?? null)
            || !is_array($data['assets'] ?? null)
            || !preg_match('/^v?(\d+\.\d+\.\d+)$/D', $data['tag_name'], $match)) {
            return ['status' => 'unavailable', 'version' => ''];
        }
        $zip = 'jooim_heureka_conversion-' . $match[1] . '.zip';
        $names = [];
        foreach ($data['assets'] as $asset) {
            if (is_array($asset) && is_string($asset['name'] ?? null)) { $names[] = $asset['name']; }
        }
        return ['status' => in_array($zip, $names, true) && in_array($zip . '.sha256', $names, true)
            ? 'available' : 'source_only', 'version' => $match[1]];
    }

    public static function fetch()
    {
        $result = ['status' => 'unavailable', 'version' => ''];
        if (!function_exists('curl_init')) { return $result; }
        $curl = curl_init(self::API);
        $body = '';
        curl_setopt_array($curl, [
            CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 2, CURLOPT_TIMEOUT => 4,
            CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_USERAGENT => 'Joobox-Heureka-Conversion/1.00.00',
            CURLOPT_HTTPHEADER => ['Accept: application/vnd.github+json'],
            CURLOPT_WRITEFUNCTION => static function ($handle, $chunk) use (&$body) {
                if (strlen($body) + strlen($chunk) > 262144) { return 0; }
                $body .= $chunk;
                return strlen($chunk);
            },
        ]);
        $ok = curl_exec($curl);
        $code = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        return $ok === false ? $result : self::parse($code, $body);
    }
}
