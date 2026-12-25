<?= view('layout/header') ?>

<div class="mb-6 flex flex-wrap items-end justify-between gap-3 border-b border-stoneborder pb-4">
    <div>
        <div class="text-[11px] font-mono uppercase tracking-widest text-oolong font-semibold">Layar 1 • Katalog &amp; Panduan Rasa</div>
        <h1 class="font-serif text-3xl text-ink mt-0.5">Menu Teh Teazzi</h1>
    </div>
    <div class="text-xs text-muted font-mono tabular-nums">
        Antrean aktif: <strong class="text-ink"><?= (int) $activeQueue ?></strong> gelas • Sinkronisasi Master Katalog
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
    <!-- Left: Ruled Specialty Tea Menu -->
    <div class="lg:col-span-7">
        <!-- Underlined Category Tabs -->
        <div class="flex flex-wrap gap-5 border-b border-stoneborder mb-4 text-xs" id="menu-filters">
            <button type="button" data-filter="all" class="filter-btn pb-2.5 font-bold text-tea border-b-2 border-tea">Semua</button>
            <button type="button" data-filter="pure_tea" class="filter-btn pb-2.5 font-medium text-muted hover:text-ink border-b-2 border-transparent">Pure Tea</button>
            <button type="button" data-filter="milk_tea" class="filter-btn pb-2.5 font-medium text-muted hover:text-ink border-b-2 border-transparent">Milk Tea</button>
            <button type="button" data-filter="fruit_honey" class="filter-btn pb-2.5 font-medium text-muted hover:text-ink border-b-2 border-transparent">Fruit &amp; Honey</button>
            <button type="button" data-filter="beginner" class="filter-btn pb-2.5 font-medium text-muted hover:text-ink border-b-2 border-transparent">Ramah Pemula</button>
        </div>

        <div class="surface divide-y divide-stoneborder overflow-hidden" id="menu-list">
            <?php foreach ($menus as $idx => $m): ?>
                <?php
                    $dots = match ($m['taste_profile']) {
                        'pekat'  => 3,
                        'sedang' => 2,
                        default  => 1,
                    };
                ?>
                <div class="menu-card p-4 sm:p-5 cursor-pointer transition hover:bg-[#FAF8F4] <?= $idx === 0 ? 'bg-tealight/45' : 'bg-white' ?>"
                     data-category="<?= esc($m['category']) ?>"
                     data-beginner="<?= (int) $m['is_beginner_friendly'] ?>"
                     data-id="<?= (int) $m['id'] ?>"
                     data-name="<?= esc($m['name']) ?>"
                     data-reg="<?= (int) $m['price_reg'] ?>"
                     data-lrg="<?= (int) $m['price_lrg'] ?>"
                     data-taste="<?= esc($m['taste_badge']) ?>"
                     data-caffeine="<?= esc($m['caffeine_level']) ?>">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex-1 min-w-[220px]">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full <?= $idx === 0 ? 'bg-tea' : 'bg-stone-300' ?> sel-dot"></span>
                                <h2 class="font-bold text-[15px] text-ink"><?= esc($m['name']) ?></h2>
                                <?php if ((int) $m['is_beginner_friendly'] === 1): ?>
                                    <span class="text-[10px] font-mono uppercase tracking-wide px-2 py-0.5 rounded bg-tealight text-tea font-semibold">Ramah Pemula</span>
                                <?php endif; ?>
                            </div>

                            <p class="text-xs text-muted mt-1.5 leading-relaxed pl-3.5"><?= esc($m['description']) ?></p>

                            <div class="flex flex-wrap items-center gap-4 mt-2.5 pl-3.5 text-[11px] text-muted">
                                <!-- Visual Tea Intensity Dots -->
                                <span class="inline-flex items-center gap-1.5">
                                    <span>Kepekatan:</span>
                                    <span class="inline-flex items-center gap-0.5" title="<?= esc(ucfirst($m['taste_profile'])) ?>">
                                        <?php for ($d = 1; $d <= 3; $d++): ?>
                                            <span class="w-2 h-2 rounded-full <?= $d <= $dots ? 'bg-oolong' : 'bg-stone-200' ?>"></span>
                                        <?php endfor; ?>
                                    </span>
                                    <strong class="text-ink font-semibold"><?= esc($m['taste_badge']) ?></strong>
                                </span>
                                <span>Kafein: <strong class="text-ink font-semibold"><?= esc($m['caffeine_level']) ?></strong></span>
                            </div>
                        </div>

                        <div class="text-right font-mono tabular-nums text-xs shrink-0">
                            <div class="text-ink font-bold">Rp <?= number_format((int) $m['price_reg'], 0, ',', '.') ?> <span class="text-[10px] font-normal text-muted">REG</span></div>
                            <div class="text-muted mt-0.5">Rp <?= number_format((int) $m['price_lrg'], 0, ',', '.') ?> <span class="text-[10px]">LRG</span></div>
                            <?php if ((int) $m['sync_grabfood'] === 0): ?>
                                <div class="mt-1.5 text-[10px] font-sans font-semibold text-oolong bg-oolongbg px-2 py-0.5 rounded">Cek harga GrabFood</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <p class="text-[11px] text-muted mt-3">
            *Harga dan volume gelas merupakan ilustrasi prototipe; pada implementasi outlet disesuaikan dengan daftar harga resmi Teazzi Q Mall Banjarbaru.
        </p>
    </div>

    <!-- Right: Barista Order Slip -->
    <div class="lg:col-span-5">
        <div class="surface sticky top-20 overflow-hidden">
            <div class="px-5 py-3.5 bg-tea text-white flex items-center justify-between">
                <div>
                    <div class="text-[10px] font-mono uppercase tracking-widest text-tealight/80">Ringkasan Pra-Pesan (F-02)</div>
                    <h2 class="font-bold text-base leading-tight mt-0.5" id="selected-menu-title"><?= esc($menus[0]['name'] ?? 'Pilih Menu') ?></h2>
                </div>
                <span class="font-mono text-xs bg-white/15 px-2 py-1 rounded">#NEW</span>
            </div>

            <form action="<?= site_url('order/create') ?>" method="post" class="p-5 space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="menu_item_id" id="input-menu-id" value="<?= (int) ($menus[0]['id'] ?? 1) ?>">

                <div class="flex items-center justify-between text-xs pb-3 border-b border-dashed border-stoneborder text-muted">
                    <span>Karakter: <strong class="text-ink" id="selected-menu-taste"><?= esc($menus[0]['taste_badge'] ?? '-') ?></strong></span>
                    <span>Kafein: <strong class="text-ink" id="selected-menu-caffeine"><?= esc($menus[0]['caffeine_level'] ?? '-') ?></strong></span>
                </div>

                <!-- Ukuran -->
                <div>
                    <label class="block text-[11px] font-mono uppercase tracking-wider text-muted font-semibold mb-1.5">Ukuran Gelas</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="size" value="Reguler" class="peer sr-only" checked onchange="updatePricePreview()">
                            <div class="px-3 py-2.5 rounded-md border border-stoneborder peer-checked:border-tea peer-checked:bg-tealight transition">
                                <div class="text-xs font-bold text-ink">Reguler (500 ml*)</div>
                                <div class="text-xs font-mono text-muted mt-0.5" id="lbl-price-reg">Rp <?= number_format((int) ($menus[0]['price_reg'] ?? 38000), 0, ',', '.') ?></div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="size" value="Large" class="peer sr-only" onchange="updatePricePreview()">
                            <div class="px-3 py-2.5 rounded-md border border-stoneborder peer-checked:border-tea peer-checked:bg-tealight transition">
                                <div class="text-xs font-bold text-ink">Large (700 ml*)</div>
                                <div class="text-xs font-mono text-muted mt-0.5" id="lbl-price-lrg">Rp <?= number_format((int) ($menus[0]['price_lrg'] ?? 45000), 0, ',', '.') ?></div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Gula -->
                <div>
                    <label class="block text-[11px] font-mono uppercase tracking-wider text-muted font-semibold mb-1.5">Tingkat Gula</label>
                    <div class="grid grid-cols-4 gap-1.5">
                        <?php foreach (['0%', '30%', '50%', '100%'] as $g): ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="sugar_level" value="<?= $g ?>" class="peer sr-only" <?= $g === '50%' ? 'checked' : '' ?>>
                                <div class="py-2 rounded-md border border-stoneborder text-center font-mono text-xs font-semibold text-ink peer-checked:border-tea peer-checked:bg-tea peer-checked:text-white transition">
                                    <?= $g ?>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Es -->
                <div>
                    <label class="block text-[11px] font-mono uppercase tracking-wider text-muted font-semibold mb-1.5">Jumlah Es</label>
                    <div class="grid grid-cols-3 gap-1.5">
                        <?php foreach (['No Ice', 'Less Ice', 'Normal'] as $ice): ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="ice_level" value="<?= $ice ?>" class="peer sr-only" <?= $ice === 'Less Ice' ? 'checked' : '' ?>>
                                <div class="py-2 rounded-md border border-stoneborder text-center text-xs font-semibold text-ink peer-checked:border-tea peer-checked:bg-tea peer-checked:text-white transition">
                                    <?= $ice ?>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Kanal -->
                <div>
                    <label class="block text-[11px] font-mono uppercase tracking-wider text-muted font-semibold mb-1.5">Kanal (Simulasi)</label>
                    <select name="channel" class="w-full px-3 py-2 rounded-md border border-stoneborder text-xs font-medium text-ink bg-[#FAF8F4]">
                        <option value="walk_in">Walk-in Outlet (Kasir Runchise)</option>
                        <option value="gofood">Simulasi GoFood</option>
                        <option value="grabfood">Simulasi GrabFood</option>
                        <option value="shopeefood">Simulasi ShopeeFood</option>
                    </select>
                </div>

                <div class="pt-3 border-t border-dashed border-stoneborder flex items-baseline justify-between">
                    <span class="text-xs font-medium text-muted">Subtotal Estimasi</span>
                    <span class="text-xl font-mono font-bold text-ink tabular-nums" id="preview-total">Rp <?= number_format((int) ($menus[0]['price_reg'] ?? 38000), 0, ',', '.') ?></span>
                </div>

                <button type="submit" class="w-full py-3 rounded-md bg-tea text-white font-semibold text-sm hover:opacity-95 transition">
                    Buat Slip Order &amp; Pelacak Status →
                </button>

                <p class="text-[11px] text-center text-muted">
                    Pelanggan non-digital tetap dapat memesan langsung secara lisan di kasir.
                </p>
            </form>
        </div>
    </div>
</div>

<script>
    let currentReg = <?= (int) ($menus[0]['price_reg'] ?? 38000) ?>;
    let currentLrg = <?= (int) ($menus[0]['price_lrg'] ?? 45000) ?>;

    function formatRp(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function updatePricePreview() {
        const sizeEl = document.querySelector('input[name="size"]:checked');
        const isLrg = sizeEl && sizeEl.value === 'Large';
        document.getElementById('preview-total').textContent = formatRp(isLrg ? currentLrg : currentReg);
    }

    document.querySelectorAll('.menu-card').forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.menu-card').forEach(c => {
                c.classList.remove('bg-tealight/45');
                c.classList.add('bg-white');
                const dot = c.querySelector('.sel-dot');
                if (dot) { dot.classList.remove('bg-tea'); dot.classList.add('bg-stone-300'); }
            });
            card.classList.remove('bg-white');
            card.classList.add('bg-tealight/45');
            const activeDot = card.querySelector('.sel-dot');
            if (activeDot) { activeDot.classList.remove('bg-stone-300'); activeDot.classList.add('bg-tea'); }

            currentReg = parseInt(card.dataset.reg, 10);
            currentLrg = parseInt(card.dataset.lrg, 10);

            document.getElementById('input-menu-id').value = card.dataset.id;
            document.getElementById('selected-menu-title').textContent = card.dataset.name;
            document.getElementById('selected-menu-taste').textContent = card.dataset.taste;
            document.getElementById('selected-menu-caffeine').textContent = card.dataset.caffeine;
            document.getElementById('lbl-price-reg').textContent = formatRp(currentReg);
            document.getElementById('lbl-price-lrg').textContent = formatRp(currentLrg);
            updatePricePreview();
        });
    });

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('font-bold', 'text-tea', 'border-tea');
                b.classList.add('font-medium', 'text-muted', 'border-transparent');
            });
            btn.classList.add('font-bold', 'text-tea', 'border-tea');
            btn.classList.remove('font-medium', 'text-muted', 'border-transparent');

            const f = btn.dataset.filter;
            document.querySelectorAll('.menu-card').forEach(card => {
                const cat = card.dataset.category;
                const beg = card.dataset.beginner === '1';
                const show = (f === 'all') || (f === 'beginner' && beg) || (f === cat);
                card.style.display = show ? 'block' : 'none';
            });
        });
    });
</script>

<?= view('layout/footer') ?>
