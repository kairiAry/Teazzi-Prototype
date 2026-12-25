<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TeazziSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // Clear existing demo data cleanly
        $this->db->table('feedbacks')->truncate();
        $this->db->table('orders')->truncate();
        $this->db->table('channel_recaps')->truncate();
        $this->db->table('menu_items')->truncate();

        $menus = [
            [
                'slug' => 'deep-roast-oolong-milk-tea',
                'name' => 'Deep Roast Oolong Milk Tea',
                'category' => 'milk_tea',
                'taste_profile' => 'pekat',
                'taste_badge' => 'Rasa Kuat',
                'caffeine_level' => 'Sedang–Tinggi',
                'price_reg' => 38000,
                'price_lrg' => 45000,
                'description' => 'Teh oolong panggang dengan aroma karamel & karakter daun teh pekat berpadu susu creamy. Cocok bagi pencinta rasa teh autentik.',
                'is_beginner_friendly' => 0,
                'is_available' => 1,
                'sync_linktree' => 1,
                'sync_gofood' => 1,
                'sync_grabfood' => 0, // Contoh item perlu cek harga di GrabFood seperti di mockup
                'sync_shopeefood' => 1,
                'updated_at' => $now,
            ],
            [
                'slug' => 'four-seasons-oolong-pure-tea',
                'name' => 'Four Seasons Oolong Pure Tea',
                'category' => 'pure_tea',
                'taste_profile' => 'sedang',
                'taste_badge' => 'Ringan–Sedang',
                'caffeine_level' => 'Sedang',
                'price_reg' => 28000,
                'price_lrg' => 35000,
                'description' => 'Seduhan teh oolong murni tanpa susu dengan aroma floral segar dan aftertaste bersih.',
                'is_beginner_friendly' => 1,
                'is_available' => 1,
                'sync_linktree' => 1,
                'sync_gofood' => 1,
                'sync_grabfood' => 1,
                'sync_shopeefood' => 1,
                'updated_at' => $now,
            ],
            [
                'slug' => 'jasmine-green-milk-tea',
                'name' => 'Jasmine Green Milk Tea',
                'category' => 'milk_tea',
                'taste_profile' => 'ringan',
                'taste_badge' => 'Floral Lembut',
                'caffeine_level' => 'Rendah–Sedang',
                'price_reg' => 35000,
                'price_lrg' => 42000,
                'description' => 'Perpaduan teh hijau melati yang harum dan susu ringan, tidak terlalu pahit sehingga nyaman untuk pemula.',
                'is_beginner_friendly' => 1,
                'is_available' => 1,
                'sync_linktree' => 1,
                'sync_gofood' => 1,
                'sync_grabfood' => 1,
                'sync_shopeefood' => 1,
                'updated_at' => $now,
            ],
            [
                'slug' => 'honey-oolong-lemonade',
                'name' => 'Honey Oolong Lemonade',
                'category' => 'fruit_honey',
                'taste_profile' => 'ringan',
                'taste_badge' => 'Ramah Pemula',
                'caffeine_level' => 'Rendah',
                'price_reg' => 36000,
                'price_lrg' => 43000,
                'description' => 'Teh oolong segar berpadu madu dan perasan lemon. Asam-manis menyegarkan tanpa rasa pahit teh yang berat.',
                'is_beginner_friendly' => 1,
                'is_available' => 1,
                'sync_linktree' => 1,
                'sync_gofood' => 1,
                'sync_grabfood' => 1,
                'sync_shopeefood' => 1,
                'updated_at' => $now,
            ],
            [
                'slug' => 'apple-green-tea',
                'name' => 'Apple Green Tea',
                'category' => 'fruit_honey',
                'taste_profile' => 'ringan',
                'taste_badge' => 'Segar Buah',
                'caffeine_level' => 'Rendah',
                'price_reg' => 34000,
                'price_lrg' => 41000,
                'description' => 'Teh hijau melati dengan rasa apel manis segar, ringan dinikmati saat cuaca panas.',
                'is_beginner_friendly' => 1,
                'is_available' => 1,
                'sync_linktree' => 1,
                'sync_gofood' => 1,
                'sync_grabfood' => 1,
                'sync_shopeefood' => 1,
                'updated_at' => $now,
            ],
            [
                'slug' => 'tieguanyin-oolong-milk-tea',
                'name' => 'Tieguanyin Oolong Milk Tea',
                'category' => 'milk_tea',
                'taste_profile' => 'pekat',
                'taste_badge' => 'Pekat Khas',
                'caffeine_level' => 'Sedang–Tinggi',
                'price_reg' => 39000,
                'price_lrg' => 46000,
                'description' => 'Varian oolong klasik dengan aroma roasted khas dan body teh yang tegas (simulasi varian katalog).',
                'is_beginner_friendly' => 0,
                'is_available' => 1,
                'sync_linktree' => 1,
                'sync_gofood' => 1,
                'sync_grabfood' => 1,
                'sync_shopeefood' => 1,
                'updated_at' => $now,
            ],
        ];
        $this->db->table('menu_items')->insertBatch($menus);

        $orders = [
            [
                'order_code' => 'TZ-021',
                'menu_item_id' => 2,
                'menu_name' => 'Four Seasons Oolong Pure Tea',
                'size' => 'Reguler',
                'sugar_level' => '30%',
                'ice_level' => 'Normal',
                'channel' => 'walk_in',
                'price_paid' => 28000,
                'status' => 'selesai',
                'qc_size' => 1, 'qc_sugar_ice' => 1, 'qc_seal' => 1, 'qc_label' => 1,
                'created_at' => date('Y-m-d H:i:s', strtotime('-38 minutes')),
                'prepped_at' => date('Y-m-d H:i:s', strtotime('-36 minutes')),
                'ready_at' => date('Y-m-d H:i:s', strtotime('-34 minutes')),
            ],
            [
                'order_code' => 'TZ-022',
                'menu_item_id' => 4,
                'menu_name' => 'Honey Oolong Lemonade',
                'size' => 'Large',
                'sugar_level' => '50%',
                'ice_level' => 'Less Ice',
                'channel' => 'gofood',
                'price_paid' => 43000,
                'status' => 'selesai',
                'qc_size' => 1, 'qc_sugar_ice' => 1, 'qc_seal' => 1, 'qc_label' => 1,
                'created_at' => date('Y-m-d H:i:s', strtotime('-24 minutes')),
                'prepped_at' => date('Y-m-d H:i:s', strtotime('-21 minutes')),
                'ready_at' => date('Y-m-d H:i:s', strtotime('-19 minutes')),
            ],
            [
                'order_code' => 'TZ-023',
                'menu_item_id' => 3,
                'menu_name' => 'Jasmine Green Milk Tea',
                'size' => 'Reguler',
                'sugar_level' => '50%',
                'ice_level' => 'Less Ice',
                'channel' => 'walk_in',
                'price_paid' => 35000,
                'status' => 'siap',
                'qc_size' => 1, 'qc_sugar_ice' => 1, 'qc_seal' => 1, 'qc_label' => 1,
                'created_at' => date('Y-m-d H:i:s', strtotime('-11 minutes')),
                'prepped_at' => date('Y-m-d H:i:s', strtotime('-9 minutes')),
                'ready_at' => date('Y-m-d H:i:s', strtotime('-7 minutes')),
            ],
            [
                'order_code' => 'TZ-024',
                'menu_item_id' => 1,
                'menu_name' => 'Deep Roast Oolong Milk Tea',
                'size' => 'Large',
                'sugar_level' => '50%',
                'ice_level' => 'Less Ice',
                'channel' => 'walk_in',
                'price_paid' => 45000,
                'status' => 'diracik',
                'qc_size' => 1, 'qc_sugar_ice' => 1, 'qc_seal' => 0, 'qc_label' => 0,
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 minutes')),
                'prepped_at' => date('Y-m-d H:i:s', strtotime('-1 minute')),
                'ready_at' => null,
            ],
            [
                'order_code' => 'TZ-025',
                'menu_item_id' => 5,
                'menu_name' => 'Apple Green Tea',
                'size' => 'Reguler',
                'sugar_level' => '100%',
                'ice_level' => 'Normal',
                'channel' => 'grabfood',
                'price_paid' => 34000,
                'status' => 'diterima',
                'qc_size' => 0, 'qc_sugar_ice' => 0, 'qc_seal' => 0, 'qc_label' => 0,
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 minute')),
                'prepped_at' => null,
                'ready_at' => null,
            ],
        ];
        $this->db->table('orders')->insertBatch($orders);

        // Feedback simulasi awal (sesuai ilustrasi Layar 3 di laporan)
        $feedbacks = [
            ['order_code' => 'TZ-011', 'rating' => 5, 'issue_tag' => 'Rasa pas', 'comment_short' => 'Panduan tingkat kepekatan teh sangat membantu memilih.', 'created_at' => date('Y-m-d H:i:s', strtotime('-3 hours'))],
            ['order_code' => 'TZ-012', 'rating' => 4, 'issue_tag' => 'Rasa terlalu pekat', 'comment_short' => 'Untuk pemula varian deep roast terasa cukup pekat.', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))],
            ['order_code' => 'TZ-013', 'rating' => 3, 'issue_tag' => 'Tunggu lama', 'comment_short' => 'Antrean akhir pekan agak padat tapi pelacak membantu.', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))],
            ['order_code' => 'TZ-014', 'rating' => 4, 'issue_tag' => 'Rasa terlalu pekat', 'comment_short' => 'Mungkin lebih cocok tambah label rekomendasi pemula.', 'created_at' => date('Y-m-d H:i:s', strtotime('-95 minutes'))],
            ['order_code' => 'TZ-015', 'rating' => 5, 'issue_tag' => 'Rasa pas', 'comment_short' => 'Honey Oolong Lemonade segar sekali.', 'created_at' => date('Y-m-d H:i:s', strtotime('-80 minutes'))],
            ['order_code' => 'TZ-016', 'rating' => 4, 'issue_tag' => 'Salah ukuran/es', 'comment_short' => 'Es sedikit kebanyakan dibanding request, tapi cepat diganti.', 'created_at' => date('Y-m-d H:i:s', strtotime('-60 minutes'))],
            ['order_code' => 'TZ-017', 'rating' => 5, 'issue_tag' => 'Rasa pas', 'comment_short' => 'Status di HP jelas, tidak takut kelewatan panggilan.', 'created_at' => date('Y-m-d H:i:s', strtotime('-45 minutes'))],
            ['order_code' => 'TZ-021', 'rating' => 5, 'issue_tag' => 'Rasa pas', 'comment_short' => 'Four Seasons Oolong pas dengan 30% gula.', 'created_at' => date('Y-m-d H:i:s', strtotime('-30 minutes'))],
        ];
        $this->db->table('feedbacks')->insertBatch($feedbacks);

        // Rekap simulasi 4 kanal (selaras dengan ilustrasi grafik Layar 3 di laporan)
        $today = date('Y-m-d');
        $recaps = [
            [
                'recap_date' => $today,
                'channel' => 'walk_in',
                'orders_count' => 210,
                'gross_revenue' => 8500000,
                'commission_pct' => 2.35,
                'commission_fee' => 200000, // mis. MDR QRIS/promo lokal simulasi
                'promo_discount' => 0,
                'net_revenue' => 8300000,
                'is_simulated' => 1,
                'notes' => 'Simulasi rekap POS Runchise (walk-in outlet).',
            ],
            [
                'recap_date' => $today,
                'channel' => 'gofood',
                'orders_count' => 92,
                'gross_revenue' => 4200000,
                'commission_pct' => 20.00,
                'commission_fee' => 840000,
                'promo_discount' => 260000,
                'net_revenue' => 3100000,
                'is_simulated' => 1,
                'notes' => 'Simulasi rekap portal GoFood (termasuk estimasi komisi).',
            ],
            [
                'recap_date' => $today,
                'channel' => 'grabfood',
                'orders_count' => 70,
                'gross_revenue' => 3400000,
                'commission_pct' => 20.00,
                'commission_fee' => 680000,
                'promo_discount' => 220000,
                'net_revenue' => 2500000,
                'is_simulated' => 1,
                'notes' => 'Simulasi rekap portal GrabFood.',
            ],
            [
                'recap_date' => $today,
                'channel' => 'shopeefood',
                'orders_count' => 48,
                'gross_revenue' => 2800000,
                'commission_pct' => 21.43,
                'commission_fee' => 600000,
                'promo_discount' => 200000,
                'net_revenue' => 2000000,
                'is_simulated' => 1,
                'notes' => 'Simulasi rekap portal ShopeeFood.',
            ],
        ];
        $this->db->table('channel_recaps')->insertBatch($recaps);
    }
}
