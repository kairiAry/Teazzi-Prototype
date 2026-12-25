<?php

namespace App\Controllers;

use App\Models\FeedbackModel;
use App\Models\MenuItemModel;
use App\Models\OrderModel;

class Companion extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index()
    {
        $dbCheck = $this->checkDbReady();
        if (! $dbCheck['ready']) {
            return view('setup_guide', ['error' => $dbCheck['message']]);
        }

        $orderModel    = new OrderModel();
        $feedbackModel = new FeedbackModel();
        $menuModel     = new MenuItemModel();

        $activeOrders = $orderModel->whereIn('status', ['diterima', 'diracik', 'siap'])
            ->orderBy('id', 'DESC')
            ->findAll(6);

        return view('landing', [
            'title'         => 'Teazzi Smart Order & Insight Companion — Demo MVP',
            'activeNav'     => 'home',
            'menuCount'     => $menuModel->countAllResults(),
            'activeCount'   => $orderModel->activeQueueCount(),
            'feedbackCount' => $feedbackModel->countAllResults(),
            'activeOrders'  => $activeOrders,
        ]);
    }

    public function menu()
    {
        $dbCheck = $this->checkDbReady();
        if (! $dbCheck['ready']) {
            return view('setup_guide', ['error' => $dbCheck['message']]);
        }

        $menuModel  = new MenuItemModel();
        $orderModel = new OrderModel();

        $menus = $menuModel->where('is_available', 1)->orderBy('id', 'ASC')->findAll();

        return view('menu', [
            'title'       => 'Layar 1 — QR Menu & Panduan Rasa | Teazzi Q Mall Banjarbaru',
            'activeNav'   => 'menu',
            'menus'       => $menus,
            'activeQueue' => $orderModel->activeQueueCount(),
        ]);
    }

    public function createOrder()
    {
        $menuId     = (int) $this->request->getPost('menu_item_id');
        $size       = (string) $this->request->getPost('size');
        $sugarLevel = (string) $this->request->getPost('sugar_level');
        $iceLevel   = (string) $this->request->getPost('ice_level');
        $channel    = (string) ($this->request->getPost('channel') ?: 'walk_in');

        if (! in_array($size, ['Reguler', 'Large'], true)) {
            $size = 'Reguler';
        }
        if (! in_array($sugarLevel, ['0%', '30%', '50%', '100%'], true)) {
            $sugarLevel = '50%';
        }
        if (! in_array($iceLevel, ['No Ice', 'Less Ice', 'Normal'], true)) {
            $iceLevel = 'Less Ice';
        }
        if (! in_array($channel, ['walk_in', 'gofood', 'grabfood', 'shopeefood'], true)) {
            $channel = 'walk_in';
        }

        $menuModel = new MenuItemModel();
        $menu      = $menuModel->find($menuId);

        if (! $menu) {
            return redirect()->to('/menu')->with('error', 'Menu tidak ditemukan.');
        }

        $pricePaid  = $size === 'Large' ? (int) $menu['price_lrg'] : (int) $menu['price_reg'];
        $orderModel = new OrderModel();
        $orderCode  = $orderModel->generateNextCode();

        $orderModel->insert([
            'order_code'   => $orderCode,
            'menu_item_id' => $menu['id'],
            'menu_name'    => $menu['name'],
            'size'         => $size,
            'sugar_level'  => $sugarLevel,
            'ice_level'    => $iceLevel,
            'channel'      => $channel,
            'price_paid'   => $pricePaid,
            'status'       => 'diterima',
            'qc_size'      => 0,
            'qc_sugar_ice' => 0,
            'qc_seal'      => 0,
            'qc_label'     => 0,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/status/' . $orderCode)
            ->with('success', 'Ringkasan order #' . $orderCode . ' dibuat! Tunjukkan kode ini di kasir Runchise.');
    }

    public function statusLookup()
    {
        $dbCheck = $this->checkDbReady();
        if (! $dbCheck['ready']) {
            return view('setup_guide', ['error' => $dbCheck['message']]);
        }

        $code = strtoupper(trim((string) $this->request->getGet('code')));
        $code = ltrim($code, '#');
        if ($code !== '') {
            return redirect()->to('/status/' . $code);
        }

        $orderModel = new OrderModel();
        $latest     = $orderModel->orderBy('id', 'DESC')->first();
        if ($latest) {
            return redirect()->to('/status/' . $latest['order_code']);
        }

        return redirect()->to('/menu');
    }

    public function status(string $code)
    {
        $dbCheck = $this->checkDbReady();
        if (! $dbCheck['ready']) {
            return view('setup_guide', ['error' => $dbCheck['message']]);
        }

        $cleanCode  = strtoupper(ltrim(trim($code), '#'));
        $orderModel = new OrderModel();
        $order      = $orderModel->where('order_code', $cleanCode)->first();

        if (! $order) {
            return redirect()->to('/menu')->with('error', 'Kode pesanan #' . esc($cleanCode) . ' tidak ditemukan.');
        }

        $feedbackModel = new FeedbackModel();
        $existingFb    = $feedbackModel->where('order_code', $cleanCode)->first();
        $recentOrders  = $orderModel->orderBy('id', 'DESC')->findAll(6);
        $queueAhead    = $orderModel->whereIn('status', ['diterima', 'diracik'])
            ->where('id <', $order['id'])
            ->countAllResults();

        $etaMinutes = match ($order['status']) {
            'diterima' => 3 + ($queueAhead * 2),
            'diracik'  => 2 + ($queueAhead * 1),
            default    => 0,
        };

        return view('status', [
            'title'        => 'Layar 2 — Status #' . $cleanCode . ' & Feedback | Teazzi',
            'activeNav'    => 'status',
            'order'        => $order,
            'etaMinutes'   => $etaMinutes,
            'existingFb'   => $existingFb,
            'recentOrders' => $recentOrders,
        ]);
    }

    public function apiOrderStatus(string $code)
    {
        $cleanCode  = strtoupper(ltrim(trim($code), '#'));
        $orderModel = new OrderModel();
        $order      = $orderModel->where('order_code', $cleanCode)->first();

        if (! $order) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'message' => 'Not found']);
        }

        $queueAhead = $orderModel->whereIn('status', ['diterima', 'diracik'])
            ->where('id <', $order['id'])
            ->countAllResults();

        $etaMinutes = match ($order['status']) {
            'diterima' => 3 + ($queueAhead * 2),
            'diracik'  => 2 + ($queueAhead * 1),
            default    => 0,
        };

        return $this->response->setJSON([
            'ok'          => true,
            'order'       => $order,
            'eta_minutes' => $etaMinutes,
        ]);
    }

    public function submitFeedback()
    {
        $orderCode    = strtoupper(ltrim(trim((string) $this->request->getPost('order_code')), '#'));
        $rating       = (int) $this->request->getPost('rating');
        $issueTag     = trim((string) ($this->request->getPost('issue_tag') ?: 'Rasa pas'));
        $commentShort = trim((string) $this->request->getPost('comment_short'));

        if ($rating < 1 || $rating > 5) {
            $rating = 5;
        }

        $allowedTags = ['Rasa pas', 'Rasa terlalu pekat', 'Tunggu lama', 'Salah ukuran/es', 'Harga/info kurang jelas'];
        if (! in_array($issueTag, $allowedTags, true)) {
            $issueTag = 'Rasa pas';
        }

        $feedbackModel = new FeedbackModel();
        $existing      = $feedbackModel->where('order_code', $orderCode)->first();

        $payload = [
            'order_code'    => $orderCode !== '' ? $orderCode : 'TZ-ANON',
            'rating'        => $rating,
            'issue_tag'     => $issueTag,
            'comment_short' => mb_substr($commentShort, 0, 200),
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $feedbackModel->update($existing['id'], $payload);
        } else {
            $feedbackModel->insert($payload);
        }

        return redirect()->to('/status/' . $orderCode)
            ->with('fb_success', 'Terima kasih! Umpan balik anonim Anda telah tersimpan dan otomatis memperbarui Dashboard Pengelola.');
    }

    protected function checkDbReady(): array
    {
        try {
            $db = \Config\Database::connect();
            $db->initialize();
            if (! $db->tableExists('menu_items') || ! $db->tableExists('orders')) {
                return [
                    'ready'   => false,
                    'message' => 'Database terhubung, tetapi tabel prototipe belum dibuat. Jalankan `php spark migrate` lalu `php spark db:seed TeazziSeeder`, atau import `database/teazzi_companion.sql`.',
                ];
            }
            return ['ready' => true, 'message' => ''];
        } catch (\Throwable $e) {
            return [
                'ready'   => false,
                'message' => 'Belum dapat terhubung ke MySQL (' . $e->getMessage() . '). Pastikan MySQL pada XAMPP sudah dinyalakan dan database `teazzi_companion` tersedia.',
            ];
        }
    }
}
