<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuItemModel extends Model
{
    protected $table            = 'menu_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'slug', 'name', 'category', 'taste_profile', 'taste_badge',
        'caffeine_level', 'price_reg', 'price_lrg', 'description',
        'is_beginner_friendly', 'is_available', 'sync_linktree',
        'sync_gofood', 'sync_grabfood', 'sync_shopeefood', 'updated_at',
    ];
}
