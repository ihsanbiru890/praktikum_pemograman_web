<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalBeritaCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_home_and_show_and_dashboard_redirect(): void
    {
        $this->seed(DatabaseSeeder::class);

        // 1. Buka / tanpa login: 6 berita terbaru tampil, Login & Register tampil
        $home = $this->get('/');
        $home->assertOk()
            ->assertSee('Login')
            ->assertSee('Register')
            ->assertSee('Praktikan');

        $articlesOnHome = $home->viewData('articles');
        $this->assertCount(6, $articlesOnHome);

        // 2. Klik judul berita -> detail terbuka tanpa login, URL memakai slug
        $first = $articlesOnHome->first();
        $this->assertNotEquals((string) $first->id, $first->getRouteKey());
        $showUrl = route('articles.show', $first, false);
        $this->assertStringContainsString($first->slug, $showUrl);

        $this->get($showUrl)
            ->assertOk()
            ->assertSee($first->title)
            ->assertSee($first->user->name)
            ->assertSee($first->image_url);

        // 3. Buka /dashboard tanpa login -> dialihkan ke /login
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_crud_and_validation_and_pagination(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::where('email', 'praktikan@example.com')->firstOrFail();

        // 4. Login sebagai praktikan@example.com -> masuk dashboard, statistik benar
        $this->post('/login', [
            'email' => 'praktikan@example.com',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $dashboard = $this->get('/dashboard');
        $dashboard->assertOk()
            ->assertViewHas('totalArticles', 12)
            ->assertViewHas('myArticles', 12);

        // 5. Menu Artikel -> 10 artikel per halaman + pagination default
        $indexPage1 = $this->get('/articles');
        $indexPage1->assertOk()
            ->assertSee('class="pagination"', false);
        $this->assertCount(10, $indexPage1->viewData('articles'));

        $indexPage2 = $this->get('/articles?page=2');
        $indexPage2->assertOk();
        $this->assertCount(2, $indexPage2->viewData('articles'));

        // 6. Tambah artikel dengan URL gambar kosong -> tersimpan & placeholder muncul
        $this->travel(2)->seconds();
        $this->get('/articles/create')->assertOk();
        $this->post('/articles', [
            'title' => 'Berita Uji Placeholder',
            'image' => '',
            'body' => "Paragraf pertama.\nParagraf kedua.",
        ])->assertRedirect('/articles')
            ->assertSessionHas('success', 'Artikel berhasil dibuat.');

        $created = Article::where('title', 'Berita Uji Placeholder')->firstOrFail();
        $this->assertNull($created->image);
        $this->assertStringContainsString('picsum.photos/seed/article-' . $created->id, $created->image_url);

        $this->get('/')->assertSee($created->image_url);
        $this->get(route('articles.show', $created))->assertOk()->assertSee($created->image_url);

        // 7. Tambah artikel dengan URL gambar tidak valid ("abc") -> ditolak, old input bertahan
        $invalid = $this->from('/articles/create')->post('/articles', [
            'title' => 'Judul Tetap Ada',
            'image' => 'abc',
            'body' => 'Isi berita tetap ada',
        ]);
        $invalid->assertRedirect('/articles/create')
            ->assertSessionHasErrors('image');
        $this->assertSame('Judul Tetap Ada', session()->getOldInput('title'));
        $this->assertSame('Isi berita tetap ada', session()->getOldInput('body'));

        // 8. Edit artikel milik sendiri -> tersimpan, slug tidak berubah
        $originalSlug = $created->slug;
        $this->get(route('articles.edit', $created))->assertOk();
        $this->put(route('articles.update', $created), [
            'title' => 'Berita Uji Diedit',
            'image' => 'https://example.com/foto.jpg',
            'body' => 'Isi berita diperbarui.',
        ])->assertRedirect('/articles')
            ->assertSessionHas('success', 'Artikel berhasil diupdate.');

        $created->refresh();
        $this->assertSame('Berita Uji Diedit', $created->title);
        $this->assertSame($originalSlug, $created->slug);
        $this->assertSame('https://example.com/foto.jpg', $created->image);

        // 9. Kosongkan URL gambar pada edit -> kembali ke placeholder
        $this->put(route('articles.update', $created), [
            'title' => 'Berita Uji Diedit',
            'image' => '',
            'body' => 'Isi berita diperbarui.',
        ])->assertRedirect('/articles');

        $created->refresh();
        $this->assertNull($created->image);
        $this->assertStringContainsString('picsum.photos/seed/article-' . $created->id, $created->image_url);

        // 10. Hapus artikel milik sendiri -> terhapus & pesan sukses
        $this->delete(route('articles.destroy', $created))
            ->assertRedirect('/articles')
            ->assertSessionHas('success', 'Artikel berhasil dihapus.');
        $this->assertDatabaseMissing('articles', ['id' => $created->id]);
    }

    public function test_second_user_authorization_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);
        $articleOwner1 = Article::firstOrFail();

        // 11. Daftar akun kedua, buka artikel akun pertama -> tombol Edit/Hapus tidak tampil
        $this->post('/register', [
            'name' => 'Praktikan Dua',
            'email' => 'dua@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->get('/articles')
            ->assertOk()
            ->assertDontSee(route('articles.edit', $articleOwner1));

        $this->get(route('articles.show', $articleOwner1))
            ->assertOk()
            ->assertDontSee(route('articles.edit', $articleOwner1));

        // 12. Akun kedua membuka manual edit/update/destroy milik akun pertama -> 403
        $this->get(route('articles.edit', $articleOwner1))->assertForbidden();
        $this->put(route('articles.update', $articleOwner1), [
            'title' => 'Hack',
            'body' => 'Hack',
        ])->assertForbidden();
        $this->delete(route('articles.destroy', $articleOwner1))->assertForbidden();

        // 13. Logout -> kembali ke home, menu berubah menjadi Login dan Register
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/')
            ->assertOk()
            ->assertSee('Login')
            ->assertSee('Register');
    }
}
