<?= view('layout/header') ?>

<div class="mb-6 flex flex-wrap items-end justify-between gap-3 border-b border-stoneborder pb-4">
    <div>
        <div class="text-[11px] font-mono uppercase tracking-widest text-oolong font-semibold">Operasional Gerai • Kitchen Display &amp; QC Gate</div>
        <h1 class="font-serif text-3xl text-ink mt-0.5">Panel Kasir &amp; Barista</h1>
        <p class="text-xs text-muted mt-0.5">Keempat poin QC wajib dicentang sebelum pesanan ditandai <strong>SIAP DIAMBIL</strong> (Gap G5).</p>
    </div>
    <div class="text-xs font-mono bg-white border border-stoneborder px-3 py-1.5 rounded-md tabular-nums">
        Antrean Aktif: <strong class="text-tea" id="queue-count"><?= count($activeOrders) ?></strong>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
    <!-- Left: Active KDS Ticket Queue -->
    <div class="lg:col-span-8 space-y-4">
        <?php if (empty($activeOrders)): ?>
            <div class="surface p-8 text-center text-sm text-muted">
                Tidak ada antrean aktif. Buat pesanan baru di <a href="<?= site_url('menu') ?>" class="text-tea underline font-semibold">QR Menu</a> atau gunakan panel Input Cepat di sebelah kanan.
            </div>
        <?php endif; ?>

        <?php foreach ($activeOrders as $ord): ?>
            <?php
                $statusBadge = match ($ord['status']) {
                    'diterima' => 'bg-stone-100 text-stone-700',
                    'diracik'  => 'bg-oolongbg text-oolong',
                    'siap'     => 'bg-tealight text-tea',
                    default    => 'bg-stone-100 text-stone-700',
                };
            ?>
            <div class="surface overflow-hidden">
                <form action="<?= site_url('barista/update/' . $ord['order_code']) ?>" method="post">
                    <?= csrf_field() ?>

                    <!-- Ticket Header Strip -->
                    <div class="px-5 py-3 bg-[#FAF8F4] border-b border-stoneborder flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="font-mono font-bold text-base text-ink">#<?= esc($ord['order_code']) ?></span>
                            <span class="px-2 py-0.5 rounded font-mono text-[11px] font-semibold uppercase <?= $statusBadge ?>"><?= esc($ord['status']) ?></span>
                            <span class="text-[11px] font-mono uppercase text-muted">• <?= esc($ord['channel']) ?></span>
                            <span class="text-[11px] font-mono text-muted">• <?= esc(date('H:i', strtotime($ord['created_at'] ?? 'now'))) ?></span>
                        </div>
                        <a href="<?= site_url('status/' . $ord['order_code']) ?>" target="_blank" class="text-xs font-medium text-tea hover:underline">
                            Layar Pelanggan ↗
                        </a>
                    </div>

                    <div class="p-5">
                        <div class="flex flex-wrap items-baseline justify-between gap-2 mb-3">
                            <h2 class="font-bold text-base text-ink">
                                <?= esc($ord['menu_name']) ?>
                                <span class="text-sm font-mono font-semibold text-oolong ml-1">(<?= esc($ord['size']) ?>)</span>
                            </h2>
                            <div class="text-xs text-muted font-mono">
                                Gula <?= esc($ord['sugar_level']) ?> • <?= esc($ord['ice_level']) ?>
                            </div>
                        </div>

                        <!-- 4-Point QC Checklist -->
                        <div class="p-3.5 rounded-md bg-[#FAF8F4] border border-stoneborder mb-4">
                            <div class="text-[10px] font-mono uppercase tracking-wider text-muted font-semibold mb-2">Checklist QC Sebelum Penyerahan</div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-ink">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="qc_size" value="1" <?= $ord['qc_size'] ? 'checked' : '' ?> class="w-4 h-4 accent-[#1E4638]">
                                    <span>Ukuran gelas (<?= esc($ord['size']) ?>)</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="qc_sugar_ice" value="1" <?= $ord['qc_sugar_ice'] ? 'checked' : '' ?> class="w-4 h-4 accent-[#1E4638]">
                                    <span>Gula <?= esc($ord['sugar_level']) ?> &amp; <?= esc($ord['ice_level']) ?></span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="qc_seal" value="1" <?= $ord['qc_seal'] ? 'checked' : '' ?> class="w-4 h-4 accent-[#1E4638]">
                                    <span>Segel tutup rapat &amp; bersih</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="qc_label" value="1" <?= $ord['qc_label'] ? 'checked' : '' ?> class="w-4 h-4 accent-[#1E4638]">
                                    <span>Label #<?= esc($ord['order_code']) ?> terbaca</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button type="submit" name="status" value="diracik" class="px-3.5 py-2 rounded-md border border-stoneborder bg-white text-ink font-semibold text-xs hover:border-oolong hover:text-oolong transition">
                                1. Mulai Racik
                            </button>
                            <button type="submit" name="status" value="siap" class="px-3.5 py-2 rounded-md bg-tea text-white font-semibold text-xs hover:opacity-95 transition">
                                2. Siap Diambil (Wajib 4 QC)
                            </button>
                            <button type="submit" name="status" value="selesai" class="px-3.5 py-2 rounded-md bg-ink text-white font-semibold text-xs hover:opacity-90 transition">
                                3. Selesai Diserahkan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Right: Quick Walk-in Input + Completed History -->
    <div class="lg:col-span-4 space-y-5">
        <div class="surface p-5">
            <div class="text-[10px] font-mono uppercase tracking-wider text-muted font-semibold mb-1">Walk-in Non-QR / Delivery</div>
            <h2 class="font-bold text-sm text-ink mb-3">Input Cepat Kasir Runchise</h2>
            <form action="<?= site_url('barista/quick-order') ?>" method="post" class="space-y-3 text-xs">
                <?= csrf_field() ?>
                <div>
                    <label class="block font-semibold text-muted mb-1">Menu</label>
                    <select name="menu_item_id" class="w-full px-3 py-2 rounded-md border border-stoneborder bg-[#FAF8F4]">
                        <?php foreach ($menus as $m): ?>
                            <option value="<?= (int) $m['id'] ?>"><?= esc($m['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-muted mb-1">Ukuran</label>
                        <select name="size" class="w-full px-2.5 py-2 rounded-md border border-stoneborder bg-[#FAF8F4]">
                            <option value="Reguler">Reguler</option>
                            <option value="Large">Large</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-muted mb-1">Kanal</label>
                        <select name="channel" class="w-full px-2.5 py-2 rounded-md border border-stoneborder bg-[#FAF8F4]">
                            <option value="walk_in">Walk-in</option>
                            <option value="gofood">GoFood</option>
                            <option value="grabfood">GrabFood</option>
                            <option value="shopeefood">ShopeeFood</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-muted mb-1">Gula</label>
                        <select name="sugar_level" class="w-full px-2.5 py-2 rounded-md border border-stoneborder bg-[#FAF8F4]">
                            <option value="0%">0%</option>
                            <option value="30%">30%</option>
                            <option value="50%" selected>50%</option>
                            <option value="100%">100%</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-muted mb-1">Es</label>
                        <select name="ice_level" class="w-full px-2.5 py-2 rounded-md border border-stoneborder bg-[#FAF8F4]">
                            <option value="No Ice">No Ice</option>
                            <option value="Less Ice" selected>Less Ice</option>
                            <option value="Normal">Normal</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-md bg-ink text-white font-semibold hover:opacity-90 transition">
                    + Tambah ke Antrean
                </button>
            </form>
        </div>

        <div class="surface overflow-hidden">
            <div class="px-4 py-2.5 bg-[#FAF8F4] border-b border-stoneborder text-xs font-bold text-ink">
                Riwayat Selesai Terakhir
            </div>
            <div class="divide-y divide-stoneborder text-xs">
                <?php foreach ($doneOrders as $do): ?>
                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                        <div>
                            <span class="font-mono font-bold text-ink">#<?= esc($do['order_code']) ?></span>
                            <span class="text-muted">• <?= esc($do['menu_name']) ?></span>
                            <div class="text-[11px] text-muted font-mono"><?= esc($do['size']) ?> • <?= esc($do['channel']) ?></div>
                        </div>
                        <a href="<?= site_url('status/' . $do['order_code']) ?>" class="text-tea font-semibold hover:underline">Lihat</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
    const initialQueue = <?= count($activeOrders) ?>;
    setInterval(async () => {
        try {
            const r = await fetch(<?= json_encode(site_url('api/barista/queue')) ?>, { cache: 'no-store' });
            const d = await r.json();
            if (d.ok && Number(d.count) > initialQueue) {
                document.getElementById('queue-count').innerHTML = d.count + ' <a href="" class="underline text-oolong ml-1">(Order baru! Muat ulang)</a>';
            }
        } catch (e) {}
    }, 5000);
</script>

<?= view('layout/footer') ?>
