<?php

namespace App\Controllers;

use App\Database\Seeds\TeazziSeeder;
use App\Models\ChannelRecapModel;
use App\Models\FeedbackModel;
use App\Models\MenuItemModel;
use App\Models\OrderModel;

class Dashboard extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index()
    {
        try {
            $db = \Config\Database::connect();
            $db->initialize();
            if (! $db->tableExists('channel_recaps')) {
                return view('setup_guide', ['error' => 'Tabel dashboard belum ada. Jalankan migrasi & seeder terlebih dahulu.']);
            }
        } catch (\Throwable $e) {
            return view('setup_guide', ['error' => 'MySQL belum aktif: ' . $e->getMessage()]);
        }

        $recapModel    = new ChannelRecapModel();
        $orderModel    = new OrderModel();
        $feedbackModel = new FeedbackModel();
        $menuModel     = new MenuItemModel();

        // Agregasi rekap kanal (data simulasi + tambahan input pengelola)
        $recaps = $recapModel->orderBy('id', 'ASC')->findAll();
        $channelSummary = [
            'walk_in'    => ['label' => 'Walk-in (Runchise)', 'orders' => 0, 'gross' => 0, 'commission' => 0, 'promo' => 0, 'net' => 0],
            'gofood'     => ['label' => 'GoFood', 'orders' => 0, 'gross' => 0, 'commission' => 0, 'promo' => 0, 'net' => 0],
            'grabfood'   => ['label' => 'GrabFood', 'orders' => 0, 'gross' => 0, 'commission' => 0, 'promo' => 0, 'net' => 0],
            'shopeefood' => ['label' => 'ShopeeFood', 'orders' => 0, 'gross' => 0, 'commission' => 0, 'promo' => 0, 'net' => 0],
        ];
        foreach ($recaps as $r) {
            $ch = $r['channel'];
            if (isset($channelSummary[$ch])) {
                $channelSummary[$ch]['orders']     += (int) $r['orders_count'];
                $channelSummary[$ch]['gross']      += (int) $r['gross_revenue'];
                $channelSummary[$ch]['commission'] += (int) $r['commission_fee'];
                $channelSummary[$ch]['promo']      += (int) $r['promo_discount'];
                $channelSummary[$ch]['net']        += (int) $r['net_revenue'];
            }
        }

        // Tambahkan order live yang dibuat saat demo ke ringkasan real-time
        $liveOrders = $orderModel->findAll();
        $liveWaitMinutes = [];
        foreach ($liveOrders as $lo) {
            if (! empty($lo['created_at']) && ! empty($lo['ready_at'])) {
                $diffMin = (strtotime($lo['ready_at']) - strtotime($lo['created_at'])) / 60.0;
                if ($diffMin >= 0.5 && $diffMin <= 60) {
                    $liveWaitMinutes[] = $diffMin;
                }
            }
        }
        $avgWait = count($liveWaitMinutes) > 0 ? round(array_sum($liveWaitMinutes) / count($liveWaitMinutes), 1) : 4.2;

        // KPI Feedback
        $feedbacks = $feedbackModel->orderBy('id', 'DESC')->findAll();
        $fbCount   = count($feedbacks);
        $avgRating = 0.0;
        $issueCounts = [];
        if ($fbCount > 0) {
            $sumRating = 0;
            foreach ($feedbacks as $fb) {
                $sumRating += (int) $fb['rating'];
                $tag = $fb['issue_tag'];
                $issueCounts[$tag] = ($issueCounts[$tag] ?? 0) + 1;
            }
            $avgRating = round($sumRating / $fbCount, 1);
            arsort($issueCounts);
        }

        // Hitung total KPI lintas kanal
        $totalOrdersRecap = array_sum(array_column($channelSummary, 'orders'));
        $totalDeliveryCommission = $channelSummary['gofood']['commission']
            + $channelSummary['grabfood']['commission']
            + $channelSummary['shopeefood']['commission'];
        $totalGross = array_sum(array_column($channelSummary, 'gross'));
        $totalNet   = array_sum(array_column($channelSummary, 'net'));

        // Status sinkronisasi katalog lintas platform
        $menus = $menuModel->orderBy('id', 'ASC')->findAll();
        $syncStats = [
            'linktree'   => true,
            'gofood'     => true,
            'grabfood'   => true,
            'shopeefood' => true,
        ];
        foreach ($menus as $m) {
            if (! $m['sync_linktree']) $syncStats['linktree'] = false;
            if (! $m['sync_gofood']) $syncStats['gofood'] = false;
            if (! $m['sync_grabfood']) $syncStats['grabfood'] = false;
            if (! $m['sync_shopeefood']) $syncStats['shopeefood'] = false;
        }

        return view('dashboard', [
            'title'                   => 'Layar 3 — Dashboard Pengelola Outlet | Teazzi Companion',
            'activeNav'               => 'dashboard',
            'channelSummary'          => $channelSummary,
            'totalOrdersRecap'        => $totalOrdersRecap,
            'liveOrdersCount'         => count($liveOrders),
            'avgWait'                 => $avgWait,
            'avgRating'               => $avgRating,
            'fbCount'                 => $fbCount,
            'totalDeliveryCommission' => $totalDeliveryCommission,
            'totalGross'              => $totalGross,
            'totalNet'                => $totalNet,
            'issueCounts'             => $issueCounts,
            'recentFeedbacks'         => array_slice($feedbacks, 0, 6),
            'menus'                   => $menus,
            'syncStats'               => $syncStats,
        ]);
    }

    public function saveRecap()
    {
        $channel    = (string) $this->request->getPost('channel');
        $ordersCnt  = max(0, (int) $this->request->getPost('orders_count'));
        $gross      = max(0, (int) $this->request->getPost('gross_revenue'));
        $commPct    = max(0.0, min(60.0, (float) $this->request->getPost('commission_pct')));
        $promo      = max(0, (int) $this->request->getPost('promo_discount'));
        $notes      = trim((string) $this->request->getPost('notes'));

        if (! in_array($channel, ['walk_in', 'gofood', 'grabfood', 'shopeefood'], true)) {
            return redirect()->to('/dashboard')->with('error', 'Kanal tidak valid.');
        }

        $commFee = (int) round($gross * ($commPct / 100.0));
        $net     = $gross - $commFee - $promo;

        $recapModel = new ChannelRecapModel();
        $recapModel->insert([
            'recap_date'     => date('Y-m-d'),
            'channel'        => $channel,
            'orders_count'   => $ordersCnt,
            'gross_revenue'  => $gross,
            'commission_pct' => $commPct,
            'commission_fee' => $commFee,
            'promo_discount' => $promo,
            'net_revenue'    => $net,
            'is_simulated'   => 1,
            'notes'          => $notes !== '' ? $notes : 'Input manual rekap harian simulasi.',
        ]);

        return redirect()->to('/dashboard')
            ->with('success', 'Rekap kanal ' . strtoupper($channel) . ' ditambahkan (Margin bersih: Rp ' . number_format($net, 0, ',', '.') . ').');
    }

    public function toggleSync(int $menuId)
    {
        $platform = (string) $this->request->getPost('platform');
        $allowed  = [
            'linktree'   => 'sync_linktree',
            'gofood'     => 'sync_gofood',
            'grabfood'   => 'sync_grabfood',
            'shopeefood' => 'sync_shopeefood',
        ];

        if (! isset($allowed[$platform])) {
            return redirect()->to('/dashboard')->with('error', 'Platform sinkronisasi tidak valid.');
        }

        $menuModel = new MenuItemModel();
        $menu      = $menuModel->find($menuId);
        if (! $menu) {
            return redirect()->to('/dashboard')->with('error', 'Menu tidak ditemukan.');
        }

        $col    = $allowed[$platform];
        $newVal = ((int) $menu[$col]) === 1 ? 0 : 1;
        $menuModel->update($menuId, [$col => $newVal, 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->to('/dashboard')
            ->with('success', 'Status sinkronisasi "' . $menu['name'] . '" pada ' . strtoupper($platform) . ' diperbarui.');
    }

    public function exportCsv()
    {
        $recapModel = new ChannelRecapModel();
        $recaps     = $recapModel->orderBy('id', 'ASC')->findAll();

        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['Tanggal', 'Kanal', 'Jumlah Order', 'Omzet Kotor (Rp)', 'Komisi (%)', 'Potongan Komisi (Rp)', 'Promo (Rp)', 'Estimasi Bersih (Rp)', 'Catatan']);
        foreach ($recaps as $r) {
            fputcsv($out, [
                $r['recap_date'],
                $r['channel'],
                $r['orders_count'],
                $r['gross_revenue'],
                $r['commission_pct'],
                $r['commission_fee'],
                $r['promo_discount'],
                $r['net_revenue'],
                $r['notes'],
            ]);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="rekap_kanal_teazzi_simulasi.csv"')
            ->setBody($csv);
    }

    public function resetDemo()
    {
        $seeder = new TeazziSeeder(new \Config\Database());
        $seeder->run();

        return redirect()->to('/dashboard')->with('success', 'Seluruh data simulasi demo berhasil di-reset ke kondisi awal.');
    }
}
