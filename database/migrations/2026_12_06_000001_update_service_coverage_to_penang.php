<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $areas = [
        'Georgetown',
        'Gurney Drive',
        'Air Itam',
        'Bayan Lepas',
        'Sungai Ara',
        'Gelugor',
        'Jelutong',
        'Tanjung Tokong',
        'Tanjung Bungah',
        'Batu Ferringhi',
    ];

    public function up(): void
    {
        $now = now();

        DB::table('service_areas')
            ->whereNotIn('name', $this->areas)
            ->update(['is_active' => false, 'updated_at' => $now]);

        foreach ($this->areas as $index => $name) {
            $areaQuery = DB::table('service_areas')->where('name', $name);
            $areaData = [
                'is_active' => true,
                'sort_order' => $index + 1,
                'updated_at' => $now,
            ];

            if ($areaQuery->exists()) {
                $areaQuery
                    ->update($areaData);
            } else {
                DB::table('service_areas')->insert([
                    'name' => $name,
                    ...$areaData,
                    'created_at' => $now,
                ]);
            }
        }

        $faqUpdates = [
            'Where do you provide massage services?' => [
                'We provide professional outcall massage services directly to your home, hotel, apartment, or residence across selected areas of Penang Island. Our therapists travel to your preferred location so you can enjoy relaxation in the comfort of your own space.',
                'Kami menyediakan perkhidmatan urut panggilan profesional terus ke rumah, hotel, apartmen atau kediaman anda di kawasan terpilih di Pulau Pinang. Ahli terapi kami datang ke lokasi pilihan anda supaya anda boleh berehat dengan selesa.',
            ],
            'Do you provide hotel massage?' => [
                'Yes, hotel massage is one of our primary services. We serve guests staying in Georgetown, Gurney Drive, Tanjung Tokong, Tanjung Bungah, Batu Ferringhi and other areas across Penang Island. Simply provide your hotel name and room number when booking.',
                'Ya, urutan hotel ialah salah satu perkhidmatan utama kami. Kami melayani tetamu di Georgetown, Gurney Drive, Tanjung Tokong, Tanjung Bungah, Batu Ferringhi dan kawasan lain di Pulau Pinang. Berikan nama hotel dan nombor bilik anda semasa membuat tempahan.',
            ],
            'Which areas do you cover?' => [
                'Our current service areas on Penang Island include Georgetown, Gurney Drive, Air Itam, Bayan Lepas, Sungai Ara, Gelugor, Jelutong, Tanjung Tokong, Tanjung Bungah and Batu Ferringhi. Please contact us to confirm availability at your specific address.',
                'Kawasan perkhidmatan kami di Pulau Pinang termasuk Georgetown, Gurney Drive, Air Itam, Bayan Lepas, Sungai Ara, Gelugor, Jelutong, Tanjung Tokong, Tanjung Bungah dan Batu Ferringhi. Hubungi kami untuk mengesahkan ketersediaan di alamat anda.',
            ],
        ];

        foreach ($faqUpdates as $question => [$answer, $answerMs]) {
            DB::table('faqs')
                ->where('question', $question)
                ->update([
                    'answer' => $answer,
                    'answer_ms' => $answerMs,
                    'updated_at' => $now,
                ]);
        }
    }

    public function down(): void
    {
        DB::table('service_areas')
            ->whereIn('name', $this->areas)
            ->update(['is_active' => false, 'updated_at' => now()]);

        DB::table('service_areas')
            ->whereIn('name', [
                'Kuala Lumpur',
                'Kuala Lumpur City Centre',
                'Bukit Bintang',
                'Chow Kit',
                'Bukit Ceylon',
                'Bukit Tunku',
                'Brickfields',
                'Bangsar',
                'Ampang',
                'Cheras',
                'Sungai Besi',
                'Kuchai Lama',
                'Mont Kiara',
                'Sri Hartamas',
                'Bukit Jalil',
                'Petaling Jaya',
                'Bandar Utama',
                'Damansara Perdana',
                'Kota Damansara',
                'Bandar Sunway',
                'KL Sentral',
                'Damansara Utama',
                'Bukit Damansara',
                'Taman Duta',
                'Bukit Bandaraya',
                'Bangsar South',
                'Kampung Kerinchi',
                'Pantai Hillpark',
                'Seputeh',
                'Taman U Thant',
                'Titiwangsa',
                'Ampang Hilir',
                'Kampung Pandan',
                'Desa Pandan',
                'Segambut',
                'Sentul',
                'Melawati',
            ])
            ->update(['is_active' => true, 'updated_at' => now()]);

        $faqRestores = [
            'Where do you provide massage services?' => [
                'We provide professional outcall massage services directly to your home, hotel, apartment, or residence across selected areas of Kuala Lumpur. Our therapists travel to your preferred location so you can enjoy relaxation in the comfort of your own space.',
                'Kami menyediakan perkhidmatan urutan panggilan profesional terus ke rumah, hotel, pangsapuri, atau kediaman anda di kawasan terpilih di Kuala Lumpur. Ahli terapi kami akan datang ke lokasi pilihan anda supaya anda boleh menikmati kelonggaran di ruang anda sendiri.',
            ],
            'Do you provide hotel massage?' => [
                'Yes, hotel massage is one of our primary services. We regularly serve guests staying at hotels throughout the KLCC, Bukit Bintang, and KL Sentral areas. Simply provide us with your hotel name and room number when making the booking, and our therapist will arrive at your room at the scheduled time.',
                'Ya, urutan hotel adalah salah satu perkhidmatan utama kami. Kami kerap melayan tetamu yang menginap di hotel di kawasan KLCC, Bukit Bintang, dan KL Sentral. Hanya berikan nama hotel dan nombor bilik anda semasa membuat tempahan, dan ahli terapi kami akan tiba di bilik anda pada masa yang dijadualkan.',
            ],
            'Which areas do you cover?' => [
                'We currently provide services in selected areas across Kuala Lumpur including KLCC, Bukit Bintang, KL Sentral, Bangsar, Mont Kiara, Sri Hartamas, Ampang, Damansara, Setapak, and Cheras. If you are located outside these areas, please contact us to confirm availability for your specific location.',
                'Kami kini menyediakan perkhidmatan di kawasan terpilih di seluruh Kuala Lumpur termasuk KLCC, Bukit Bintang, KL Sentral, Bangsar, Mont Kiara, Sri Hartamas, Ampang, Damansara, Setapak, dan Cheras. Jika anda berada di luar kawasan ini, sila hubungi kami untuk mengesahkan ketersediaan untuk lokasi spesifik anda.',
            ],
        ];

        foreach ($faqRestores as $question => [$answer, $answerMs]) {
            DB::table('faqs')
                ->where('question', $question)
                ->update([
                    'answer' => $answer,
                    'answer_ms' => $answerMs,
                    'updated_at' => now(),
                ]);
        }
    }
};
