<?= view('layout/header') ?>

<!-- Editorial Asymmetric Split -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-8">
    <div class="lg:col-span-8">
        <div class="flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-oolong font-semibold mb-2">
            <span>Produk 3 • Purwarupa Solusi Digital</span>
            <span class="text-stoneborder">/</span>
            <span class="text-muted">Tanpa Modifikasi API Runchise</span>
        </div>

        <h1 class="font-serif text-4xl sm:text-5xl text-ink leading-[1.08] tracking-tight mb-3">
            Pendamping pemesanan &amp; wawasan kanal untuk gerai Teazzi.
        </h1>
        <p class="text-sm sm:text-base text-muted leading-relaxed max-w-2xl mb-6">
            Dirancang sebagai lapisan web ringan (<em>zero-install</em>) yang menjembatani kesenjangan <strong class="text-ink font-semibold">G1–G5</strong>: transparansi profil rasa &amp; harga, pelacak status antrean, gerbang QC 4 poin barista, survei 1-ketuk anonim, dan rekap margin lintas kanal.
        </p>

        <!-- Primary Actions (Restrained, High-Contrast) -->
        <div class="flex flex-wrap items-center gap-3 mb-8">
            <a href="<?= site_url('menu') ?>" class="px-5 py-2.5 rounded-md bg-tea text-white text-sm font-semibold hover:opacity-95 transition">
                Buka QR Menu Pelanggan →
            </a>
            <a href="<?= site_url('barista') ?>" class="px-4 py-2.5 rounded-md bg-white border border-stoneborder text-ink text-sm font-semibold hover:border-ink transition">
                Panel Barista &amp; QC
            </a>
            <a href="<?= site_url('dashboard') ?>" class="px-4 py-2.5 rounded-md bg-white border border-stoneborder text-ink text-sm font-semibold hover:border-ink transition">
                Dashboard Pengelola
            </a>
        </div>

        <!-- Operational Ledger: 4-Step Flow (Ruled list instead of boxed cards) -->
        <div class="surface overflow-hidden">
            <div class="px-5 py-3 bg-[#FAF8F4] border-b border-stoneborder flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-ink">Alur Demo End-to-End</span>
                <span class="text-xs font-mono text-muted tabular-nums">
                    <?= (int) $menuCount ?> menu • <?= (int) $activeCount ?> antre • <?= (int) $feedbackCount ?> feedback
                </span>
            </div>
            <div class="divide-y divide-stoneborder">
                <a href="<?= site_url('menu') ?>" class="flex items-start gap-4 px-5 py-3.5 hover:bg-[#FAF8F4] transition group">
                    <span class="font-mono text-xs font-bold text-oolong pt-0.5">01</span>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-ink group-hover:text-tea">QR Menu &amp; Pra-Pilih Kustomisasi <span class="text-xs font-normal text-muted">(Layar 1 • Gap G1)</span></div>
                        <div class="text-xs text-muted mt-0.5">Pelanggan cek kepekatan teh, kafein, dan harga lintas ukuran, lalu buat slip kode <span class="font-mono">#TZ-XXX</span>.</div>
                    </div>
                    <span class="text-xs text-muted group-hover:text-tea pt-0.5">→</span>
                </a>
                <a href="<?= site_url('barista') ?>" class="flex items-start gap-4 px-5 py-3.5 hover:bg-[#FAF8F4] transition group">
                    <span class="font-mono text-xs font-bold text-oolong pt-0.5">02</span>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-ink group-hover:text-tea">Panel Barista &amp; Checklist QC 4 Poin <span class="text-xs font-normal text-muted">(Operasional • Gap G5)</span></div>
                        <div class="text-xs text-muted mt-0.5">Pesanan masuk ke antrean; barista wajib mencentang ukuran, gula/es, segel, dan label sebelum status Siap.</div>
                    </div>
                    <span class="text-xs text-muted group-hover:text-tea pt-0.5">→</span>
                </a>
                <a href="<?= site_url('status') ?>" class="flex items-start gap-4 px-5 py-3.5 hover:bg-[#FAF8F4] transition group">
                    <span class="font-mono text-xs font-bold text-oolong pt-0.5">03</span>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-ink group-hover:text-tea">Pelacak Status Live &amp; Survei 1-Ketuk <span class="text-xs font-normal text-muted">(Layar 2 • Gap G3 &amp; G4)</span></div>
                        <div class="text-xs text-muted mt-0.5">Status diperbarui otomatis tiap 3 detik; pelanggan mengirim rating anonim tanpa menyimpan data pribadi.</div>
                    </div>
                    <span class="text-xs text-muted group-hover:text-tea pt-0.5">→</span>
                </a>
                <a href="<?= site_url('dashboard') ?>" class="flex items-start gap-4 px-5 py-3.5 hover:bg-[#FAF8F4] transition group">
                    <span class="font-mono text-xs font-bold text-oolong pt-0.5">04</span>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-ink group-hover:text-tea">Dashboard Margin Kanal &amp; Audit Katalog <span class="text-xs font-normal text-muted">(Layar 3 • Gap G2)</span></div>
                        <div class="text-xs text-muted mt-0.5">Memantau pendapatan kotor vs estimasi bersih pasca-komisi, isu berulang, serta sinkronisasi platform delivery.</div>
                    </div>
                    <span class="text-xs text-muted group-hover:text-tea pt-0.5">→</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Right Column: Tactile Acrylic Counter Standee Preview -->
    <div class="lg:col-span-4">
        <div class="surface p-6 text-center bg-white">
            <div class="text-[11px] font-mono uppercase tracking-widest text-muted mb-1">Table Standee • Meja Kasir</div>
            <div class="font-serif text-2xl text-ink mb-4">Pindai untuk Panduan Rasa</div>

            <a href="<?= site_url('menu') ?>" class="inline-block p-4 rounded-lg border border-stoneborder bg-[#FAF8F4] hover:border-tea transition mb-4" title="Klik untuk membuka Layar 1">
                <svg width="144" height="144" viewBox="0 0 29 29" xmlns="http://www.w3.org/2000/svg" shape-rendering="crispEdges">
                    <rect width="29" height="29" fill="#FAF8F4"/>
                    <path fill="#1C1917" d="M1,1 h7 v7 h-7 z M2,2 v5 h5 v-5 z M3,3 h3 v3 h-3 z
                        M21,1 h7 v7 h-7 z M22,2 v5 h5 v-5 z M23,3 h3 v3 h-3 z
                        M1,21 h7 v7 h-7 z M2,22 v5 h5 v-5 z M3,23 h3 v3 h-3 z
                        M10,2 h2 v2 h-2 z M14,1 h3 v2 h-3 z M18,3 h2 v3 h-2 z
                        M10,6 h3 v2 h-3 z M15,5 h2 v4 h-2 z M11,10 h4 v2 h-4 z
                        M17,9 h3 v3 h-3 z M22,10 h3 v2 h-3 z M26,11 h2 v4 h-2 z
                        M2,10 h2 v3 h-2 z M6,11 h3 v2 h-3 z M4,15 h4 v2 h-4 z
                        M10,14 h3 v3 h-3 z M15,13 h3 v2 h-3 z M20,14 h4 v3 h-4 z
                        M11,19 h2 v3 h-2 z M15,17 h2 v4 h-2 z M19,19 h3 v2 h-3 z
                        M24,18 h4 v2 h-4 z M10,24 h3 v4 h-3 z M15,23 h4 v2 h-4 z
                        M21,22 h3 v3 h-3 z M25,24 h3 v3 h-3 z M18,26 h2 v2 h-2 z"/>
                </svg>
            </a>

            <div class="text-xs font-mono text-tea bg-tealight px-3 py-1.5 rounded-md inline-block mb-3">
                <?= esc(site_url('menu')) ?>
            </div>
            <p class="text-xs text-muted leading-relaxed border-t border-stoneborder pt-3">
                Jalur non-digital tetap dilayani penuh oleh kasir secara lisan tanpa mewajibkan QR.
            </p>
        </div>
    </div>
</section>

<!-- Compact Live Queue Board -->
<section class="surface overflow-hidden">
    <div class="px-5 py-3 bg-[#FAF8F4] border-b border-stoneborder flex items-center justify-between">
        <span class="text-xs font-bold uppercase tracking-wider text-ink">Papan Antrean Terkini</span>
        <a href="<?= site_url('barista') ?>" class="text-xs font-semibold text-tea hover:underline">Buka Panel Barista →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="border-b border-stoneborder text-muted text-left bg-white">
                    <th class="px-5 py-2.5 font-semibold">Kode</th>
                    <th class="px-5 py-2.5 font-semibold">Varian Minuman</th>
                    <th class="px-5 py-2.5 font-semibold">Kustomisasi</th>
                    <th class="px-5 py-2.5 font-semibold">Kanal</th>
                    <th class="px-5 py-2.5 font-semibold text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stoneborder">
                <?php foreach ($activeOrders as $ord): ?>
                    <?php
                        $stStyle = match ($ord['status']) {
                            'diterima' => 'bg-stone-100 text-stone-700',
                            'diracik'  => 'bg-oolongbg text-oolong',
                            'siap'     => 'bg-tealight text-tea',
                            default    => 'bg-stone-100 text-stone-700',
                        };
                    ?>
                    <tr class="hover:bg-[#FAF8F4]">
                        <td class="px-5 py-3 font-mono font-bold text-ink">
                            <a href="<?= site_url('status/' . $ord['order_code']) ?>" class="hover:text-tea underline-offset-2 hover:underline">#<?= esc($ord['order_code']) ?></a>
                        </td>
                        <td class="px-5 py-3 font-semibold text-ink"><?= esc($ord['menu_name']) ?></td>
                        <td class="px-5 py-3 text-muted"><?= esc($ord['size']) ?> • Gula <?= esc($ord['sugar_level']) ?> • <?= esc($ord['ice_level']) ?></td>
                        <td class="px-5 py-3 font-mono uppercase text-muted"><?= esc($ord['channel']) ?></td>
                        <td class="px-5 py-3 text-right">
                            <span class="px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold uppercase <?= $stStyle ?>"><?= esc($ord['status']) ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?= view('layout/footer') ?>
