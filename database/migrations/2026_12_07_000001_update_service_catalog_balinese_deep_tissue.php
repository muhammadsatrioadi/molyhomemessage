<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Layanan yang tetap ditampilkan. Sisanya disembunyikan (is_active = false),
    // bukan dihapus, supaya data & riwayat tetap terjaga.
    private array $keepSlugs = ['balinese-massage', 'deep-tissue'];

    private array $prices = [
        'balinese-massage' => [
            ['duration' => 60, 'price' => 150.00],
            ['duration' => 90, 'price' => 210.00],
            ['duration' => 120, 'price' => 270.00],
        ],
        'deep-tissue' => [
            ['duration' => 60, 'price' => 180.00],
            ['duration' => 90, 'price' => 250.00],
            ['duration' => 120, 'price' => 300.00],
        ],
    ];

    public function up(): void
    {
        $now = now();

        // Aktifkan Balinese Massage dan Deep Tissue; sembunyikan sisanya.
        DB::table('services')
            ->whereIn('slug', $this->keepSlugs)
            ->update(['is_active' => true, 'updated_at' => $now]);

        DB::table('services')
            ->whereNotIn('slug', $this->keepSlugs)
            ->update(['is_active' => false, 'updated_at' => $now]);

        // Pastikan Balinese Massage tersedia (jika karena alasan tertentu tidak ada).
        $balinese = DB::table('services')->where('slug', 'balinese-massage')->first();
        if (!$balinese) {
            DB::table('services')->insert([
                'name' => 'Balinese Massage',
                'slug' => 'balinese-massage',
                'description' => 'A traditional Indonesian massage combining gentle stretches, acupressure, and aromatherapy oil techniques. Experience deep relaxation as skilled hands work to release muscle tension, improve circulation, and promote overall wellbeing through flowing, rhythmic movements.',
                'image' => '/assets/images/service-balinese.jpg',
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $balinese = DB::table('services')->where('slug', 'balinese-massage')->first();
        }

        // Tulis ulang harga untuk kedua layanan.
        foreach ($this->prices as $slug => $priceList) {
            $service = DB::table('services')->where('slug', $slug)->first();
            if (!$service) {
                continue;
            }

            DB::table('service_prices')->where('service_id', $service->id)->delete();

            foreach ($priceList as $p) {
                DB::table('service_prices')->insert([
                    'service_id' => $service->id,
                    'duration' => $p['duration'],
                    'price' => $p['price'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        $now = now();

        // Kembalikan semua layanan yang disembunyikan menjadi aktif.
        DB::table('services')
            ->whereNotIn('slug', $this->keepSlugs)
            ->update(['is_active' => true, 'updated_at' => $now]);
    }
};
