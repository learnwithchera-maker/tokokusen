<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\FinancialTransaction;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\Product;
use App\Models\ShopSetting;
use App\Models\StandardSize;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\WoodType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with realistic data for PD. Nur Jaya.
     */
    public function run(): void
    {
        $this->ensureSampleStorageAssets();

        ShopSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'shop_name' => 'PD. Nur Jaya',
                'whatsapp_number' => '0812-3456-7890',
                'address' => 'Jl. Raya Pagaden No. 45, Subang, Jawa Barat',
                'bank_name' => 'Bank BRI',
                'bank_account_number' => '0123-01-004567-53-9',
                'bank_account_holder' => 'PD. Nur Jaya Kusen',
                'default_dp_percentage' => 50,
                'normal_lead_days' => 5,
                'rush_threshold_days' => 3,
            ]
        );

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@nurjaya.test'],
            [
                'name' => 'Pengelola PD. Nur Jaya',
                'phone' => '0812-3456-7890',
                'role' => 'admin',
                'address' => 'Bengkel PD. Nur Jaya, Subang',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $nasyid = User::query()->updateOrCreate(
            ['email' => 'nasyid@nurjaya.test'],
            [
                'name' => 'Nasyid',
                'phone' => '0812-3456-7890',
                'role' => 'pelanggan',
                'address' => 'Subang, Jawa Barat',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $budi = User::query()->updateOrCreate(
            ['email' => 'budi@nurjaya.test'],
            [
                'name' => 'Budi Santoso',
                'phone' => '0813-9876-5432',
                'role' => 'pelanggan',
                'address' => 'Karawang, Jawa Barat',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $siti = User::query()->updateOrCreate(
            ['email' => 'siti@nurjaya.test'],
            [
                'name' => 'Siti Aminah',
                'phone' => '0857-2233-4455',
                'role' => 'pelanggan',
                'address' => 'Purwakarta, Jawa Barat',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $agus = User::query()->updateOrCreate(
            ['email' => 'agus@nurjaya.test'],
            [
                'name' => 'Agus Salim',
                'phone' => '0821-4455-6677',
                'role' => 'pelanggan',
                'address' => 'Indramayu, Jawa Barat',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $rina = User::query()->updateOrCreate(
            ['email' => 'rina@nurjaya.test'],
            [
                'name' => 'Rina Marlina',
                'phone' => '0819-8877-6655',
                'role' => 'pelanggan',
                'address' => 'Subang Kota, Jawa Barat',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $catPintu = Category::query()->updateOrCreate(
            ['slug' => 'pintu'],
            [
                'name' => 'Pintu',
                'description' => 'Kusen pintu utama, pintu kamar, dan pintu ukir berbahan kayu pilihan.',
                'is_active' => true,
            ]
        );

        $catJendela = Category::query()->updateOrCreate(
            ['slug' => 'jendela'],
            [
                'name' => 'Jendela',
                'description' => 'Kusen jendela daun tunggal maupun ganda untuk hunian klasik hingga modern.',
                'is_active' => true,
            ]
        );

        $catVentilasi = Category::query()->updateOrCreate(
            ['slug' => 'ventilasi-boven'],
            [
                'name' => 'Ventilasi & Boven',
                'description' => 'Kusen lubang angin dan bovenlight untuk sirkulasi ruangan.',
                'is_active' => true,
            ]
        );

        $jati = WoodType::query()->updateOrCreate(
            ['slug' => 'jati'],
            [
                'name' => 'Jati',
                'price_per_m2' => 450000,
                'color_hex' => '#A36A2E',
                'description' => 'Kayu jati tua tahan rayap dengan serat alami premium.',
                'is_active' => true,
            ]
        );

        $mahoni = WoodType::query()->updateOrCreate(
            ['slug' => 'mahoni'],
            [
                'name' => 'Mahoni',
                'price_per_m2' => 380000,
                'color_hex' => '#794225',
                'description' => 'Kayu mahoni halus cocok untuk finishing cat duco maupun natural.',
                'is_active' => true,
            ]
        );

        $meranti = WoodType::query()->updateOrCreate(
            ['slug' => 'meranti'],
            [
                'name' => 'Meranti',
                'price_per_m2' => 300000,
                'color_hex' => '#B77F4B',
                'description' => 'Kayu meranti merah ekonomis dan kokoh untuk berbagai kusen.',
                'is_active' => true,
            ]
        );

        $kamper = WoodType::query()->updateOrCreate(
            ['slug' => 'kamper'],
            [
                'name' => 'Kamper',
                'price_per_m2' => 280000,
                'color_hex' => '#CBA46E',
                'description' => 'Kayu kamper dengan aroma khas dan tekstur padat.',
                'is_active' => false,
            ]
        );

        $pintuMinimalis = Product::query()->updateOrCreate(
            ['slug' => 'kusen-pintu-minimalis'],
            [
                'category_id' => $catPintu->id,
                'wood_type_id' => $jati->id,
                'name' => 'Kusen Pintu Minimalis',
                'description' => 'Desain kusen pintu garis bersih berbahan kayu jati pilihan.',
                'image_path' => 'products/kusen-pintu-minimalis.png',
                'default_height_cm' => 210,
                'default_width_cm' => 90,
                'stock' => 12,
                'min_stock_threshold' => 5,
                'is_active' => true,
            ]
        );

        $jendelaKlasik = Product::query()->updateOrCreate(
            ['slug' => 'kusen-jendela-klasik'],
            [
                'category_id' => $catJendela->id,
                'wood_type_id' => $mahoni->id,
                'name' => 'Kusen Jendela Klasik',
                'description' => 'Kusen jendela dua daun gaya klasik dengan profil kayu mahoni rapi.',
                'image_path' => 'products/kusen-jendela-klasik.png',
                'default_height_cm' => 150,
                'default_width_cm' => 120,
                'stock' => 9,
                'min_stock_threshold' => 5,
                'is_active' => true,
            ]
        );

        $pintuUkir = Product::query()->updateOrCreate(
            ['slug' => 'kusen-pintu-ukir'],
            [
                'category_id' => $catPintu->id,
                'wood_type_id' => $jati->id,
                'name' => 'Kusen Pintu Ukir',
                'description' => 'Kusen pintu kayu jati dengan aksen ukiran tradisional elegan.',
                'image_path' => 'products/kusen-pintu-ukir.png',
                'default_height_cm' => 220,
                'default_width_cm' => 100,
                'stock' => 3,
                'min_stock_threshold' => 5,
                'is_active' => true,
            ]
        );

        Product::query()->updateOrCreate(
            ['slug' => 'kusen-jendela-modern'],
            [
                'category_id' => $catJendela->id,
                'wood_type_id' => $meranti->id,
                'name' => 'Kusen Jendela Modern',
                'description' => 'Kusen jendela ramping bernuansa modern menggunakan kayu meranti.',
                'image_path' => 'products/kusen-jendela-modern.png',
                'default_height_cm' => 160,
                'default_width_cm' => 100,
                'stock' => 0,
                'min_stock_threshold' => 5,
                'is_active' => true,
            ]
        );

        $standardSizes = [
            ['name' => 'Pintu Utama Standar', 'category_id' => $catPintu->id, 'height_cm' => 210, 'width_cm' => 90, 'notes' => 'Ukuran ideal pintu depan rumah'],
            ['name' => 'Pintu Kamar Tidur', 'category_id' => $catPintu->id, 'height_cm' => 200, 'width_cm' => 80, 'notes' => 'Cocok untuk kamar tidur & ruang dalam'],
            ['name' => 'Jendela 2 Daun Klasik', 'category_id' => $catJendela->id, 'height_cm' => 150, 'width_cm' => 120, 'notes' => 'Jendela ruang tamu dua bukaan'],
            ['name' => 'Jendela 1 Daun Minimalis', 'category_id' => $catJendela->id, 'height_cm' => 150, 'width_cm' => 60, 'notes' => 'Jendela kamar tidur tunggal'],
            ['name' => 'Ventilasi / Bovenlight', 'category_id' => $catVentilasi->id, 'height_cm' => 40, 'width_cm' => 80, 'notes' => 'Kusen angin kamar mandi atau dapur'],
        ];

        foreach ($standardSizes as $size) {
            StandardSize::query()->updateOrCreate(
                ['name' => $size['name']],
                $size + ['is_active' => true]
            );
        }

        // Order 1: KSN-261115-7K3MP (Nasyid - Menunggu Konfirmasi)
        $order1 = Order::query()->updateOrCreate(
            ['order_code' => 'KSN-261115-7K3MP'],
            [
                'user_id' => $nasyid->id,
                'customer_name' => 'Nasyid',
                'customer_whatsapp' => '0812-3456-7890',
                'design_source' => 'template',
                'product_id' => $pintuMinimalis->id,
                'wood_type_id' => $jati->id,
                'height_cm' => 210,
                'width_cm' => 90,
                'area_m2' => 1.89,
                'quantity' => 2,
                'price_per_m2_snapshot' => 450000,
                'total_price' => 1701000,
                'dp_amount' => 850500,
                'deadline_date' => now()->addDays(7)->toDateString(),
                'is_rush_order' => false,
                'status' => Order::STATUS_MENUNGGU_KONFIRMASI,
                'stock_deducted' => false,
            ]
        );
        $this->seedLogs($order1, [
            ['status' => Order::STATUS_MENUNGGU_KONFIRMASI, 'title' => 'Pesanan Diterima Sistem', 'description' => 'Menunggu konfirmasi ketersediaan dan jadwal pengerjaan oleh admin PD. Nur Jaya.', 'changed_by' => $nasyid->id],
        ]);

        // Order 2: KSN-261112-H4WQ8 (Budi Santoso - Verifikasi DP + Rush Order)
        $order2 = Order::query()->updateOrCreate(
            ['order_code' => 'KSN-261112-H4WQ8'],
            [
                'user_id' => $budi->id,
                'customer_name' => 'Budi Santoso',
                'customer_whatsapp' => '0813-9876-5432',
                'design_source' => 'custom',
                'product_id' => null,
                'custom_design_path' => 'products/kusen-pintu-minimalis.png',
                'wood_type_id' => $mahoni->id,
                'height_cm' => 200,
                'width_cm' => 85,
                'area_m2' => 1.70,
                'quantity' => 3,
                'price_per_m2_snapshot' => 380000,
                'total_price' => 1938000,
                'dp_amount' => 969000,
                'deadline_date' => now()->addDays(2)->toDateString(),
                'is_rush_order' => true,
                'customer_notes' => 'Mohon dipercepat karena rumah segera dipasang plafon (deadline 2 hari).',
                'status' => Order::STATUS_VERIFIKASI_DP,
                'dp_proof_path' => 'dp-proofs/sample-dp-budi.png',
                'dp_paid_amount' => 969000,
                'dp_uploaded_at' => now()->subHours(3),
                'confirmed_at' => now()->subHours(6),
                'stock_deducted' => false,
            ]
        );
        $this->seedLogs($order2, [
            ['status' => Order::STATUS_MENUNGGU_KONFIRMASI, 'title' => 'Pesanan Custom Masuk', 'description' => 'Pelanggan mengunggah desain sendiri dengan tenggat kilat (2 hari).', 'changed_by' => $budi->id],
            ['status' => Order::STATUS_MENUNGGU_DP, 'title' => 'Pesanan Dikonfirmasi Toko', 'description' => 'Admin menyetujui pengerjaan kilat dengan dukungan tenaga borongan.', 'changed_by' => $admin->id],
            ['status' => Order::STATUS_VERIFIKASI_DP, 'title' => 'Bukti Transfer DP Diunggah', 'description' => 'Bukti DP 50% (Rp 969.000) menunggu pengecekan admin.', 'changed_by' => $budi->id],
        ]);

        // Order 3: KSN-261110-M2PCD (Siti Aminah - Dikerjakan)
        $order3 = Order::query()->updateOrCreate(
            ['order_code' => 'KSN-261110-M2PCD'],
            [
                'user_id' => $siti->id,
                'customer_name' => 'Siti Aminah',
                'customer_whatsapp' => '0857-2233-4455',
                'design_source' => 'template',
                'product_id' => $jendelaKlasik->id,
                'wood_type_id' => $mahoni->id,
                'height_cm' => 150,
                'width_cm' => 120,
                'area_m2' => 1.80,
                'quantity' => 4,
                'price_per_m2_snapshot' => 380000,
                'total_price' => 2736000,
                'dp_amount' => 1368000,
                'deadline_date' => now()->addDays(4)->toDateString(),
                'is_rush_order' => false,
                'worker_note' => 'Ditangani Pak Ujang & tim bengkel',
                'status' => Order::STATUS_DIKERJAKAN,
                'dp_proof_path' => 'dp-proofs/sample-dp-budi.png',
                'dp_paid_amount' => 1368000,
                'dp_uploaded_at' => now()->subDays(2),
                'dp_verified_at' => now()->subDays(2),
                'confirmed_at' => now()->subDays(3),
                'stock_deducted' => true,
            ]
        );
        $this->seedLogs($order3, [
            ['status' => Order::STATUS_MENUNGGU_DP, 'title' => 'Pesanan Dikonfirmasi Toko', 'description' => 'Notifikasi penerimaan terkirim ke WhatsApp pelanggan.', 'changed_by' => $admin->id],
            ['status' => Order::STATUS_VERIFIKASI_DP, 'title' => 'Pembayaran DP Terverifikasi', 'description' => 'DP 50% (Rp 1.368.000) diterima.', 'changed_by' => $admin->id],
            ['status' => Order::STATUS_DIKERJAKAN, 'title' => 'Proses Pemotongan & Perakitan Kayu', 'description' => 'Sedang dikerjakan oleh tim bengkel PD. Nur Jaya.', 'changed_by' => $admin->id],
        ]);

        // Order 4: KSN-261108-Q7ZNA (Agus Salim - Finishing)
        $order4 = Order::query()->updateOrCreate(
            ['order_code' => 'KSN-261108-Q7ZNA'],
            [
                'user_id' => $agus->id,
                'customer_name' => 'Agus Salim',
                'customer_whatsapp' => '0821-4455-6677',
                'design_source' => 'template',
                'product_id' => $pintuMinimalis->id,
                'wood_type_id' => $jati->id,
                'height_cm' => 210,
                'width_cm' => 90,
                'area_m2' => 1.89,
                'quantity' => 1,
                'price_per_m2_snapshot' => 450000,
                'total_price' => 850500,
                'dp_amount' => 425250,
                'deadline_date' => now()->addDays(2)->toDateString(),
                'is_rush_order' => true,
                'worker_note' => 'Pengamplasan & pelitur tahap akhir',
                'status' => Order::STATUS_FINISHING,
                'dp_proof_path' => 'dp-proofs/sample-dp-budi.png',
                'dp_paid_amount' => 425250,
                'dp_uploaded_at' => now()->subDays(3),
                'dp_verified_at' => now()->subDays(3),
                'confirmed_at' => now()->subDays(4),
                'stock_deducted' => true,
            ]
        );
        $this->seedLogs($order4, [
            ['status' => Order::STATUS_MENUNGGU_DP, 'title' => 'Pesanan Dikonfirmasi Toko', 'description' => 'Pesanan diterima dan stok template dikurangi.', 'changed_by' => $admin->id],
            ['status' => Order::STATUS_DIKERJAKAN, 'title' => 'Proses Pemotongan & Perakitan Kayu', 'description' => 'DP Rp 425.250 terverifikasi, masuk tahap perakitan.', 'changed_by' => $admin->id],
            ['status' => Order::STATUS_FINISHING, 'title' => 'Tahap Finishing & Penghalusan', 'description' => 'Pengamplasan halus dan pelapisan pelindung kayu.', 'changed_by' => $admin->id],
        ]);

        // Order 5: KSN-261105-T5XEW (Rina Marlina - Siap Kirim)
        $order5 = Order::query()->updateOrCreate(
            ['order_code' => 'KSN-261105-T5XEW'],
            [
                'user_id' => $rina->id,
                'customer_name' => 'Rina Marlina',
                'customer_whatsapp' => '0819-8877-6655',
                'design_source' => 'template',
                'product_id' => $pintuUkir->id,
                'wood_type_id' => $jati->id,
                'height_cm' => 220,
                'width_cm' => 100,
                'area_m2' => 2.20,
                'quantity' => 1,
                'price_per_m2_snapshot' => 450000,
                'total_price' => 990000,
                'dp_amount' => 495000,
                'deadline_date' => now()->addDay()->toDateString(),
                'is_rush_order' => false,
                'status' => Order::STATUS_SIAP_KIRIM,
                'dp_proof_path' => 'dp-proofs/sample-dp-budi.png',
                'dp_paid_amount' => 495000,
                'dp_uploaded_at' => now()->subDays(5),
                'dp_verified_at' => now()->subDays(5),
                'confirmed_at' => now()->subDays(6),
                'stock_deducted' => true,
            ]
        );
        $this->seedLogs($order5, [
            ['status' => Order::STATUS_MENUNGGU_DP, 'title' => 'Pesanan Dikonfirmasi Toko', 'description' => 'Pesanan dikonfirmasi admin.', 'changed_by' => $admin->id],
            ['status' => Order::STATUS_DIKERJAKAN, 'title' => 'Pembayaran DP Terverifikasi', 'description' => 'DP Rp 495.000 terverifikasi.', 'changed_by' => $admin->id],
            ['status' => Order::STATUS_SIAP_KIRIM, 'title' => 'Finishing & Siap Kirim', 'description' => 'Kusen telah selesai dikerjakan dan siap diambil atau dikirim.', 'changed_by' => $admin->id],
        ]);

        // Order 6: KSN-261101-B9X2T (Nasyid - Selesai)
        $order6 = Order::query()->updateOrCreate(
            ['order_code' => 'KSN-261101-B9X2T'],
            [
                'user_id' => $nasyid->id,
                'customer_name' => 'Nasyid',
                'customer_whatsapp' => '0812-3456-7890',
                'design_source' => 'template',
                'product_id' => $pintuUkir->id,
                'wood_type_id' => $jati->id,
                'height_cm' => 220,
                'width_cm' => 100,
                'area_m2' => 2.20,
                'quantity' => 1,
                'price_per_m2_snapshot' => 450000,
                'total_price' => 990000,
                'dp_amount' => 495000,
                'deadline_date' => now()->subDays(2)->toDateString(),
                'is_rush_order' => false,
                'status' => Order::STATUS_SELESAI,
                'dp_proof_path' => 'dp-proofs/sample-dp-budi.png',
                'dp_paid_amount' => 495000,
                'dp_uploaded_at' => now()->subDays(8),
                'dp_verified_at' => now()->subDays(8),
                'confirmed_at' => now()->subDays(9),
                'completed_at' => now()->subDays(2),
                'stock_deducted' => true,
            ]
        );
        $this->seedLogs($order6, [
            ['status' => Order::STATUS_MENUNGGU_DP, 'title' => 'Pesanan Dikonfirmasi Toko', 'description' => 'Pesanan diterima dan dikonfirmasi.', 'changed_by' => $admin->id],
            ['status' => Order::STATUS_DIKERJAKAN, 'title' => 'Pembayaran DP Terverifikasi', 'description' => 'DP Rp 495.000 diterima.', 'changed_by' => $admin->id],
            ['status' => Order::STATUS_SELESAI, 'title' => 'Lunas & Diterima Pelanggan', 'description' => 'Pesanan selesai dan pelunasan diterima.', 'changed_by' => $admin->id],
        ]);

        // Seed Financial Transactions
        $transactions = [
            [
                'transaction_code' => 'KEU-261101-DP001',
                'order_id' => $order6->id,
                'type' => 'pemasukan',
                'category' => 'DP Pesanan',
                'description' => 'DP 50% Pesanan KSN-261101-B9X2T (Nasyid)',
                'amount' => 495000,
                'transaction_date' => now()->subDays(8)->toDateString(),
                'payment_method' => 'transfer',
                'created_by' => $admin->id,
            ],
            [
                'transaction_code' => 'KEU-261105-LN002',
                'order_id' => $order6->id,
                'type' => 'pemasukan',
                'category' => 'Pelunasan Pesanan',
                'description' => 'Pelunasan Pesanan KSN-261101-B9X2T (Nasyid)',
                'amount' => 495000,
                'transaction_date' => now()->subDays(2)->toDateString(),
                'payment_method' => 'tunai',
                'created_by' => $admin->id,
            ],
            [
                'transaction_code' => 'KEU-261106-DP003',
                'order_id' => $order5->id,
                'type' => 'pemasukan',
                'category' => 'DP Pesanan',
                'description' => 'DP 50% Pesanan KSN-261105-T5XEW (Rina Marlina)',
                'amount' => 495000,
                'transaction_date' => now()->subDays(5)->toDateString(),
                'payment_method' => 'transfer',
                'created_by' => $admin->id,
            ],
            [
                'transaction_code' => 'KEU-261108-DP004',
                'order_id' => $order4->id,
                'type' => 'pemasukan',
                'category' => 'DP Pesanan',
                'description' => 'DP 50% Pesanan KSN-261108-Q7ZNA (Agus Salim)',
                'amount' => 425250,
                'transaction_date' => now()->subDays(3)->toDateString(),
                'payment_method' => 'transfer',
                'created_by' => $admin->id,
            ],
            [
                'transaction_code' => 'KEU-261110-DP005',
                'order_id' => $order3->id,
                'type' => 'pemasukan',
                'category' => 'DP Pesanan',
                'description' => 'DP 50% Pesanan KSN-261110-M2PCD (Siti Aminah)',
                'amount' => 1368000,
                'transaction_date' => now()->subDays(2)->toDateString(),
                'payment_method' => 'transfer',
                'created_by' => $admin->id,
            ],
            [
                'transaction_code' => 'KEU-261103-BK001',
                'order_id' => null,
                'type' => 'pengeluaran',
                'category' => 'Bahan Baku Kayu',
                'description' => 'Pembelian balok kayu jati & mahoni stok bengkel',
                'amount' => 1250000,
                'transaction_date' => now()->subDays(6)->toDateString(),
                'payment_method' => 'tunai',
                'created_by' => $admin->id,
            ],
            [
                'transaction_code' => 'KEU-261109-BR002',
                'order_id' => null,
                'type' => 'pengeluaran',
                'category' => 'Upah Pekerja Borongan',
                'description' => 'Upah tenaga borongan pengerjaan kusen kilat minggu ini',
                'amount' => 450000,
                'transaction_date' => now()->subDays(1)->toDateString(),
                'payment_method' => 'tunai',
                'created_by' => $admin->id,
            ],
        ];

        foreach ($transactions as $trx) {
            FinancialTransaction::query()->updateOrCreate(
                ['transaction_code' => $trx['transaction_code']],
                $trx
            );
        }

        // Seed Notifications for Nasyid (2 unread) & Admin (3 unread)
        if (UserNotification::query()->count() === 0) {
            UserNotification::query()->create([
                'user_id' => $nasyid->id,
                'target_role' => 'pelanggan',
                'order_id' => $order1->id,
                'title' => 'Pesanan KSN-261115-7K3MP Diterima Sistem',
                'message' => 'Pesanan Kusen Pintu Minimalis Anda sedang menunggu konfirmasi admin.',
                'is_read' => false,
            ]);
            UserNotification::query()->create([
                'user_id' => $nasyid->id,
                'target_role' => 'pelanggan',
                'order_id' => $order6->id,
                'title' => 'Pesanan KSN-261101-B9X2T Selesai',
                'message' => 'Kusen Pintu Ukir telah selesai dan diterima. Terima kasih telah memesan!',
                'is_read' => false,
            ]);

            UserNotification::query()->create([
                'user_id' => null,
                'target_role' => 'admin',
                'order_id' => $order1->id,
                'title' => 'Pesanan Baru Perlu Konfirmasi',
                'message' => 'Nasyid memesan 2 unit Kusen Pintu Minimalis (KSN-261115-7K3MP).',
                'is_read' => false,
            ]);
            UserNotification::query()->create([
                'user_id' => null,
                'target_role' => 'admin',
                'order_id' => $order2->id,
                'title' => 'Bukti DP Baru Perlu Verifikasi',
                'message' => 'Budi Santoso mengunggah bukti DP untuk pesanan kilat KSN-261112-H4WQ8.',
                'is_read' => false,
            ]);
            UserNotification::query()->create([
                'user_id' => null,
                'target_role' => 'admin',
                'order_id' => null,
                'title' => 'Peringatan Stok Menipis',
                'message' => 'Stok Kusen Jendela Modern habis (0 unit) dan Kusen Pintu Ukir tersisa 3 unit.',
                'is_read' => false,
            ]);
        }
    }

    /**
     * Seed chronological logs only when the order currently has no logs.
     *
     * @param  array<int, array<string, mixed>>  $logs
     */
    private function seedLogs(Order $order, array $logs): void
    {
        if ($order->statusLogs()->exists()) {
            return;
        }

        foreach ($logs as $index => $log) {
            OrderStatusLog::query()->create([
                'order_id' => $order->id,
                'status' => $log['status'],
                'title' => $log['title'],
                'description' => $log['description'],
                'changed_by' => $log['changed_by'] ?? null,
                'created_at' => now()->subHours(count($logs) - $index),
                'updated_at' => now()->subHours(count($logs) - $index),
            ]);
        }
    }

    /**
     * Ensure sample DP proof image exists in public storage for verification preview.
     */
    private function ensureSampleStorageAssets(): void
    {
        $disk = Storage::disk('public');
        if (! $disk->exists('dp-proofs/sample-dp-budi.png') && function_exists('imagecreatetruecolor')) {
            $img = imagecreatetruecolor(600, 360);
            if ($img !== false) {
                $bg = imagecolorallocate($img, 250, 246, 238);
                $border = imagecolorallocate($img, 226, 213, 200);
                $header = imagecolorallocate($img, 74, 44, 22);
                $text = imagecolorallocate($img, 33, 26, 22);
                $green = imagecolorallocate($img, 27, 110, 58);

                imagefilledrectangle($img, 0, 0, 600, 360, $bg);
                imagerectangle($img, 16, 16, 584, 344, $border);
                imagefilledrectangle($img, 16, 16, 584, 72, $header);

                imagestring($img, 5, 36, 36, 'BUKTI TRANSFER BANK BRI - MOBILE BANKING', $bg);
                imagestring($img, 4, 36, 100, 'Status       : TRANSAKSI BERHASIL', $green);
                imagestring($img, 4, 36, 134, 'Rek Tujuan   : 0123-01-004567-53-9 (PD. Nur Jaya)', $text);
                imagestring($img, 4, 36, 168, 'Pengirim     : BUDI SANTOSO', $text);
                imagestring($img, 5, 36, 208, 'Nominal DP   : Rp 969.000', $text);
                imagestring($img, 3, 36, 252, 'Berita       : DP 50% Kusen KSN-261112-H4WQ8', $text);
                imagestring($img, 3, 36, 294, 'Ref ID       : BRI-20261112-884129', $text);

                ob_start();
                imagepng($img);
                $pngData = (string) ob_get_clean();
                imagedestroy($img);

                $disk->put('dp-proofs/sample-dp-budi.png', $pngData);
            }
        }
    }
}
