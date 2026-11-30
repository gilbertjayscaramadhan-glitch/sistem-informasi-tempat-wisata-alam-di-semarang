<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Review;
use App\Models\Tourism;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TourismWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_show_and_filter_published_tourism(): void
    {
        $category = Category::factory()->create([
            'name' => 'Air Terjun',
            'slug' => 'air-terjun',
        ]);
        Tourism::factory()->create([
            'category_id' => $category->id,
            'name' => 'Curug Semarang',
            'slug' => 'curug-semarang',
            'district' => 'Gunungpati',
        ]);
        Tourism::factory()->create([
            'category_id' => $category->id,
            'name' => 'Wisata Tersembunyi',
            'slug' => 'wisata-tersembunyi',
            'is_published' => false,
        ]);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('SISTEM INFORMASI')
            ->assertSee('WISATA ALAM DI SEMARANG')
            ->assertSee(route('login'))
            ->assertSee(route('register'))
            ->assertSee(route('admin.login'));
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('SISTEM INFORMASI TEMPAT WISATA ALAM DI SEMARANG');
        $this->get(route('tourism.index', [
            'q' => 'Curug',
            'district' => 'Gunungpati',
            'category' => $category->id,
            'sort' => 'popular',
        ]))
            ->assertOk()
            ->assertSee('Cari destinasi')
            ->assertSee('Terapkan filter')
            ->assertSee('<strong>1</strong>', false)
            ->assertSee('tempat ditemukan')
            ->assertSee('Kategori: Air Terjun')
            ->assertSee('Curug Semarang')
            ->assertDontSee('Wisata Tersembunyi');
        $this->get(route('tourism.show', 'curug-semarang'))->assertOk()->assertSee('Curug Semarang');
    }

    public function test_destination_page_shows_clickable_photo_and_google_maps_links(): void
    {
        $category = Category::factory()->create();
        $photoUrl = 'https://images.unsplash.com/photo-1473116763249-2faaef81ccda?auto=format&fit=crop&w=1400&q=85';
        $mapsUrl = 'https://www.google.com/maps/search/?api=1&query=Waduk+Jatibarang%2C+Kandri%2C+Gunungpati%2C+Semarang';
        $tourism = Tourism::factory()->for($category)->create([
            'name' => 'Waduk Jatibarang',
            'slug' => 'waduk-jatibarang',
            'image_url' => $photoUrl,
            'gallery' => [$photoUrl],
            'map_url' => $mapsUrl,
        ]);

        $this->get(route('tourism.show', $tourism))
            ->assertOk()
            ->assertSee('class="detail-thumbnails"', false)
            ->assertSee('href="'.e($photoUrl).'"', false)
            ->assertSee('src="'.e($photoUrl).'"', false)
            ->assertSee('href="'.e($mapsUrl).'" rel="noopener noreferrer">♧ &nbsp; Lihat petunjuk arah', false)
            ->assertSee('href="'.e($mapsUrl).'" rel="noopener noreferrer">⌖ &nbsp; Buka di Google Maps', false)
            ->assertDontSee('href="'.e($mapsUrl).'" target="_blank"', false);
    }

    public function test_category_filters_show_matching_published_destinations_and_remain_selected(): void
    {
        $waterfalls = Category::factory()->create(['name' => 'Air Terjun']);
        $forests = Category::factory()->create(['name' => 'Hutan Pinus']);
        $otherCategory = Category::factory()->create(['name' => 'Goa']);

        Tourism::factory()->for($waterfalls)->create(['name' => 'Curug Lawe']);
        Tourism::factory()->for($forests)->create(['name' => 'Hutan Kayon']);
        Tourism::factory()->for($otherCategory)->create(['name' => 'Goa Kreo']);
        Tourism::factory()->for($waterfalls)->create([
            'name' => 'Curug Belum Terbit',
            'is_published' => false,
        ]);

        $this->get(route('tourism.index', [
            'category' => [$waterfalls->id, $forests->id],
        ]))
            ->assertOk()
            ->assertSee('Curug Lawe')
            ->assertSee('Hutan Kayon')
            ->assertDontSee('Goa Kreo')
            ->assertDontSee('Curug Belum Terbit')
            ->assertSee('name="category[]" value="'.$waterfalls->id.'" checked', false)
            ->assertSee('name="category[]" value="'.$forests->id.'" checked', false)
            ->assertSee('name="category[]" value="'.$otherCategory->id.'"', false)
            ->assertSee('Kategori: Air Terjun')
            ->assertSee('Kategori: Hutan Pinus');
    }

    public function test_visitor_can_register_and_submit_a_moderated_review(): void
    {
        $category = Category::factory()->create();
        $tourism = Tourism::factory()->create(['category_id' => $category->id]);

        $this->post(route('register.store'), [
            'name' => 'Penjelajah Semarang',
            'email' => 'penjelajah@example.com',
            'password' => 'secret-pass-123',
            'password_confirmation' => 'secret-pass-123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
        $this->post(route('tourism.reviews.store', $tourism), [
            'rating' => 5,
            'comment' => 'Pemandangan alamnya sangat indah.',
        ])->assertRedirect(route('tourism.show', $tourism));

        $this->assertDatabaseHas('reviews', [
            'tourism_id' => $tourism->id,
            'rating' => 5,
            'is_approved' => false,
        ]);
    }

    public function test_authentication_and_profile_pages_render_and_update(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Senang melihatmu lagi.')
            ->assertSee('data-password-toggle', false);
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Buat akun')
            ->assertSee('data-password-toggle', false);

        $visitor = User::factory()->create();
        $this->actingAs($visitor)->get(route('profile.show'))
            ->assertOk()
            ->assertSee($visitor->email)
            ->assertSee('data-password-toggle', false);
        $this->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => $visitor->email,
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('users', ['id' => $visitor->id, 'name' => 'Nama Baru']);
    }

    public function test_database_seeder_creates_sample_places_and_an_admin_account(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('tourisms', 8);
        $this->assertDatabaseHas('users', [
            'email' => 'admin@wisata-semarang.test',
            'role' => 'admin',
        ]);
    }

    public function test_only_admins_can_open_the_dashboard_and_moderate_reviews(): void
    {
        $category = Category::factory()->create();
        $tourism = Tourism::factory()->create(['category_id' => $category->id]);
        $visitor = User::factory()->create();
        $review = Review::factory()->create([
            'tourism_id' => $tourism->id,
            'user_id' => $visitor->id,
            'is_approved' => false,
        ]);

        $this->actingAs($visitor)->get(route('admin.dashboard'))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Ringkasan');
        $this->get(route('admin.wisata.index'))->assertOk();
        $this->get(route('admin.wisata.create'))->assertOk();
        $this->get(route('admin.kategori.index'))->assertOk();
        $this->get(route('admin.kategori.create'))->assertOk();
        $this->get(route('admin.reviews.index'))->assertOk();
        $this->get(route('admin.users.index'))->assertOk();
        $this->patch(route('admin.reviews.approve', $review))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'is_approved' => true]);
    }

    public function test_admin_can_create_and_delete_categories_and_tourism(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->post(route('admin.kategori.store'), [
            'name' => 'Hutan Semarang',
            'description' => 'Hutan dan ruang hijau.',
        ])->assertRedirect(route('admin.kategori.index'));

        $category = Category::where('name', 'Hutan Semarang')->firstOrFail();
        $this->post(route('admin.wisata.store'), [
            'category_id' => $category->id,
            'name' => 'Hutan Pinus Kota',
            'district' => 'Mijen',
            'address' => 'Kecamatan Mijen, Semarang',
            'description' => 'Hutan pinus untuk berjalan santai.',
            'opening_hours' => '08.00-17.00',
            'ticket_price' => 10000,
            'image_url' => 'https://example.com/hutan.jpg',
            'gallery_text' => "https://example.com/hutan-1.jpg\nhttps://example.com/hutan-2.jpg",
            'map_url' => 'https://maps.google.com/?q=hutan-pinus-kota',
            'is_popular' => 1,
            'is_published' => 1,
        ])->assertRedirect(route('admin.wisata.index'));

        $tourism = Tourism::where('name', 'Hutan Pinus Kota')->firstOrFail();
        $this->assertSame('https://maps.google.com/?q=hutan-pinus-kota', $tourism->map_url);
        $this->get(route('tourism.show', $tourism))
            ->assertOk()
            ->assertDontSee('website resmi');
        $this->assertSame(2, count($tourism->gallery));
        $this->get(route('admin.wisata.edit', $tourism))
            ->assertOk()
            ->assertSee('Hutan Pinus Kota')
            ->assertSee('Pratinjau foto destinasi')
            ->assertSee('Buka lokasi di Google Maps')
            ->assertDontSee('Website resmi destinasi')
            ->assertSee('<a href="#" rel="noopener noreferrer" data-preview-link hidden>Buka lokasi di Google Maps', false);
        $this->put(route('admin.wisata.update', $tourism), [
            'category_id' => $category->id,
            'name' => 'Hutan Pinus Kota Baru',
            'district' => 'Mijen',
            'address' => 'Kecamatan Mijen, Semarang',
            'description' => 'Hutan pinus untuk berjalan santai.',
            'opening_hours' => '08.00-17.00',
            'ticket_price' => 12000,
            'image_url' => 'https://example.com/hutan.jpg',
            'gallery_text' => 'https://example.com/hutan-1.jpg',
            'map_url' => 'https://maps.google.com/?q=hutan-pinus-kota-baru',
            'is_popular' => 1,
            'is_published' => 1,
        ])->assertRedirect(route('admin.wisata.index'));

        $tourism = Tourism::where('name', 'Hutan Pinus Kota Baru')->firstOrFail();
        $this->get(route('tourism.show', $tourism))
            ->assertOk()
            ->assertDontSee('website resmi');
        $this->get(route('admin.kategori.edit', $category))->assertOk();
        $this->put(route('admin.kategori.update', $category), [
            'name' => 'Ruang Hijau',
            'description' => 'Hutan dan ruang hijau.',
        ])->assertRedirect(route('admin.kategori.index'));

        $this->delete(route('admin.wisata.destroy', $tourism))->assertRedirect(route('admin.wisata.index'));
        $this->delete(route('admin.kategori.destroy', $category->fresh()))->assertRedirect(route('admin.kategori.index'));

        $this->assertDatabaseMissing('tourisms', ['id' => $tourism->id]);
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_cannot_save_a_non_http_tourism_maps_link(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();

        $this->actingAs($admin)->post(route('admin.wisata.store'), [
            'category_id' => $category->id,
            'name' => 'Wisata Dengan Tautan Tidak Aman',
            'district' => 'Mijen',
            'address' => 'Kecamatan Mijen, Semarang',
            'description' => 'Destinasi wisata alam.',
            'ticket_price' => 0,
            'map_url' => 'javascript:alert(1)',
        ])->assertRedirect()
            ->assertSessionHasErrors('map_url');

        $this->assertDatabaseMissing('tourisms', [
            'name' => 'Wisata Dengan Tautan Tidak Aman',
        ]);
    }

    public function test_regular_account_cannot_use_admin_login(): void
    {
        $visitor = User::factory()->create();

        $this->post(route('admin.login.store'), [
            'email' => $visitor->email,
            'password' => 'password',
        ])->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_account_cannot_use_visitor_login(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-visitor-login@example.com',
            'role' => 'admin',
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect()
            ->assertSessionHasErrors([
                'email' => 'Gunakan halaman login admin untuk akun pengelola.',
            ]);

        $this->assertGuest();
    }

    public function test_visitor_account_can_sign_in_from_the_visitor_login_page(): void
    {
        $visitor = User::factory()->create([
            'email' => 'Visitor.Login@Gmail.com',
        ]);

        $this->post(route('login.store'), [
            'email' => 'visitor.login@gmail.com',
            'password' => 'password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($visitor);
    }

    public function test_admin_can_sign_in_from_the_admin_login_page(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-login@example.com',
            'role' => 'admin',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }
}
