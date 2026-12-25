<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTeazziTables extends Migration
{
    public function up(): void
    {
        // 1. Katalog Master Menu (sinkron lintas kanal)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 80, 'unique' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'category' => ['type' => 'ENUM', 'constraint' => ['pure_tea', 'milk_tea', 'fruit_honey'], 'default' => 'milk_tea'],
            'taste_profile' => ['type' => 'ENUM', 'constraint' => ['ringan', 'sedang', 'pekat'], 'default' => 'sedang'],
            'taste_badge' => ['type' => 'VARCHAR', 'constraint' => 50],
            'caffeine_level' => ['type' => 'VARCHAR', 'constraint' => 40],
            'price_reg' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'price_lrg' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'is_beginner_friendly' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_available' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sync_linktree' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sync_gofood' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sync_grabfood' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sync_shopeefood' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('menu_items', true);

        // 2. Pesanan Anonim (kode #TZ-XXX tanpa PII)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_code' => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'menu_item_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'menu_name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'size' => ['type' => 'ENUM', 'constraint' => ['Reguler', 'Large'], 'default' => 'Reguler'],
            'sugar_level' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => '50%'],
            'ice_level' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Less Ice'],
            'channel' => ['type' => 'ENUM', 'constraint' => ['walk_in', 'gofood', 'grabfood', 'shopeefood'], 'default' => 'walk_in'],
            'price_paid' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'status' => ['type' => 'ENUM', 'constraint' => ['diterima', 'diracik', 'siap', 'selesai'], 'default' => 'diterima'],
            'qc_size' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'qc_sugar_ice' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'qc_seal' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'qc_label' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'prepped_at' => ['type' => 'DATETIME', 'null' => true],
            'ready_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('status');
        $this->forge->createTable('orders', true);

        // 3. Umpan Balik 1-Ketuk Anonim
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_code' => ['type' => 'VARCHAR', 'constraint' => 20],
            'rating' => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true],
            'issue_tag' => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Rasa pas'],
            'comment_short' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('feedbacks', true);

        // 4. Rekap Kanal & Simulasi Komisi Harian/Mingguan
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'recap_date' => ['type' => 'DATE'],
            'channel' => ['type' => 'ENUM', 'constraint' => ['walk_in', 'gofood', 'grabfood', 'shopeefood']],
            'orders_count' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'gross_revenue' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'commission_pct' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0.00],
            'commission_fee' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'promo_discount' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'net_revenue' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'is_simulated' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'notes' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('channel_recaps', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('channel_recaps', true);
        $this->forge->dropTable('feedbacks', true);
        $this->forge->dropTable('orders', true);
        $this->forge->dropTable('menu_items', true);
    }
}
