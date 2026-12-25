<?php

namespace App\Models;

use CodeIgniter\Model;

class ChannelRecapModel extends Model
{
    protected $table            = 'channel_recaps';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'recap_date', 'channel', 'orders_count', 'gross_revenue',
        'commission_pct', 'commission_fee', 'promo_discount',
        'net_revenue', 'is_simulated', 'notes',
    ];
}
