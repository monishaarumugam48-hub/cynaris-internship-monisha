<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppFeatureTest extends TestCase
{
    // Rebuilds the (in-memory) database for every test, so tests never affect each other
    use RefreshDatabase;

    /** Valid data for the post form; override single fields in a test */
    private function validPost(array $overrides = []): array
    {
        return array_merge([
            'title' => 'A brand new test post',
            'author' => 'Monisha',
            'status' => 'draft',
            'body' => 'This body has more than twenty characters.',
        ], $overrides);
    }

    /* ================= THE 5 REQUIRED TESTS ================= */

    /** 1. Homepage loads */
    public function test_homepage_loads(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Welcome to Laravel Basics');
    }

    /** 2. User registration */
    public function test_user_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Monisha Test',
            'email' => 'monisha@example.com',
            'phone' => '9876543210',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('users', [
            'email' => 'monisha@example.com',
            'phone' => '9876543210',
        ]);
    }

    /** 3. Login */
    public function test_user_can_login(): void
    {
        $user = User::factory()->create();   // the factory password is "password"

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    /** 4. CRUD create */
    public function test_logged_in_user_can_create_a_post(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('posts.store'), $this->validPost());

        $post = Post::where('title', 'A brand new test post')->firstOrFail();

        $response->assertRedirect(route('posts.show', $post));
        $this->assertDatabaseHas('posts', [
            'title' => 'A brand new test post',
            'author' => 'Monisha',
        ]);
    }

    /** 5. CRUD delete */
    public function test_logged_in_user_can_delete_a_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();
        $comment = Comment::factory()->create(['post_id' => $post->id]);

        $response = $this->actingAs($user)->delete(route('posts.destroy', $post));

        $response->assertRedirect(route('posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        // cascadeOnDelete: the post's comments are removed too
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    /* ================= EXTRA TESTS (stretch goal) ================= */

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password']);

        $this->assertGuest();
    }

    public function test_guest_cannot_create_a_post(): void
    {
        $response = $this->post(route('posts.store'), $this->validPost());

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('posts', 0);
    }

    public function test_post_validation_rejects_empty_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('posts.store'), []);

        $response->assertSessionHasErrors(['title', 'author', 'status', 'body']);
        $this->assertDatabaseCount('posts', 0);
    }

        public function test_debug_report_sums_views_per_status(): void
    {
        Post::factory()->create(['status' => 'published', 'views' => 100]);
        Post::factory()->create(['status' => 'published', 'views' => 50]);
        Post::factory()->create(['status' => 'draft', 'views' => 10]);

        $this->get('/debug/report')
            ->assertOk()
            ->assertJsonPath('views_by_status.published', 150)
            ->assertJsonPath('views_by_status.draft', 10);
    }
}