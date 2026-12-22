<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Item;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_alfari_style_sections_with_profile_and_items(): void
    {
        Profile::create([
            'name' => 'Ridho Aiman',
            'brand_name' => 'Ridho.dev',
            'headline' => 'Fullstack Web Developer',
            'bio' => 'Membangun aplikasi web modern.',
            'github' => 'https://github.com/ridho',
            'instagram' => 'https://www.instagram.com/ridho/',
        ]);

        Item::create([
            'type' => 'projects',
            'title' => 'Sistem Inventori',
            'subtitle' => 'Laravel, PHP, MySQL',
            'description' => 'Dashboard manajemen stok barang.',
        ]);

        Item::create([
            'type' => 'achievements',
            'title' => 'Juara 1 Web Design',
            'subtitle' => 'Lomba Tingkat Provinsi',
            'period' => '2026',
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Welcome to')
            ->assertSee('My Portfolio')
            ->assertSee('Ridho Aiman')
            ->assertSee('About Me')
            ->assertSee('Sistem Inventori')
            ->assertSee('Juara 1 Web Design')
            ->assertSee('Hubungi saya');
    }

    public function test_project_detail_page_renders_for_projects_and_404_for_other_types(): void
    {
        Profile::create(['name' => 'Ridho Aiman']);

        $project = Item::create([
            'type' => 'projects',
            'title' => 'Portal Akademik',
            'subtitle' => 'Laravel, React, MySQL',
            'description' => 'Portal data siswa terpusat.',
        ]);

        $skill = Item::create([
            'type' => 'skills',
            'title' => 'Laravel',
        ]);

        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee('Portal Akademik')
            ->assertSee('Technologies Used')
            ->assertSee('Laravel');

        $this->get(route('projects.show', $skill))
            ->assertNotFound();
    }

    public function test_visitor_can_submit_contact_message_and_comment_with_like(): void
    {
        Profile::create(['name' => 'Ridho Aiman']);

        $this->post(route('contact.store'), [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'message' => 'Halo, tertarik berkolaborasi!',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
        ]);

        $this->post(route('comments.store'), [
            'comment_name' => 'Siti',
            'comment_message' => 'Keren sekali portfolionya!',
        ])->assertRedirect();

        $comment = Comment::firstOrFail();
        $this->assertSame('Siti', $comment->name);

        $this->postJson(route('comments.like', $comment))
            ->assertOk()
            ->assertJson(['liked' => true, 'likes_count' => 1]);

        $this->postJson(route('comments.like', $comment))
            ->assertOk()
            ->assertJson(['liked' => false, 'likes_count' => 0]);
    }

    public function test_admin_can_manage_profile_achievements_messages_and_comments(): void
    {
        Profile::create(['name' => 'Ridho Aiman']);
        $user = User::factory()->create();
        $message = ContactMessage::create([
            'name' => 'Tamu',
            'email' => 'tamu@example.com',
            'message' => 'Pesan uji coba',
        ]);
        $comment = Comment::create([
            'name' => 'Pengunjung',
            'message' => 'Mantap!',
        ]);

        $this->actingAs($user)
            ->put(route('profile'), [
                'name' => 'Ridho Updated',
                'brand_name' => 'Ridho.dev',
                'headline' => 'Laravel Engineer',
                'spotify_url' => 'https://open.spotify.com/playlist/3XXwLc91K6JYhtotQO98S4',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('profiles', [
            'name' => 'Ridho Updated',
            'brand_name' => 'Ridho.dev',
        ]);

        $this->actingAs($user)->get(route('messages.index'))
            ->assertOk()
            ->assertSee('Pesan uji coba');

        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'is_read' => true,
        ]);

        $this->actingAs($user)->post(route('comments.admin-like', $comment))
            ->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'admin_liked' => true,
        ]);

        $this->actingAs($user)->post(route('items.store', 'achievements'), [
            'title' => 'Juara 1 Hackathon',
            'subtitle' => 'Tech Fest',
            'period' => '2026',
        ])->assertRedirect(route('items.index', 'achievements'));

        $this->assertDatabaseHas('items', [
            'type' => 'achievements',
            'title' => 'Juara 1 Hackathon',
        ]);
    }
}
