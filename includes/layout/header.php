<?php $brand = 'Aether'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $brand ?> · Professional Network Intelligence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/app.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%236366f1%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22><circle cx=%2212%22 cy=%2212%22 r=%223%22/><path d=%22M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z%22/></svg>">
</head>
<body class="bg-white text-zinc-900 antialiased">
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-lg border-b border-zinc-200">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center gap-x-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-cyan-400 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 4.01V8M8.21 8.21L12 12m0 0l3.79-3.79M12 12l3.79 3.79M12 12l-3.79 3.79"/></svg></div>
                    <div><div class="font-semibold text-2xl tracking-tighter">Aether</div><div class="text-[10px] text-zinc-500 -mt-1 font-mono">NETWORK INTELLIGENCE</div></div>
                </div>
                <div class="hidden md:flex items-center gap-x-2 text-sm">
                    <a href="#http" onclick="document.getElementById('http').scrollIntoView({behavior:'smooth', block:'start'})" class="px-4 py-2 rounded-full hover:bg-zinc-100 transition-colors text-zinc-600 hover:text-zinc-900 flex items-center gap-x-2"><span>HTTP</span></a>
                    <a href="#whois" onclick="document.getElementById('whois').scrollIntoView({behavior:'smooth', block:'start'})" class="px-4 py-2 rounded-full hover:bg-zinc-100 transition-colors text-zinc-600 hover:text-zinc-900 flex items-center gap-x-2"><span>WHOIS</span></a>
                    <a href="#dns" onclick="document.getElementById('dns').scrollIntoView({behavior:'smooth', block:'start'})" class="px-4 py-2 rounded-full hover:bg-zinc-100 transition-colors text-zinc-600 hover:text-zinc-900 flex items-center gap-x-2"><span>DNS</span></a>
                </div>
                <div class="flex items-center gap-x-3">
                    <a href="https://github.com/joeg2023/aether-network-tools" target="_blank" class="hidden md:flex items-center gap-x-2 text-xs px-3 py-1.5 rounded-full border border-zinc-200 hover:bg-zinc-100 transition-all text-zinc-600 hover:text-zinc-900"><svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.776.417-1.305.76-1.605-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg><span>Source</span></a>
                    <button onclick="clearAllHistory()" class="text-xs px-3 py-1.5 rounded-full border border-zinc-200 hover:bg-zinc-100 transition-all text-zinc-600 hover:text-zinc-900">Clear History</button>
                </div>
            </div>
        </div>
    </nav>

    <div class="pt-20 pb-16 border-b border-zinc-200 bg-white">
        <div class="max-w-5xl mx-auto px-8 pt-12 pb-8"><div class="max-w-3xl">
            <div class="inline-flex items-center gap-x-2 px-3 py-1 rounded-full bg-zinc-100 text-xs tracking-[1.5px] font-mono text-zinc-600 mb-6">PROFESSIONAL · INSTANT · PRECISE</div>
            <h1 class="text-7xl font-semibold tracking-tighter leading-none mb-4 text-zinc-950">Network intelligence,<br>refined.</h1>
            <p class="text-2xl text-zinc-600 max-w-lg tracking-tight">Three sophisticated tools. Zero clutter.<br>Built for professionals who value clarity.</p>
        </div></div>
    </div>