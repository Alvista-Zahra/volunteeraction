<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page
     */
    public function index()
    {
        $events = [
            [
                'event_id' => 1,
                'nama_event' => 'Bakti Sosial untuk Anak Yatim',
                'nama_organizer' => 'Yayasan Peduli Sesama',
                'nama_kategori' => 'Sosial',
                'tanggal' => '2025-09-15',
                'lokasi' => 'Jakarta Selatan',
                'gambar' => 'https://dashofinsight.com/wp-content/uploads/2024/08/Bakti-Sosial-1-768x432.jpg',
            ],
            [
                'event_id' => 2,
                'nama_event' => 'Penanaman Pohon Mangrove',
                'nama_organizer' => 'Green Earth Indonesia',
                'nama_kategori' => 'Lingkungan',
                'tanggal' => '2025-09-20',
                'lokasi' => 'Pantai Ancol, Jakarta',
                'gambar' => 'https://th.bing.com/th/id/R.24c866be4ad7a3712b9a8d0ec0315314?rik=qQMRnaSEr3u85g&riu=http%3a%2f%2fbackpackerjakarta.com%2fwp-content%2fuploads%2f2016%2f08%2fNew-Image2-8.jpg&ehk=HT1K3JZypd8iegA1qy9XkNHi5jlTsq2r596UA4Aq8ts%3d&risl=&pid=ImgRaw&r=0',
            ],
            [
                'event_id' => 3,
                'nama_event' => 'Donor Darah Massal',
                'nama_organizer' => 'PMI Jakarta',
                'nama_kategori' => 'Kesehatan',
                'tanggal' => '2025-09-25',
                'lokasi' => 'Mall Taman Anggrek',
                'gambar' => 'https://ntb.bpk.go.id/wp-content/uploads/2022/01/DSC01356-scaled.jpg',
            ],
            [
                'event_id' => 4,
                'nama_event' => 'Mengajar Anak Desa',
                'nama_organizer' => 'Komunitas Guru Muda',
                'nama_kategori' => 'Pendidikan',
                'tanggal' => '2025-09-28',
                'lokasi' => 'Bandung Utara',
                'gambar' => 'https://odesa.id/wp-content/uploads/2020/01/sekolah-samin-alam-bandung-utara-e1578197940285.jpg',
            ],
        ];

        // Statistik dummy
        $statistics = [
            'userCount' => 1200,
            'organizerCount' => 35,
            'eventCount' => 4,
            'provincesReached' => 18,
        ];

        return view('pages.home', compact('events', 'statistics'));
    }

    /**
     * Display user activities page
     */
    public function activities()
    {
        return view('pages.activities');
    }

    /**
     * Display admin dashboard
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }
}