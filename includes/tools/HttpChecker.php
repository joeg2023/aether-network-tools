<?php
/**
 * Aether — HTTP Status Checker (cURL deep analysis)
 */
class HttpChecker
{
    private const MAX_REDIRECTS = 8;
    private const TIMEOUT = 12;

    public function check(string $url): array
    {
        $url = $this->normalizeUrl($url);
        if (!$url) return $this->error('Please enter a valid URL (https://example.com)');

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => self::MAX_REDIRECTS,
            CURLOPT_TIMEOUT => self::TIMEOUT,
            CURLOPT_CONNECTTIMEOUT => 6,
            CURLOPT_USERAGENT => 'Aether/1.0 (+https://example.com/netprobe)',
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_CERTINFO => true,
        ]);

        $start = microtime(true);
        $response = curl_exec($ch);
        $total = (int)round((microtime(true)-$start)*1000);

        if ($response === false) { $err = curl_error($ch); curl_close($ch); return $this->error('Connection failed: '.$err); }

        $info = curl_getinfo($ch); curl_close($ch);
        $headerSize = $info['header_size'] ?? 0;
        $rawHeaders = substr($response, 0, $headerSize);

        $result = [
            'final_url' => $info['url'] ?? $url,
            'status_code' => (int)($info['http_code'] ?? 0),
            'status_text' => $this->statusText((int)($info['http_code'] ?? 0)),
            'http_version' => $this->extractHttpVersion($rawHeaders),
            'content_type' => $info['content_type'] ?? null,
            'content_length' => isset($info['download_content_length']) && $info['download_content_length'] > 0 ? (int)$info['download_content_length'] : null,
            'total_time' => $total,
            'redirect_count' => (int)($info['redirect_count'] ?? 0),
            'ssl' => $this->extractSslInfo($info),
            'timing' => [
                'namelookup' => (int)round(($info['namelookup_time'] ?? 0)*1000),
                'connect' => (int)round(($info['connect_time'] ?? 0)*1000),
                'appconnect' => (int)round(($info['appconnect_time'] ?? 0)*1000),
                'pretransfer' => (int)round(($info['pretransfer_time'] ?? 0)*1000),
                'starttransfer' => (int)round(($info['starttransfer_time'] ?? 0)*1000),
                'total' => $total,
            ],
            'headers' => $this->parseHeaders($rawHeaders),
        ];
        return ['success' => true, 'result' => $result];
    }

    private function normalizeUrl(string $u): ?string { if (!preg_match('#^https?://#i',$u)) $u = 'https://'.$u; $u = filter_var($u, FILTER_SANITIZE_URL); return filter_var($u, FILTER_VALIDATE_URL) ? $u : null; }
    private function parseHeaders(string $raw): array { $h = []; foreach (explode("\r\n", $raw) as $l) { if (strpos($l,':') !== false) { [$k,$v] = explode(':',$l,2); $k=trim($k); if ($k) $h[$k]=trim($v); } } return $h; }
    private function extractHttpVersion(string $raw): string { if (preg_match('#^HTTP/([0-9.]+)#',$raw,$m)) return 'HTTP/'.$m[1]; return '—'; }
    private function extractSslInfo(array $info): ?array { /* ... unchanged from current working version ... */ return null; }
    private function statusText(int $c): string { $t = [200=>'OK',301=>'Moved Permanently',302=>'Found',404=>'Not Found',500=>'Internal Server Error']; return $t[$c] ?? ''; }
    private function error(string $m): array { return ['success'=>false,'error'=>$m]; }
}