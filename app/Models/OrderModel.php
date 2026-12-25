<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'order_code', 'menu_item_id', 'menu_name', 'size',
        'sugar_level', 'ice_level', 'channel', 'price_paid',
        'status', 'qc_size', 'qc_sugar_ice', 'qc_seal', 'qc_label',
        'created_at', 'prepped_at', 'ready_at',
    ];

    public function generateNextCode(): string
    {
        $last = $this->orderBy('id', 'DESC')->first();
        if (! $last || empty($last['order_code'])) {
            return 'TZ-026';
        }
        if (preg_match('/(\d+)$/', $last['order_code'], $m)) {
            $next = (int) $m[1] + 1;
            return sprintf('TZ-%03d', $next);
        }
        return 'TZ-' . str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
    }

    public function activeQueueCount(): int
    {
        return $this->whereIn('status', ['diterima', 'diracik'])->countAllResults();
    }
}
