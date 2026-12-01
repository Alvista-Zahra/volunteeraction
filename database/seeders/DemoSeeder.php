<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Contoh event untuk melihat tampilan. Tidak ikut dijalankan secara default:
 * php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(KategoriSeeder::class);

        $events = [
            [
                'nama_event' => 'Bakti Sosial untuk Anak Yatim',
                'nama_organizer' => 'Yayasan Peduli Sesama',
                'nama_kategori' => 'Sosial',
                'tanggal' => '2025-09-15',
                'lokasi' => 'Jakarta Selatan',
                'provinsi' => 'DKI Jakarta',
                'gambar' => 'https://dashofinsight.com/wp-content/uploads/2024/08/Bakti-Sosial-1-768x432.jpg',
            ],
            [
                'nama_event' => 'Penanaman Pohon Mangrove',
                'nama_organizer' => 'Green Earth Indonesia',
                'nama_kategori' => 'Lingkungan',
                'tanggal' => '2025-09-20',
                'lokasi' => 'Pantai Ancol, Jakarta',
                'provinsi' => 'DKI Jakarta',
                'gambar' => 'https://th.bing.com/th/id/R.24c866be4ad7a3712b9a8d0ec0315314?rik=qQMRnaSEr3u85g&riu=http%3a%2f%2fbackpackerjakarta.com%2fwp-content%2fuploads%2f2016%2f08%2fNew-Image2-8.jpg&ehk=HT1K3JZypd8iegA1qy9XkNHi5jlTsq2r596UA4Aq8ts%3d&risl=&pid=ImgRaw&r=0',
            ],
            [
                'nama_event' => 'Donor Darah Massal',
                'nama_organizer' => 'PMI Jakarta',
                'nama_kategori' => 'Kesehatan',
                'tanggal' => '2025-09-25',
                'lokasi' => 'Mall Taman Anggrek',
                'provinsi' => 'DKI Jakarta',
                'gambar' => 'images/donor-darah.jpg',
            ],
            [
                'nama_event' => 'Mengajar Anak Desa',
                'nama_organizer' => 'Komunitas Guru Muda',
                'nama_kategori' => 'Pendidikan',
                'tanggal' => '2025-09-28',
                'lokasi' => 'Bandung Utara',
                'provinsi' => 'Jawa Barat',
                'gambar' => 'https://odesa.id/wp-content/uploads/2020/01/sekolah-samin-alam-bandung-utara-e1578197940285.jpg',
            ],
        ];

        foreach ($events as $data) {
            $kategori = Kategori::where('nama_kategori', $data['nama_kategori'])->firstOrFail();

            $organizer = User::firstOrCreate(
                ['email' => Str::slug($data['nama_organizer']) . '@example.com'],
                ['name' => $data['nama_organizer'], 'password' => Hash::make(Str::random(32))]
            );

            $event = Event::firstOrCreate(
                ['nama_event' => $data['nama_event'], 'created_by' => $organizer->user_id],
                [
                    'tanggal' => $data['tanggal'],
                    'lokasi' => $data['lokasi'],
                    'provinsi' => $data['provinsi'],
                    'gambar' => $data['gambar'],
                    'kategori_id' => $kategori->kategori_id,
                ]
            );

            // Lengkapi data contoh dari versi seeder sebelumnya
            $event->provinsi ??= $data['provinsi'];

            // Server gambar lama menolak hotlink (403), ganti dengan foto lokal
            if (str_starts_with((string) $event->gambar, 'https://ntb.bpk.go.id/')) {
                $event->gambar = $data['gambar'];
            }

            $event->save();
        }
    }
}
