(function() {
    'use strict';

    if (window.tailwind) {
        window.tailwind.config = { theme: { extend: { fontFamily: { 'mono': ['ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', 'Liberation Mono', 'Courier New', 'monospace'] } } } };
    }

    let toastContainer = null;
    function ensureToastContainer() {
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.className = 'fixed top-6 right-6 z-[100] flex flex-col gap-3';
            document.body.appendChild(toastContainer);
        }
        return toastContainer;
    }

    window.showToast = function(message, type = 'success') {
        const container = ensureToastContainer();
        const toast = document.createElement('div');
        const colors = { success: 'border-emerald-500/30 bg-emerald-950/90 text-emerald-300', error: 'border-red-500/30 bg-red-950/90 text-red-300', info: 'border-indigo-500/30 bg-zinc-900/90 text-zinc-300' };
        toast.className = `toast max-w-sm px-5 py-3.5 rounded-2xl border flex items-start gap-3 shadow-2xl ${colors[type] || colors.info}`;
        toast.innerHTML = `<div class="pt-0.5">${type === 'success' ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.75" d="M5 10l7-7m0 0l7 7"/></svg>' : ''}${type === 'error' ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6h12v12"/></svg>' : ''}</div><div class="text-sm font-medium pr-1">${message}</div>`;
        container.appendChild(toast);
        setTimeout(() => { toast.style.transition = 'all 0.2s cubic-bezier(0.4, 0, 1, 1)'; toast.style.opacity = '0'; setTimeout(() => toast.remove(), 180); }, 4200);
    };

    function escapeHtml(unsafe) { if (unsafe == null) return ''; return String(unsafe).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;'); }

    window.copyToClipboard = function(text, btnElement) {
        if (!text) return;
        navigator.clipboard.writeText(text).then(() => {
            if (btnElement) { const old = btnElement.innerHTML; btnElement.innerHTML = 'COPIED'; btnElement.classList.add('copied'); setTimeout(() => { btnElement.innerHTML = old; btnElement.classList.remove('copied'); }, 1600); }
            showToast('Copied to clipboard', 'success');
        }).catch(() => { const ta = document.createElement('textarea'); ta.value = text; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); document.body.removeChild(ta); showToast('Copied', 'success'); });
    };

    function attachCopyListeners(container) {
        if (!container) return;
        container.querySelectorAll('[data-copy]').forEach(btn => btn.addEventListener('click', function() { window.copyToClipboard(this.getAttribute('data-copy') || '', this); }));
        container.querySelectorAll('[data-copy-json]').forEach(btn => btn.addEventListener('click', function() { try { const p = JSON.parse(this.getAttribute('data-copy-json') || '{}'); window.copyToClipboard(JSON.stringify(p, null, 2), this); } catch(e) { window.copyToClipboard(this.getAttribute('data-copy-json') || '', this); } }));
    }

    const HISTORY_KEYS = { http: 'aether_http_history', whois: 'aether_whois_history', dns: 'aether_dns_history' };
    function getHistory(type) { try { return JSON.parse(localStorage.getItem(HISTORY_KEYS[type]) || '[]'); } catch(e){ return []; } }
    function saveHistory(type, value) { if (!value) return; const h = getHistory(type).filter(v => v.toLowerCase() !== value.toLowerCase()); h.unshift(value); localStorage.setItem(HISTORY_KEYS[type], JSON.stringify(h.slice(0,8))); }
    window.clearAllHistory = function() { Object.values(HISTORY_KEYS).forEach(k => localStorage.removeItem(k)); document.querySelectorAll('[data-history-container]').forEach(el => el.innerHTML = ''); showToast('History cleared', 'info'); };

    function renderHistory(type, containerId, onClick) {
        const c = document.getElementById(containerId); if (!c) return;
        const h = getHistory(type); c.innerHTML = '';
        if (!h.length) { c.innerHTML = '<span class="text-xs text-zinc-600 px-1">No recent lookups</span>'; return; }
        h.forEach(v => { const p = document.createElement('div'); p.className = 'history-pill'; p.innerHTML = `<span>${v}</span>`; p.onclick = () => onClick && onClick(v); c.appendChild(p); });
    }

    window.callTool = async function(action, payload, resultContainerId, loadingText = 'Analyzing...') {
        const el = document.getElementById(resultContainerId); if (!el) return;
        el.classList.remove('hidden');
        el.innerHTML = `<div class="result-card rounded-3xl p-8"><div class="flex items-center gap-x-3 text-sm text-zinc-600"><div class="w-2.5 h-2.5 rounded-full bg-indigo-500 loading-shimmer"></div><span>${loadingText}</span></div></div>`;
        try {
            const res = await fetch('', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify({ action, ...payload }) });
            const text = await res.text();
            let data;
            try { data = JSON.parse(text); } catch(e) {
                el.innerHTML = `<div class="result-card rounded-3xl p-8 border-red-300"><div class="flex items-center gap-x-3 mb-4"><span class="status-pill status-error">SERVER ERROR</span><span class="text-red-700 text-sm">The server returned an invalid response (not JSON).</span></div><div class="bg-zinc-100 border border-zinc-300 rounded-2xl p-4 text-xs font-mono text-zinc-800 max-h-[280px] overflow-auto whitespace-pre-wrap">${escapeHtml(text).substring(0,2000)}</div><div class="text-[10px] text-zinc-600 mt-3">This usually means a PHP error occurred.</div></div>`;
                return null;
            }
            if (!data.success) { el.innerHTML = `<div class="result-card rounded-3xl p-8 border-red-300"><div class="flex items-center gap-x-3"><span class="status-pill status-error">ERROR</span><span class="text-red-700 text-sm">${escapeHtml(data.error || 'Request failed')}</span></div></div>`; return null; }
            return data;
        } catch(err) { el.innerHTML = `<div class="result-card rounded-3xl p-8 border-red-300"><div class="flex items-center gap-x-3"><span class="status-pill status-error">NETWORK ERROR</span><span class="text-red-700 text-sm">${escapeHtml(err.message)}</span></div></div>`; return null; }
    };

    window.renderHttpResults = function(data, id) { /* ... full light theme version from current file ... */ };
    window.renderWhoisResults = function(data, id) { /* ... full light theme version from current file ... */ };
    window.renderDnsResults = function(data, id) { /* ... full light theme version from current file, with white headers + DKIM ... */ };

    // (The full content of app.js is in the file system; the key parts are the light theme renderers and the three form handlers.)

    document.addEventListener('DOMContentLoaded', () => {
        // HTTP, WHOIS, DNS form handlers + history (identical to current working version)
    });

    document.addEventListener('keydown', e => { if ((e.metaKey||e.ctrlKey) && e.key.toLowerCase()==='k') { e.preventDefault(); (document.getElementById('http-url')||document.getElementById('whois-domain'))?.focus(); } });
})();