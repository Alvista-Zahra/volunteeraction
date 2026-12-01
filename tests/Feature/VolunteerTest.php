<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VolunteerTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        return User::factory()->create();
    }

    private function event(User $organizer, array $data = []): Event
    {
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Sosial']);

        return Event::create($data + [
            'nama_event' => 'Event Uji',
            'lokasi' => 'Sleman',
            'provinsi' => 'DI Yogyakarta',
            'tanggal' => today()->addWeek(),
            'kategori_id' => $kategori->kategori_id,
            'created_by' => $organizer->user_id,
        ]);
    }

    private function formData(array $data = []): array
    {
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Sosial']);

        return $data + [
            'nama_event' => 'Bersih Pantai',
            'kategori_id' => $kategori->kategori_id,
            'tanggal' => today()->addDays(3)->format('Y-m-d'),
            'lokasi' => 'Parangtritis',
            'provinsi' => 'DI Yogyakarta',
            'kuota' => 10,
            'deskripsi' => 'Deskripsi',
        ];
    }

    public function test_pages_render_for_guest_and_user(): void
    {
        $this->seed(DemoSeeder::class);
        $event = Event::first();

        foreach (['/', '/event', "/register/{$event->event_id}", '/login', '/daftar', '/tentang', '/program', '/kontak'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs($this->user());

        foreach (['/', '/event', "/register/{$event->event_id}", '/event/buat', '/aktivitas'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_demo_seeder_can_run_twice(): void
    {
        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);

        $this->assertSame(4, Event::count());
        $this->assertSame(4, User::count());
    }

    public function test_register_login_and_logout(): void
    {
        $this->post('/daftar', [
            'name' => 'Relawan', 'email' => 'relawan@example.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/login', ['email' => 'relawan@example.com', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'tidakada@example.com', 'password' => 'rahasia123'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'relawan@example.com', 'password' => 'rahasia123'])->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_login_is_rate_limited(): void
    {
        $user = $this->user();

        foreach (range(1, 5) as $i) {
            $this->post('/login', ['email' => $user->email, 'password' => 'salah']);
        }

        // Password benar pun ditolak selama masa tunggu
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_is_sent_to_login_then_back_to_event(): void
    {
        $event = $this->event($this->user());
        $user = $this->user();

        $this->from("/register/{$event->event_id}")->post("/register/{$event->event_id}")->assertRedirect('/login');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect("/register/{$event->event_id}");
        $this->get('/event/buat')->assertOk();
    }

    public function test_join_respects_quota_and_can_be_cancelled(): void
    {
        $event = $this->event($this->user(), ['kuota' => 1]);
        [$a, $b] = [$this->user(), $this->user()];

        $this->actingAs($a)->post("/register/{$event->event_id}")->assertSessionHas('success');
        $this->actingAs($a)->post("/register/{$event->event_id}")->assertSessionHas('error');
        $this->actingAs($b)->post("/register/{$event->event_id}")->assertSessionHas('error');
        $this->assertSame(1, $event->peserta()->count());
        $this->actingAs($b)->get("/register/{$event->event_id}")->assertSee('Kuota event ini sudah penuh');
        $this->actingAs($a)->get('/aktivitas')->assertSee('Event Uji');

        $this->actingAs($a)->delete("/register/{$event->event_id}")->assertSessionHas('success');
        $this->actingAs($b)->post("/register/{$event->event_id}")->assertSessionHas('success');
    }

    public function test_cannot_join_finished_or_own_event(): void
    {
        $organizer = $this->user();
        $lama = $this->event($organizer, ['tanggal' => today()->subDay()]);
        $baru = $this->event($organizer);

        $this->actingAs($this->user())->post("/register/{$lama->event_id}")->assertSessionHas('error');
        $this->actingAs($organizer)->post("/register/{$baru->event_id}")->assertSessionHas('error');
        $this->assertDatabaseCount('event_registrations', 0);
    }

    public function test_event_happening_today_is_still_open(): void
    {
        $event = $this->event($this->user(), ['tanggal' => today()]);

        $this->actingAs($this->user())->post("/register/{$event->event_id}")->assertSessionHas('success');
    }

    public function test_like_toggles(): void
    {
        $event = $this->event($this->user());
        $this->actingAs($this->user());

        $this->postJson("/event/{$event->event_id}/suka")->assertJson(['liked' => true]);
        $this->get('/aktivitas')->assertSee('aria-pressed="true"', false);
        $this->postJson("/event/{$event->event_id}/suka")->assertJson(['liked' => false]);
        $this->assertDatabaseCount('event_likes', 0);
    }

    public function test_create_update_and_delete_own_event_with_photo(): void
    {
        Storage::fake('public');
        $user = $this->user();

        $this->actingAs($user)
            ->post('/event', $this->formData(['gambar' => UploadedFile::fake()->image('a.jpg'), 'created_by' => 999]))
            ->assertSessionHasNoErrors();

        $event = Event::firstOrFail();
        $this->assertSame($user->user_id, (int) $event->created_by);
        $lama = substr($event->gambar, strlen('storage/'));
        Storage::disk('public')->assertExists($lama);

        $this->put("/event/{$event->event_id}", $this->formData([
            'nama_event' => 'Nama Baru', 'gambar' => UploadedFile::fake()->image('b.png'),
        ]))->assertSessionHasNoErrors();

        $event->refresh();
        $this->assertSame('Nama Baru', $event->nama_event);
        Storage::disk('public')->assertMissing($lama);
        $baru = substr($event->gambar, strlen('storage/'));
        Storage::disk('public')->assertExists($baru);

        $this->delete("/event/{$event->event_id}")->assertRedirect('/aktivitas');
        $this->assertDatabaseCount('events', 0);
        Storage::disk('public')->assertMissing($baru);
    }

    public function test_event_validation(): void
    {
        $this->actingAs($this->user())->post('/event', $this->formData([
            'tanggal' => today()->subDay()->format('Y-m-d'),
            'provinsi' => 'Bukan Provinsi',
            'kuota' => 0,
            'gambar' => UploadedFile::fake()->create('virus.php', 10),
        ]))->assertSessionHasErrors(['tanggal', 'provinsi', 'kuota', 'gambar']);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_quota_cannot_drop_below_registered_count_and_past_date_can_be_kept(): void
    {
        $organizer = $this->user();
        $event = $this->event($organizer, ['tanggal' => today()->subMonth()]);
        $event->peserta()->attach([$this->user()->user_id, $this->user()->user_id]);
        $tanggal = today()->subMonth()->format('Y-m-d');

        $this->actingAs($organizer)
            ->put("/event/{$event->event_id}", $this->formData(['tanggal' => $tanggal, 'kuota' => 1]))
            ->assertSessionHasErrors('kuota')
            ->assertSessionDoesntHaveErrors('tanggal');
    }

    public function test_other_users_cannot_manage_event_or_see_participants(): void
    {
        $event = $this->event($this->user());
        $peserta = $this->user();
        $event->peserta()->attach($peserta->user_id);

        $this->actingAs($this->user());
        $this->get("/event/{$event->event_id}/edit")->assertForbidden();
        $this->put("/event/{$event->event_id}", $this->formData())->assertForbidden();
        $this->delete("/event/{$event->event_id}")->assertForbidden();
        $this->get("/register/{$event->event_id}")->assertDontSee($peserta->email);
        $this->assertDatabaseCount('events', 1);

        $this->actingAs($event->organizer)->get("/register/{$event->event_id}")->assertSee($peserta->email);
    }

    public function test_home_statistics_come_from_database(): void
    {
        $organizer = $this->user();
        $this->event($organizer);
        $this->event($organizer, ['provinsi' => 'Bali']);
        $this->user();

        $this->get('/')->assertViewHas('statistics', [
            'userCount' => 1,
            'organizerCount' => 1,
            'eventCount' => 2,
            'provincesReached' => 2,
        ]);
    }
}
