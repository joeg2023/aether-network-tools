<?php
require_once __DIR__ . '/includes/tools/DnsInspector.php';
require_once __DIR__ . '/includes/tools/WhoisTool.php';

echo "=== DNS + WHOIS CLI Test ===\n";
$dns = new DnsInspector(); $r = $dns->inspect('example.com');
echo $r['success'] ? "DNS OK\n" : "DNS FAIL: ".$r['error']."\n";

$w = new WhoisTool(); $r = $w->lookup('example.com');
echo $r['success'] ? "WHOIS OK\n" : "WHOIS FAIL: ".$r['error']."\n";
