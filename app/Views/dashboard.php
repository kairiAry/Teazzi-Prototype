<?= view('layout/header') ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<!-- Editorial Ledger Header -->
<div class="mb-6 flex flex-wrap items-end justify-between gap-4 border-b border-stoneborder pb-4">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="text-[11px] font-mono uppercase tracking-widest text-oolong font-semibold">Layar 3 • Pengelola Outlet</span>
            <span class="px-2 py-0.5 rounded bg-[#FDF0F0] text-[#8F2424] border border-[#E6B8B8] font-mono text-[10px] font-bold uppercase">Data Simulasi Prototipe</span>
        </div>
        <h1 class="font-serif text-3xl text-ink">Teazzi Insight &amp; Margin Ledger</h1>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <a href="<?= site_url('dashboard/export-csv') ?>" class="px-3.5 py-2 rounded-md bg-tea text-white text-xs font-semibold hover:opacity-95 transition">
            ↓ Unduh CSV Rekap
        </a>
        <form action="<?= site_url('dashboard/reset-demo') ?>" method="post" onsubmit="return confirm('Reset semua data order, feedback, dan rekap ke kondisi awal demo?')">
            <?= csrf_field() ?>
            <button type="submit" class="px-3.5 py-2 rounded-md bg-white border border-stoneborder text-ink text-xs font-semibold hover:border-ink transition">
                Reset Data Demo
            </button>
        </form>
    </div>
</div>

<!-- Unified 4-Column Metric Strip (No rainbow top borders) -->
<section class="surface grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 divide-x divide-stoneborder mb-6 overflow-hidden">
    <div class="p-5">
        <div class="text-[11px] font-mono uppercase tracking-wider text-muted">Total Order Rekap*</div>
        <div class="text-2xl font-mono font-bold text-ink tabular-nums mt-1"><?= number_format($totalOrdersRecap, 0, ',', '.') ?> <span class="text-xs font-sans font-normal text-muted">gelas</span></div>
        <div class="text-[11px] text-muted mt-1">+<?= (int) $liveOrdersCount ?> order pada antrean live</div>
    </div>
    <div class="p-5">
        <div class="text-[11px] font-mono uppercase tracking-wider text-muted">Rata-rata Tunggu*</div>
        <div class="text-2xl font-mono font-bold text-tea tabular-nums mt-1"><?= number_format($avgWait, 1, ',', '.') ?> <span class="text-xs font-sans font-normal text-muted">menit</span></div>
        <div class="text-[11px] text-muted mt-1">Target uji pilot: ≤ 5,0 menit</div>
    </div>
    <div class="p-5">
        <div class="text-[11px] font-mono uppercase tracking-wider text-muted">Skor Kepuasan Live*</div>
        <div class="text-2xl font-mono font-bold text-oolong tabular-nums mt-1"><?= number_format($avgRating, 1, ',', '.') ?> <span class="text-xs font-sans font-normal text-muted">/ 5,0</span></div>
        <div class="text-[11px] text-muted mt-1">n = <?= (int) $fbCount ?> respons anonim</div>
    </div>
    <div class="p-5">
        <div class="text-[11px] font-mono uppercase tracking-wider text-muted">Komisi Delivery*</div>
        <div class="text-2xl font-mono font-bold text-[#8F2424] tabular-nums mt-1">Rp <?= number_format($totalDeliveryCommission, 0, ',', '.') ?></div>
        <div class="text-[11px] text-muted mt-1">Total bersih: <span class="font-mono font-semibold text-ink">Rp <?= number_format($totalNet, 0, ',', '.') ?></span></div>
    </div>
</section>

<!-- Channel Margin Chart + Feedback Breakdown -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
    <div class="lg:col-span-7 surface p-5">
        <div class="mb-3">
            <h2 class="font-bold text-sm text-ink">Kontribusi Kanal: Pendapatan Kotor vs Estimasi Bersih (Rp)</h2>
            <p class="text-[11px] text-muted">*Angka awal bersumber dari skenario simulasi prototipe — bukan laporan keuangan aktual outlet Teazzi.</p>
        </div>
        <div class="h-60 mb-4">
            <canvas id="channelChart"></canvas>
        </div>

        <div class="overflow-x-auto border-t border-stoneborder pt-3">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-stoneborder text-muted text-left">
                        <th class="py-2 font-semibold">Kanal</th>
                        <th class="py-2 text-right font-semibold">Order</th>
                        <th class="py-2 text-right font-semibold">Kotor</th>
                        <th class="py-2 text-right font-semibold">Komisi &amp; Promo</th>
                        <th class="py-2 text-right font-semibold">Estimasi Bersih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stoneborder font-mono tabular-nums">
                    <?php foreach ($channelSummary as $ch): ?>
                        <tr>
                            <td class="py-2 font-sans font-semibold text-ink"><?= esc($ch['label']) ?></td>
                            <td class="py-2 text-right text-muted"><?= number_format($ch['orders'], 0, ',', '.') ?></td>
                            <td class="py-2 text-right">Rp <?= number_format($ch['gross'], 0, ',', '.') ?></td>
                            <td class="py-2 text-right text-[#8F2424]">-Rp <?= number_format($ch['commission'] + $ch['promo'], 0, ',', '.') ?></td>
                            <td class="py-2 text-right font-bold text-tea">Rp <?= number_format($ch['net'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Column: Live Feedback + Platform Sync Status -->
    <div class="lg:col-span-5 space-y-6">
        <div class="surface p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-bold text-sm text-ink">Top Isu Umpan Balik (Live DB)</h2>
                <span class="font-mono text-[11px] text-muted">n = <?= (int) $fbCount ?></span>
            </div>

            <?php if ($fbCount === 0): ?>
                <p class="text-xs text-muted">Belum ada umpan balik.</p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($issueCounts as $tag => $cnt): ?>
                        <?php
                            $pct = round(($cnt / $fbCount) * 100);
                            $barCls = match ($tag) {
                                'Rasa pas' => 'bg-tea',
                                'Rasa terlalu pekat' => 'bg-[#8F2424]',
                                'Tunggu lama' => 'bg-oolong',
                                default => 'bg-stone-500',
                            };
                        ?>
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-medium text-ink"><?= esc($tag) ?></span>
                                <span class="font-mono text-muted tabular-nums"><?= (int) $cnt ?> (<?= $pct ?>%)</span>
                            </div>
                            <div class="w-full h-1.5 bg-cream rounded-full overflow-hidden">
                                <div class="h-full <?= $barCls ?>" style="width: <?= $pct ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="mt-4 pt-3 border-t border-stoneborder">
                <div class="text-[11px] font-mono uppercase tracking-wider text-muted font-semibold mb-2">Log Komentar Terbaru</div>
                <div class="space-y-1.5 max-h-36 overflow-y-auto text-xs">
                    <?php foreach ($recentFeedbacks as $fb): ?>
                        <div class="p-2 rounded bg-[#FAF8F4] border border-stoneborder">
                            <span class="font-mono font-bold text-ink">#<?= esc($fb['order_code']) ?></span>
                            <span class="font-mono text-oolong font-bold ml-1"><?= (int) $fb['rating'] ?>/5</span>
                            <span class="text-muted">• <?= esc($fb['issue_tag']) ?></span>
                            <?php if (! empty($fb['comment_short'])): ?>
                                <div class="text-ink/80 mt-0.5">"<?= esc($fb['comment_short']) ?>"</div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="surface overflow-hidden">
            <div class="px-5 py-3 bg-[#FAF8F4] border-b border-stoneborder">
                <h2 class="font-bold text-sm text-ink">Status Sinkronisasi Lintas Kanal (Gap G1)</h2>
            </div>
            <div class="divide-y divide-stoneborder text-xs">
                <?php
                    $platRows = [
                        ['Linktree / QR Menu', $syncStats['linktree']],
                        ['GoFood', $syncStats['gofood']],
                        ['GrabFood', $syncStats['grabfood']],
                        ['ShopeeFood', $syncStats['shopeefood']],
                    ];
                ?>
                <?php foreach ($platRows as [$pname, $ok]): ?>
                    <div class="px-5 py-2.5 flex items-center justify-between">
                        <span class="font-medium text-ink"><?= esc($pname) ?></span>
                        <span class="font-mono text-[11px] font-semibold px-2 py-0.5 rounded <?= $ok ? 'bg-tealight text-tea' : 'bg-oolongbg text-oolong' ?>">
                            <?= $ok ? 'SINKRON' : 'CEK HARGA/NAMA' ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Bottom Row: Recap Form + Catalog Sync Matrix -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 surface p-5">
        <div class="text-[11px] font-mono uppercase tracking-wider text-muted font-semibold mb-1">Input Rekap Harian</div>
        <h2 class="font-bold text-sm text-ink mb-3">Tambah Data Kanal (POS / Delivery)</h2>
        <form action="<?= site_url('dashboard/recap') ?>" method="post" class="space-y-3 text-xs">
            <?= csrf_field() ?>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-muted mb-1">Kanal</label>
                    <select name="channel" class="w-full px-3 py-2 rounded-md border border-stoneborder bg-[#FAF8F4]">
                        <option value="walk_in">Walk-in (Runchise)</option>
                        <option value="gofood">GoFood</option>
                        <option value="grabfood">GrabFood</option>
                        <option value="shopeefood">ShopeeFood</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-muted mb-1">Jumlah Gelas</label>
                    <input type="number" name="orders_count" value="25" min="1" class="w-full px-3 py-2 rounded-md border border-stoneborder font-mono bg-[#FAF8F4]" required>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block font-semibold text-muted mb-1">Omzet Kotor (Rp)</label>
                    <input type="number" name="gross_revenue" value="1000000" min="0" step="1000" class="w-full px-2.5 py-2 rounded-md border border-stoneborder font-mono bg-[#FAF8F4]" required>
                </div>
                <div>
                    <label class="block font-semibold text-muted mb-1">Komisi (%)</label>
                    <input type="number" name="commission_pct" value="20" min="0" max="60" step="0.5" class="w-full px-2.5 py-2 rounded-md border border-stoneborder font-mono bg-[#FAF8F4]" required>
                </div>
                <div>
                    <label class="block font-semibold text-muted mb-1">Promo (Rp)</label>
                    <input type="number" name="promo_discount" value="50000" min="0" step="1000" class="w-full px-2.5 py-2 rounded-md border border-stoneborder font-mono bg-[#FAF8F4]">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-muted mb-1">Catatan</label>
                <input type="text" name="notes" placeholder="mis. Rekap shift sore" class="w-full px-3 py-2 rounded-md border border-stoneborder bg-[#FAF8F4]">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-md bg-ink text-white font-semibold hover:opacity-90 transition">
                + Simpan &amp; Hitung Margin Bersih
            </button>
        </form>
    </div>

    <div class="lg:col-span-7 surface overflow-hidden">
        <div class="px-5 py-3 bg-[#FAF8F4] border-b border-stoneborder flex items-center justify-between">
            <h2 class="font-bold text-sm text-ink">Matriks Audit Katalog Master</h2>
            <span class="text-[11px] text-muted">Klik status untuk toggle verifikasi</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-stoneborder text-muted text-left bg-white">
                        <th class="px-4 py-2.5 font-semibold">Varian Menu</th>
                        <th class="px-3 py-2.5 text-center font-semibold">Linktree/QR</th>
                        <th class="px-3 py-2.5 text-center font-semibold">GoFood</th>
                        <th class="px-3 py-2.5 text-center font-semibold">GrabFood</th>
                        <th class="px-3 py-2.5 text-center font-semibold">ShopeeFood</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stoneborder">
                    <?php foreach ($menus as $m): ?>
                        <tr class="hover:bg-[#FAF8F4]">
                            <td class="px-4 py-2.5 font-medium text-ink"><?= esc($m['name']) ?></td>
                            <?php foreach (['linktree' => 'sync_linktree', 'gofood' => 'sync_gofood', 'grabfood' => 'sync_grabfood', 'shopeefood' => 'sync_shopeefood'] as $pKey => $col): ?>
                                <?php $isOk = (int) $m[$col] === 1; ?>
                                <td class="px-3 py-2.5 text-center">
                                    <form action="<?= site_url('dashboard/sync/' . $m['id']) ?>" method="post" class="inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="platform" value="<?= $pKey ?>">
                                        <button type="submit" class="px-2.5 py-0.5 rounded font-mono text-[10px] font-semibold <?= $isOk ? 'bg-tealight text-tea hover:opacity-80' : 'bg-oolongbg text-oolong hover:opacity-80' ?>">
                                            <?= $isOk ? 'SINKRON' : 'CEK' ?>
                                        </button>
                                    </form>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<script>
    const ctx = document.getElementById('channelChart').getContext('2d');
    const summaryData = <?= json_encode(array_values($channelSummary)) ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: summaryData.map(item => item.label),
            datasets: [
                {
                    label: 'Pendapatan Kotor (Rp)',
                    data: summaryData.map(item => item.gross),
                    backgroundColor: '#DFDAD0',
                    borderRadius: 4
                },
                {
                    label: 'Estimasi Margin Bersih (Rp)',
                    data: summaryData.map(item => item.net),
                    backgroundColor: ['#1E4638', '#4B5563', '#2D6A54', '#B56727'],
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', align: 'end', labels: { boxWidth: 12, font: { size: 11 } } }
            },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    grid: { color: '#EFECE6' },
                    ticks: {
                        callback: (val) => 'Rp ' + (val / 1000000).toFixed(1) + ' jt'
                    }
                }
            }
        }
    });
</script>

<?= view('layout/footer') ?>
