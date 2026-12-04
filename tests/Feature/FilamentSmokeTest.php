<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilamentSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_filament_resources_and_published_post_renders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin);

        $this->get('/admin')->assertOk();
        $this->get('/admin/posts')->assertOk();
        $this->get('/admin/posts/create')->assertOk();
        $this->get('/admin/listings')->assertOk();
        $this->get('/admin/orders')->assertOk();
        $this->get('/admin/sponsors')->assertOk();

        $post = Post::factory()->create([
            'user_id' => $admin->id,
            'title' => 'Smoke Test Dispatch',
            'slug' => 'smoke-test-dispatch',
            'published_at' => now()->subMinute(),
        ]);

        $this->get($post->url())
            ->assertOk()
            ->assertSee('Smoke Test Dispatch');
    }
}
