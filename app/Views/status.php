<?= view('layout/header') ?>

<div class="mb-6 flex flex-wrap items-end justify-between gap-3 border-b border-stoneborder pb-4">
    <div>
        <div class="text-[11px] font-mono uppercase tracking-widest text-oolong font-semibold">Layar 2 • Pelacak Antrean &amp; Umpan Balik</div>
        <h1 class="font-serif text-3xl text-ink mt-0.5">Slip Pesanan <span class="font-mono text-2xl text-tea">#<?= esc($order['order_code']) ?></span></h1>
    </div>
    <div class="text-xs font-mono text-muted">
        Sinkronisasi otomatis tiap 3 detik
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
    <!-- Left: Digital Order Receipt & QC Progress -->
    <div class="lg:col-span-7 space-y-5">
        <div class="surface overflow-hidden">
            <!-- Ticket Top -->
            <div class="px-6 py-4 bg-[#FAF8F4] border-b border-stoneborder flex flex-wrap items-center justify-between gap-2">
                <div>
                    <div class="font-bold text-base text-ink"><?= esc($order['menu_name']) ?></div>
                    <div class="text-xs text-muted mt-0.5">
                        <?= esc($order['size']) ?> • Gula <?= esc($order['sugar_level']) ?> • <?= esc($order['ice_level']) ?> •
                        <span class="font-mono uppercase"><?= esc($order['channel']) ?></span>
                    </div>
                </div>
                <div class="text-right font-mono">
                    <div class="text-xs text-muted">Total</div>
                    <div class="text-sm font-bold text-ink">Rp <?= number_format((int) $order['price_paid'], 0, ',', '.') ?></div>
                </div>
            </div>

            <!-- Status Rail -->
            <div class="p-6">
                <div class="text-center mb-6">
                    <div class="text-xs font-mono uppercase tracking-wider font-bold text-oolong" id="eta-text">
                        <?php if ($order['status'] === 'siap'): ?>
                            SIAP DIAMBIL DI MEJA SERAH TERIMA
                        <?php elseif ($order['status'] === 'selesai'): ?>
                            PESANAN SELESAI DISERAHKAN
                        <?php else: ?>
                            ESTIMASI WAKTU TUNGGU: ± <?= (int) $etaMinutes ?> MENIT
                        <?php endif; ?>
                    </div>
                </div>

                <?php
                    $stepIdx = match ($order['status']) {
                        'diterima' => 1,
                        'diracik'  => 2,
                        'siap', 'selesai' => 3,
                        default    => 1,
                    };
                ?>
                <div class="relative flex items-center justify-between max-w-md mx-auto mb-5">
                    <div class="absolute left-8 right-8 top-3.5 h-[2px] bg-stoneborder"></div>
                    <div id="progress-line" class="absolute left-8 top-3.5 h-[2px] bg-tea transition-all duration-300"
                         style="width: <?= $stepIdx === 1 ? '0%' : ($stepIdx === 2 ? '45%' : '82%') ?>;"></div>

                    <div class="relative z-10 flex flex-col items-center">
                        <div id="dot-1" class="w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-bold border <?= $stepIdx >= 1 ? 'bg-tea border-tea text-white' : 'bg-white border-stoneborder text-muted' ?>">1</div>
                        <span class="text-xs font-semibold mt-1.5 text-ink">Diterima</span>
                    </div>
                    <div class="relative z-10 flex flex-col items-center">
                        <div id="dot-2" class="w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-bold border <?= $stepIdx >= 2 ? ($stepIdx === 2 ? 'bg-oolong border-oolong text-white' : 'bg-tea border-tea text-white') : 'bg-white border-stoneborder text-muted' ?>">2</div>
                        <span class="text-xs font-semibold mt-1.5 text-ink">Diracik</span>
                    </div>
                    <div class="relative z-10 flex flex-col items-center">
                        <div id="dot-3" class="w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-bold border <?= $stepIdx >= 3 ? 'bg-tea border-tea text-white' : 'bg-white border-stoneborder text-muted' ?>">3</div>
                        <span class="text-xs font-semibold mt-1.5 text-ink">Siap!</span>
                    </div>
                </div>

                <!-- 4-Point Barista QC Transparency -->
                <div class="mt-6 pt-5 border-t border-dashed border-stoneborder">
                    <div class="text-[11px] font-mono uppercase tracking-wider text-muted font-semibold mb-3">Verifikasi QC Barista (F-05)</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        <div class="flex items-center gap-2.5 p-2.5 rounded-md bg-[#FAF8F4] border border-stoneborder" id="qc-item-size">
                            <span class="qc-box w-4 h-4 rounded-sm flex items-center justify-center font-mono text-[10px] font-bold <?= $order['qc_size'] ? 'bg-tea text-white' : 'bg-stone-200 text-stone-500' ?>"><?= $order['qc_size'] ? '✓' : '·' ?></span>
                            <span>Ukuran gelas (<?= esc($order['size']) ?>)</span>
                        </div>
                        <div class="flex items-center gap-2.5 p-2.5 rounded-md bg-[#FAF8F4] border border-stoneborder" id="qc-item-sugar">
                            <span class="qc-box w-4 h-4 rounded-sm flex items-center justify-center font-mono text-[10px] font-bold <?= $order['qc_sugar_ice'] ? 'bg-tea text-white' : 'bg-stone-200 text-stone-500' ?>"><?= $order['qc_sugar_ice'] ? '✓' : '·' ?></span>
                            <span>Gula <?= esc($order['sugar_level']) ?> &amp; <?= esc($order['ice_level']) ?></span>
                        </div>
                        <div class="flex items-center gap-2.5 p-2.5 rounded-md bg-[#FAF8F4] border border-stoneborder" id="qc-item-seal">
                            <span class="qc-box w-4 h-4 rounded-sm flex items-center justify-center font-mono text-[10px] font-bold <?= $order['qc_seal'] ? 'bg-tea text-white' : 'bg-stone-200 text-stone-500' ?>"><?= $order['qc_seal'] ? '✓' : '·' ?></span>
                            <span>Segel tutup rapat &amp; bersih</span>
                        </div>
                        <div class="flex items-center gap-2.5 p-2.5 rounded-md bg-[#FAF8F4] border border-stoneborder" id="qc-item-label">
                            <span class="qc-box w-4 h-4 rounded-sm flex items-center justify-center font-mono text-[10px] font-bold <?= $order['qc_label'] ? 'bg-tea text-white' : 'bg-stone-200 text-stone-500' ?>"><?= $order['qc_label'] ? '✓' : '·' ?></span>
                            <span>Label #<?= esc($order['order_code']) ?> terbaca</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Switch Order -->
        <div class="surface p-4">
            <form action="<?= site_url('status') ?>" method="get" class="flex flex-wrap items-center gap-2">
                <span class="text-xs text-muted font-medium">Lacak kode lain:</span>
                <input type="text" name="code" placeholder="TZ-024" class="px-2.5 py-1.5 rounded-md border border-stoneborder font-mono text-xs w-24 uppercase bg-[#FAF8F4]">
                <button type="submit" class="px-3 py-1.5 rounded-md bg-ink text-white text-xs font-semibold">Buka</button>
                <div class="flex flex-wrap gap-1.5 ml-auto">
                    <?php foreach ($recentOrders as $ro): ?>
                        <a href="<?= site_url('status/' . $ro['order_code']) ?>"
                           class="px-2 py-1 rounded font-mono text-[11px] font-semibold border <?= $ro['order_code'] === $order['order_code'] ? 'bg-tea text-white border-tea' : 'bg-white text-muted border-stoneborder hover:text-ink' ?>">
                            #<?= esc($ro['order_code']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Right: 1-Tap Anonymous Feedback -->
    <div class="lg:col-span-5">
        <div class="surface p-6">
            <div class="text-[11px] font-mono uppercase tracking-wider text-oolong font-semibold mb-1">Umpan Balik 1-Ketuk (Gap G3)</div>
            <h2 class="font-serif text-2xl text-ink mb-1">Bagaimana minuman Anda?</h2>
            <p class="text-xs text-muted mb-5">Anonim (tanpa nama/HP). Masukan langsung teragregasi ke Dashboard Pengelola.</p>

            <?php if (session()->getFlashdata('fb_success')): ?>
                <div class="mb-4 p-3 rounded-md bg-tealight border border-tea/30 text-tea text-xs font-semibold">
                    <?= esc(session()->getFlashdata('fb_success')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('feedback/submit') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="order_code" value="<?= esc($order['order_code']) ?>">

                <div>
                    <label class="block text-[11px] font-mono uppercase tracking-wider text-muted font-semibold mb-2">Skor Kepuasan</label>
                    <div class="grid grid-cols-5 gap-2">
                        <?php $selRating = (int) ($existingFb['rating'] ?? 5); ?>
                        <?php for ($r = 1; $r <= 5; $r++): ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="<?= $r ?>" class="peer sr-only" <?= $selRating === $r ? 'checked' : '' ?>>
                                <div class="py-2.5 rounded-md border border-stoneborder text-center font-mono font-bold text-sm text-ink peer-checked:bg-oolong peer-checked:border-oolong peer-checked:text-white transition">
                                    <?= $r ?>
                                </div>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-mono uppercase tracking-wider text-muted font-semibold mb-2">Tag Pengalaman</label>
                    <?php
                        $tags = ['Rasa pas', 'Rasa terlalu pekat', 'Tunggu lama', 'Salah ukuran/es', 'Harga/info kurang jelas'];
                        $selTag = $existingFb['issue_tag'] ?? 'Rasa pas';
                    ?>
                    <div class="flex flex-wrap gap-1.5">
                        <?php foreach ($tags as $tag): ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="issue_tag" value="<?= esc($tag) ?>" class="peer sr-only" <?= $selTag === $tag ? 'checked' : '' ?>>
                                <div class="px-3 py-1.5 rounded-md border border-stoneborder text-xs font-medium text-ink peer-checked:bg-tea peer-checked:border-tea peer-checked:text-white transition">
                                    <?= esc($tag) ?>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-mono uppercase tracking-wider text-muted font-semibold mb-1.5">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="comment_short" value="<?= esc($existingFb['comment_short'] ?? '') ?>"
                           placeholder="Tulis catatan singkat..." maxlength="200"
                           class="w-full px-3 py-2 rounded-md border border-stoneborder text-xs bg-[#FAF8F4]">
                </div>

                <button type="submit" class="w-full py-3 rounded-md bg-ink text-white font-semibold text-sm hover:opacity-90 transition">
                    <?= $existingFb ? 'Perbarui Umpan Balik' : 'Kirim Umpan Balik Anonim' ?>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const apiUrl = <?= json_encode(site_url('api/order/' . $order['order_code'])) ?>;

    function setQcBadge(id, checked) {
        const box = document.querySelector('#' + id + ' .qc-box');
        if (!box) return;
        if (checked) {
            box.className = 'qc-box w-4 h-4 rounded-sm flex items-center justify-center font-mono text-[10px] font-bold bg-tea text-white';
            box.textContent = '✓';
        } else {
            box.className = 'qc-box w-4 h-4 rounded-sm flex items-center justify-center font-mono text-[10px] font-bold bg-stone-200 text-stone-500';
            box.textContent = '·';
        }
    }

    async function pollStatus() {
        try {
            const res = await fetch(apiUrl, { cache: 'no-store' });
            if (!res.ok) return;
            const data = await res.json();
            if (!data.ok || !data.order) return;

            const o = data.order;
            const etaEl = document.getElementById('eta-text');
            const line = document.getElementById('progress-line');
            const d1 = document.getElementById('dot-1');
            const d2 = document.getElementById('dot-2');
            const d3 = document.getElementById('dot-3');

            if (o.status === 'diterima') {
                etaEl.textContent = 'ESTIMASI WAKTU TUNGGU: ± ' + data.eta_minutes + ' MENIT';
                line.style.width = '0%';
                d1.className = 'w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-bold border bg-tea border-tea text-white';
                d2.className = 'w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-bold border bg-white border-stoneborder text-muted';
                d3.className = 'w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-bold border bg-white border-stoneborder text-muted';
            } else if (o.status === 'diracik') {
                etaEl.textContent = 'SEDANG DIRACIK • ESTIMASI ± ' + data.eta_minutes + ' MENIT';
                line.style.width = '45%';
                d1.className = 'w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-bold border bg-tea border-tea text-white';
                d2.className = 'w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-bold border bg-oolong border-oolong text-white';
                d3.className = 'w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-bold border bg-white border-stoneborder text-muted';
            } else {
                etaEl.textContent = o.status === 'siap'
                    ? 'SIAP DIAMBIL DI MEJA SERAH TERIMA'
                    : 'PESANAN SELESAI DISERAHKAN';
                line.style.width = '82%';
                d1.className = 'w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-bold border bg-tea border-tea text-white';
                d2.className = 'w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-bold border bg-tea border-tea text-white';
                d3.className = 'w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-bold border bg-tea border-tea text-white';
            }

            setQcBadge('qc-item-size', Number(o.qc_size) === 1);
            setQcBadge('qc-item-sugar', Number(o.qc_sugar_ice) === 1);
            setQcBadge('qc-item-seal', Number(o.qc_seal) === 1);
            setQcBadge('qc-item-label', Number(o.qc_label) === 1);
        } catch (e) {}
    }

    setInterval(pollStatus, 3000);
</script>

<?= view('layout/footer') ?>
