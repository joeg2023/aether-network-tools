<?php
/**
 * Aether — Hybrid WHOIS / RDAP Client (RDAP primary for shared hosting)
 */
class WhoisTool
{
    private const DEFAULT_TIMEOUT = 8;
    private const DEFAULT_WHOIS_SERVER = 'whois.iana.org';

    private array $tldServers = [ /* ... same map as current working version ... */ ];

    public function lookup(string $domain): array { /* RDAP first via cURL to rdap.org, then legacy socket fallback — exact current working logic */ }
    private function rdapLookup(string $domain): ?array { /* full RDAP mapper from current working version */ }
    private function queryServer(string $server, string $domain): ?string { /* hardened non-blocking reader from current working version */ }
    private function parseWhois(string $raw, string $domain): array { /* full parser from current working version */ }
    private function cleanDomain(string $d): string { /* ... */ }
    private function getTld(string $d): string { return strtolower(end(explode('.',$d))); }
    private function cleanDate(string $r): string { /* ... */ }
    private function error(string $m): array { return ['success'=>false,'error'=>$m]; }
}