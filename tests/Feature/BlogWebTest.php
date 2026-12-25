<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BlogWebTest extends TestCase
{
    use DatabaseTransactions;

    public function test_homepage_loads_successfully(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Blog');
    }

    public function test_registration_page_loads(): void
    {
        $this->get('/register')
            ->assertOk();
    }

    public function test_user_can_register_through_web_form(): void
    {
        $this->post('/register', [
            'name' => 'Web Test User',
            'email' => 'webtest@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('users', [
            'email' => 'webtest@example.com',
        ]);
    }

    public function test_guest_cannot_access_my_posts(): void
    {
        $this->get('/my-posts')
            ->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_my_posts(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/my-posts')
            ->assertOk();
    }

    public function test_homepage_displays_published_posts(): void
    {
        $user = User::factory()->create();

        $category = Category::create([
            'name' => 'Web Testing',
            'slug' => 'web-testing',
        ]);

        Post::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Published Web Test',
            'slug' => 'published-web-test',
            'body' => 'This is a published test post.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Published Web Test');
    }
}