<?php

namespace App\Controllers;

use App\Models\MenuItemModel;
use App\Models\OrderModel;

class Barista extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index()
    {
        try {
            $db = \Config\Database::connect();
            $db->initialize();
            if (! $db->tableExists('orders')) {
                return view('setup_guide', ['error' => 'Tabel orders belum ada. Jalankan migrasi & seeder terlebih dahulu.']);
            }
        } catch (\Throwable $e) {
            return view('setup_guide', ['error' => 'MySQL belum aktif: ' . $e->getMessage()]);
        }

        $orderModel = new OrderModel();
        $menuModel  = new MenuItemModel();

        $activeOrders = $orderModel->whereIn('status', ['diterima', 'diracik', 'siap'])
            ->orderBy("FIELD(status, 'diterima', 'diracik', 'siap')", '', false)
            ->orderBy('id', 'ASC')
            ->findAll();

        $doneOrders = $orderModel->where('status', 'selesai')
            ->orderBy('id', 'DESC')
            ->findAll(6);

        $menus = $menuModel->where('is_available', 1)->findAll();

        return view('barista', [
            'title'        => 'Panel Kasir & Barista (QC 4 Poin) | Teazzi Companion',
            'activeNav'    => 'barista',
            'activeOrders' => $activeOrders,
            'doneOrders'   => $doneOrders,
            'menus'        => $menus,
        ]);
    }

    public function updateStatus(string $code)
    {
        $cleanCode  = strtoupper(ltrim(trim($code), '#'));
        $orderModel = new OrderModel();
        $order      = $orderModel->where('order_code', $cleanCode)->first();

        if (! $order) {
            return redirect()->to('/barista')->with('error', 'Pesanan #' . esc($cleanCode) . ' tidak ditemukan.');
        }

        $newStatus  = (string) $this->request->getPost('status');
        $qcSize     = $this->request->getPost('qc_size') ? 1 : 0;
        $qcSugarIce = $this->request->getPost('qc_sugar_ice') ? 1 : 0;
        $qcSeal     = $this->request->getPost('qc_seal') ? 1 : 0;
        $qcLabel    = $this->request->getPost('qc_label') ? 1 : 0;

        if (! in_array($newStatus, ['diterima', 'diracik', 'siap', 'selesai'], true)) {
            $newStatus = $order['status'];
        }

        // Validasi QC 4 poin wajib dicentang sebelum status berubah menjadi 'siap'
        if ($newStatus === 'siap' && ($qcSize + $qcSugarIce + $qcSeal + $qcLabel) < 4) {
            return redirect()->to('/barista')->with(
                'error',
                'Pesanan #' . $cleanCode . ' belum boleh ditandai SIAP! Lengkapi seluruh 4 poin Checklist QC Barista terlebih dahulu.'
            );
        }

        $updateData = [
            'status'       => $newStatus,
            'qc_size'      => $qcSize,
            'qc_sugar_ice' => $qcSugarIce,
            'qc_seal'      => $qcSeal,
            'qc_label'     => $qcLabel,
        ];

        $now = date('Y-m-d H:i:s');
        if ($newStatus === 'diracik' && empty($order['prepped_at'])) {
            $updateData['prepped_at'] = $now;
        }
        if ($newStatus === 'siap') {
            if (empty($order['prepped_at'])) {
                $updateData['prepped_at'] = $now;
            }
            if (empty($order['ready_at'])) {
                $updateData['ready_at'] = $now;
            }
        }
        if ($newStatus === 'selesai' && empty($order['ready_at'])) {
            $updateData['ready_at'] = $now;
        }

        $orderModel->update($order['id'], $updateData);

        return redirect()->to('/barista')
            ->with('success', 'Status pesanan #' . $cleanCode . ' diperbarui menjadi "' . strtoupper($newStatus) . '".');
    }

    public function createQuickOrder()
    {
        $menuId  = (int) $this->request->getPost('menu_item_id');
        $channel = (string) ($this->request->getPost('channel') ?: 'walk_in');
        $size    = (string) ($this->request->getPost('size') ?: 'Reguler');
        $sugar   = (string) ($this->request->getPost('sugar_level') ?: '50%');
        $ice     = (string) ($this->request->getPost('ice_level') ?: 'Less Ice');

        $menuModel = new MenuItemModel();
        $menu      = $menuModel->find($menuId);
        if (! $menu) {
            return redirect()->to('/barista')->with('error', 'Menu tidak valid.');
        }

        $orderModel = new OrderModel();
        $code       = $orderModel->generateNextCode();
        $price      = $size === 'Large' ? (int) $menu['price_lrg'] : (int) $menu['price_reg'];

        $orderModel->insert([
            'order_code'   => $code,
            'menu_item_id' => $menu['id'],
            'menu_name'    => $menu['name'],
            'size'         => $size === 'Large' ? 'Large' : 'Reguler',
            'sugar_level'  => $sugar,
            'ice_level'    => $ice,
            'channel'      => in_array($channel, ['walk_in', 'gofood', 'grabfood', 'shopeefood'], true) ? $channel : 'walk_in',
            'price_paid'   => $price,
            'status'       => 'diterima',
            'created_at'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/barista')->with('success', 'Order cepat #' . $code . ' (' . $channel . ') ditambahkan ke antrean.');
    }

    public function apiQueue()
    {
        $orderModel = new OrderModel();
        $active     = $orderModel->whereIn('status', ['diterima', 'diracik', 'siap'])
            ->orderBy('id', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'ok'     => true,
            'count'  => count($active),
            'orders' => $active,
        ]);
    }
}
