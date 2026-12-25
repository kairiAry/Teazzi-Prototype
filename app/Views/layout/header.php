<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Teazzi Companion — Q Mall Banjarbaru') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                        serif: ['"Instrument Serif"', 'Georgia', 'serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    },
                    colors: {
                        cream: '#F6F3EC',
                        stoneborder: '#E3DDD1',
                        ink: '#1C1917',
                        muted: '#6B655D',
                        tea: '#1E4638',
                        tealight: '#E9F0EC',
                        oolong: '#B56727',
                        oolongbg: '#FBF2E6',
                    }
                }
            }
        }
    </script>
    <style>
        html, body {
            background-color: #F6F3EC;
            color: #1C1917;
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .surface {
            background-color: #FFFFFF;
            border: 1px solid #E3DDD1;
            border-radius: 10px;
        }
        .surface-muted {
            background-color: #FAF8F4;
            border: 1px solid #E3DDD1;
            border-radius: 10px;
        }
        .nav-link {
            position: relative;
            padding: 14px 4px;
            font-size: 13px;
            font-weight: 500;
            color: #6B655D;
            white-space: nowrap;
            transition: color 0.15s ease;
        }
        .nav-link:hover {
            color: #1C1917;
        }
        .nav-link.active {
            color: #1E4638;
            font-weight: 700;
        }
        .nav-link.active::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 2px;
            background-color: #1E4638;
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <header class="bg-white/95 backdrop-blur border-b border-stoneborder sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="<?= site_url('/') ?>" class="flex items-center gap-2.5 py-2.5">
                    <span class="w-8 h-8 rounded-md bg-tea text-cream flex items-center justify-center font-mono font-bold text-xs tracking-wider">TZ</span>
                    <div class="leading-none">
                        <div class="font-bold text-sm tracking-tight text-ink">TEAZZI <span class="font-normal text-muted">Companion</span></div>
                        <div class="text-[11px] text-muted mt-0.5">Q Mall Banjarbaru • Lt. 2</div>
                    </div>
                </a>

                <nav class="flex items-center gap-5 overflow-x-auto overflow-y-hidden">
                    <a href="<?= site_url('/') ?>" class="nav-link <?= ($activeNav ?? '') === 'home' ? 'active' : '' ?>">Ringkasan</a>
                    <a href="<?= site_url('menu') ?>" class="nav-link <?= ($activeNav ?? '') === 'menu' ? 'active' : '' ?>">QR Menu</a>
                    <a href="<?= site_url('status') ?>" class="nav-link <?= ($activeNav ?? '') === 'status' ? 'active' : '' ?>">Status &amp; Feedback</a>
                    <a href="<?= site_url('barista') ?>" class="nav-link <?= ($activeNav ?? '') === 'barista' ? 'active' : '' ?>">Barista KDS</a>
                    <a href="<?= site_url('dashboard') ?>" class="nav-link <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
                </nav>
            </div>

            <div class="hidden md:flex items-center gap-2 text-[11px] text-muted">
                <span class="w-1.5 h-1.5 rounded-full bg-oolong"></span>
                <span>Prototipe MVP • Data Simulasi</span>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-7">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-5 px-4 py-3 rounded-lg bg-tealight border border-tea/30 text-tea text-xs sm:text-sm font-medium flex items-center justify-between gap-2">
                <span><?= esc(session()->getFlashdata('success')) ?></span>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-5 px-4 py-3 rounded-lg bg-[#FDF0F0] border border-[#E6B8B8] text-[#8F2424] text-xs sm:text-sm font-medium">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>
