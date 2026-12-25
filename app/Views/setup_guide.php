<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persiapan Database — Teazzi Companion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F6F3EC] text-[#1C1917] min-h-screen flex items-center justify-center p-4 font-['Plus_Jakarta_Sans',sans-serif]">
    <div class="max-w-xl w-full bg-white rounded-[10px] border border-[#E3DDD1] p-6 sm:p-8">
        <div class="text-[11px] font-mono uppercase tracking-widest text-[#B56727] font-semibold mb-1">Database Setup</div>
        <h1 class="text-xl font-bold mb-2">Koneksi MySQL Belum Aktif</h1>
        <p class="text-sm text-[#6B655D] mb-4">Aplikasi CodeIgniter 4 sudah berjalan, namun database <code class="font-mono text-xs bg-[#F6F3EC] px-1.5 py-0.5 rounded">teazzi_companion</code> belum terhubung.</p>

        <div class="p-3 rounded-lg bg-[#FDF0F0] border border-[#E6B8B8] text-xs text-[#8F2424] font-mono break-words mb-5">
            <?= esc($error ?? 'Unknown database error') ?>
        </div>

        <ol class="list-decimal ml-5 space-y-2.5 text-sm text-[#1C1917] mb-6">
            <li>Buka <strong>XAMPP Control Panel</strong> lalu klik <strong>Start</strong> pada baris <strong>MySQL</strong>.</li>
            <li>Import <code class="font-mono text-xs bg-[#F6F3EC] px-1.5 py-0.5 rounded">prototype/database/teazzi_companion.sql</code> via phpMyAdmin, <em>atau</em> buat database kosong <code class="font-mono text-xs">teazzi_companion</code> lalu jalankan:<br>
                <code class="block font-mono text-xs bg-[#1C1917] text-[#E9F0EC] px-3 py-2 rounded-md mt-1.5">php spark migrate &amp;&amp; php spark db:seed TeazziSeeder</code>
            </li>
            <li>Muat ulang halaman ini.</li>
        </ol>

        <a href="" class="inline-flex items-center px-4 py-2 rounded-md bg-[#1E4638] text-white text-sm font-semibold hover:opacity-90">
            Muat Ulang
        </a>
    </div>
</body>
</html>
