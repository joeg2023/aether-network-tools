<?php
/**
 * Aether — Professional Network Intelligence Tools
 * Clean, sophisticated, zero-dependency PHP single-file experience.
 *
 * All three tools are fully implemented with beautiful AJAX UX.
 */

// ==================== BACKEND ROUTER (JSON API) — hardened ====================
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

$raw = file_get_contents('php://input');
$input = json_decode($raw, true) ?: $_POST;
$action = $input['action'] ?? '';

// Treat any POST that carries an "action" as a tool call (more reliable than header alone)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($isAjax || $action)) {
    // Kill all error output for AJAX calls — this prevents HTML leaking into JSON responses
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);

    // Send header immediately so even early fatals are still JSON content-type
    header('Content-Type: application/json; charset=utf-8');

    // Capture any accidental output or fatals and still return valid JSON
    ob_start();

    try {
        if (empty($action)) {
            throw new Exception('No action specified');
        }

        require_once __DIR__ . '/includes/tools/HttpChecker.php';
        require_once __DIR__ . '/includes/tools/WhoisTool.php';
        require_once __DIR__ . '/includes/tools/DnsInspector.php';

        switch ($action) {
            case 'http_check':
                $url = trim($input['url'] ?? '');
                $checker = new HttpChecker();
                echo json_encode($checker->check($url));
                break;

            case 'whois':
                $domain = trim($input['domain'] ?? '');
                $whois = new WhoisTool();
                echo json_encode($whois->lookup($domain));
                break;

            case 'dns_inspect':
                $domain = trim($input['domain'] ?? '');
                $dns = new DnsInspector();
                echo json_encode($dns->inspect($domain));
                break;

            default:
                echo json_encode(['success' => false, 'error' => 'Unknown tool']);
        }
    } catch (Throwable $e) {
        // Always return clean JSON even on fatal errors
        $errorMsg = 'Server error: ' . $e->getMessage();
        echo json_encode(['success' => false, 'error' => $errorMsg]);
    }

    // Flush the buffer we captured, then hard exit so nothing else can append output
    if (ob_get_level() > 0) {
        ob_end_flush();
    }
    exit;
}

// ==================== PAGE RENDER ====================
require_once __DIR__ . '/includes/layout/header.php';
?>

<!-- Main content -->
<div class="max-w-7xl mx-auto px-8 pt-10 pb-24">

    <!-- Tiny keyboard shortcut hint (hero area) -->
    <div class="text-center mb-6">
        <span class="inline-flex items-center gap-x-1.5 text-[10px] tracking-[1.5px] text-zinc-600">
            Pro tip: Press <span class="font-mono text-zinc-500">⌘K</span> / <span class="font-mono text-zinc-500">Ctrl+K</span> to focus
        </span>
    </div>

    <!-- Tool Quick Access Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-16">
        <a href="#http" class="group block bg-white hover:bg-zinc-50 border border-zinc-200 hover:border-zinc-300 transition-all rounded-3xl p-7">
            <div class="flex items-center gap-x-4">
                <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 01-2 2v14a2 2 0 01-2 2" /></svg>
                </div>
                <div>
                    <div class="font-semibold text-xl tracking-tight group-hover:text-zinc-950">HTTP Checker</div>
                    <div class="text-sm text-zinc-600">Status, timing, headers & SSL</div>
                </div>
            </div>
        </a>

        <a href="#whois" class="group block bg-white hover:bg-zinc-50 border border-zinc-200 hover:border-zinc-300 transition-all rounded-3xl p-7">
            <div class="flex items-center gap-x-4">
                <div class="w-10 h-10 rounded-2xl bg-amber-500/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 01-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a2 2 0 012-2h2a2 2 0 012 2v5m-4 0h4" /></svg>
                </div>
                <div>
                    <div class="font-semibold text-xl tracking-tight group-hover:text-zinc-950">WHOIS Lookup</div>
                    <div class="text-sm text-zinc-600">Registration & ownership data</div>
                </div>
            </div>
        </a>

        <a href="#dns" class="group block bg-white hover:bg-zinc-50 border border-zinc-200 hover:border-zinc-300 transition-all rounded-3xl p-7">
            <div class="flex items-center gap-x-4">
                <div class="w-10 h-10 rounded-2xl bg-sky-500/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" /></svg>
                </div>
                <div>
                    <div class="font-semibold text-xl tracking-tight group-hover:text-zinc-950">DNS Inspector</div>
                    <div class="text-sm text-zinc-600">intodns-style deep analysis</div>
                </div>
            </div>
        </a>
    </div>

    <!-- ==================== HTTP CHECKER ==================== -->
    <div id="http" class="scroll-mt-20">
        <div class="flex items-end justify-between mb-4 px-1">
            <div>
                <div class="tool-header">TOOL 01 — UPTIME & RESPONSE</div>
                <div class="text-4xl font-semibold tracking-tighter">HTTP Status Checker</div>
            </div>
            <div class="hidden md:block text-xs text-emerald-600 font-mono">DEEP TIMING + SSL</div>
        </div>

        <div class="bg-white border border-zinc-200 rounded-3xl p-8">
            <form id="http-form" class="flex flex-col md:flex-row gap-3">
                <input id="http-url" type="text" required
                       class="premium-input flex-1 px-6 h-14 rounded-2xl text-zinc-950 placeholder:text-zinc-500"
                       placeholder="https://example.com or example.com" autocomplete="off"
                       spellcheck="false" autocapitalize="off" autocorrect="off">
                <button type="submit"
                        class="h-14 px-10 rounded-2xl bg-zinc-900 text-white font-semibold tracking-wide active:scale-[0.985] transition-all">
                    CHECK STATUS
                </button>
            </form>

            <!-- History -->
            <div class="mt-4 px-1">
                <div class="text-[10px] text-zinc-500 mb-2 tracking-widest">RECENT</div>
                <div id="http-history" data-history-container class="flex flex-wrap gap-2 text-xs"></div>
            </div>

            <!-- Results -->
            <div id="http-results" class="mt-6 hidden"></div>
        </div>
    </div>

    <div class="section-divider my-20"></div>

    <!-- ==================== WHOIS ==================== -->
    <div id="whois" class="scroll-mt-20">
        <div class="flex items-end justify-between mb-4 px-1">
            <div>
                <div class="tool-header">TOOL 02 — OWNERSHIP & REGISTRATION</div>
                <div class="text-4xl font-semibold tracking-tighter">WHOIS Lookup</div>
            </div>
            <div class="hidden md:block text-xs text-amber-600 font-mono">RDAP + LEGACY FALLBACK</div>
        </div>

        <div class="bg-white border border-zinc-200 rounded-3xl p-8">
            <form id="whois-form" class="flex flex-col md:flex-row gap-3">
                <input id="whois-domain" type="text" required
                       class="premium-input flex-1 px-6 h-14 rounded-2xl text-zinc-950 placeholder:text-zinc-500"
                       placeholder="example.com" autocomplete="off"
                       spellcheck="false" autocapitalize="off" autocorrect="off">
                <button type="submit"
                        class="h-14 px-10 rounded-2xl bg-zinc-900 text-white font-semibold tracking-wide active:scale-[0.985] transition-all">
                    LOOKUP WHOIS
                </button>
            </form>

            <div class="mt-4 px-1">
                <div class="text-[10px] text-zinc-500 mb-2 tracking-widest">RECENT</div>
                <div id="whois-history" data-history-container class="flex flex-wrap gap-2 text-xs"></div>
            </div>

            <div id="whois-results" class="mt-6 hidden"></div>
        </div>
    </div>

    <div class="section-divider my-20"></div>

    <!-- ==================== DNS INSPECTOR ==================== -->
    <div id="dns" class="scroll-mt-20">
        <div class="flex items-end justify-between mb-4 px-1">
            <div>
                <div class="tool-header">TOOL 03 — COMPREHENSIVE ANALYSIS</div>
                <div class="text-4xl font-semibold tracking-tighter">DNS Inspector</div>
            </div>
            <div class="hidden md:block text-xs text-sky-600 font-mono">INTODNS-STYLE REPORT</div>
        </div>

        <div class="bg-white border border-zinc-200 rounded-3xl p-8">
            <form id="dns-form" class="flex flex-col md:flex-row gap-3">
                <input id="dns-domain" type="text" required
                       class="premium-input flex-1 px-6 h-14 rounded-2xl text-zinc-950 placeholder:text-zinc-500"
                       placeholder="example.com" autocomplete="off"
                       spellcheck="false" autocapitalize="off" autocorrect="off">
                <button type="submit"
                        class="h-14 px-10 rounded-2xl bg-zinc-900 text-white font-semibold tracking-wide active:scale-[0.985] transition-all">
                    RUN DNS ANALYSIS
                </button>
            </form>

            <div class="mt-4 px-1">
                <div class="text-[10px] text-zinc-500 mb-2 tracking-widest">RECENT</div>
                <div id="dns-history" data-history-container class="flex flex-wrap gap-2 text-xs"></div>
            </div>

            <div id="dns-results" class="mt-6 hidden"></div>
        </div>
    </div>

    <!-- Bottom note -->
    <div class="mt-16 text-center">
        <div class="inline-flex items-center gap-x-2 text-xs text-zinc-600">
            <div class="w-px h-3 bg-zinc-300"></div>
            <span>All lookups performed live from this server. History stored only in your browser.</span>
            <div class="w-px h-3 bg-zinc-300"></div>
        </div>
    </div>

</div>

<!-- Lightweight scroll-spy for tool section active states (subtle visual feedback) -->
<script>
(function() {
    'use strict';
    const ids = ['http', 'whois', 'dns'];
    const sections = ids.map(function(id) { return document.getElementById(id); }).filter(Boolean);
    if (!sections.length || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                sections.forEach(function(s) {
                    s.classList.remove('!border-zinc-300', 'shadow-xl');
                    s.style.transition = 'border-color 0.2s ease, box-shadow 0.2s ease';
                });
                entry.target.classList.add('!border-zinc-300', 'shadow-xl');
            }
        });
    }, {
        rootMargin: '-18% 0px -48% 0px',
        threshold: 0.18
    });

    sections.forEach(function(s) { observer.observe(s); });
})();
</script>

<?php
require_once __DIR__ . '/includes/layout/footer.php';
?>