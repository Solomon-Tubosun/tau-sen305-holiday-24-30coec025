<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class ApiBlogTest extends TestCase
{
    use DatabaseTransactions;

    private function createCategory(): Category
    {
        return Category::create([
            'name' => 'Test Category',
            'slug' => 'test-' . Str::random(8),
        ]);
    }

    private function createToken(User $user): string
    {
        return JWTAuth::fromUser($user);
    }

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/v1/register', [
            'name' => 'Test User',
            'email' => Str::uuid() . '@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertCreated();
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('Password123'),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'Password123',
        ]);

        $response->assertOk();
    }

    public function test_categories_are_publicly_accessible(): void
    {
        $this->createCategory();

        $this->getJson('/api/v1/categories')
            ->assertOk();
    }

    public function test_published_posts_are_publicly_accessible(): void
    {
        $user = User::factory()->create();
        $category = $this->createCategory();

        $post = Post::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Test Published Post',
            'slug' => 'test-' . Str::random(8),
            'body' => 'This is a test post.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->getJson('/api/v1/posts')
            ->assertOk();

        $this->getJson('/api/v1/posts/' . $post->id)
            ->assertOk();
    }

    public function test_authenticated_user_can_create_post(): void
    {
        $user = User::factory()->create();
        $category = $this->createCategory();

        $token = $this->createToken($user);

        $response = $this->withToken($token)->postJson('/api/v1/posts', [
            'category_id' => $category->id,
            'title' => 'My Test Post',
            'body' => 'This post was created during testing.',
            'status' => 'published',
        ]);

        $response->assertCreated();
    }

    public function test_user_cannot_delete_another_users_post(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();
        $category = $this->createCategory();

        $post = Post::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Another User Post',
            'slug' => 'another-' . Str::random(8),
            'body' => 'This belongs to another user.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $token = $this->createToken($anotherUser);

        $this->withToken($token)
            ->deleteJson('/api/v1/posts/' . $post->id)
            ->assertForbidden();
    }

    public function test_unauthenticated_user_cannot_create_post(): void
    {
        $category = $this->createCategory();

        $this->postJson('/api/v1/posts', [
            'category_id' => $category->id,
            'title' => 'Unauthorized Post',
            'body' => 'This should not be allowed.',
            'status' => 'published',
        ])->assertUnauthorized();
    }

    public function test_user_cannot_delete_another_users_comment(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();
        $category = $this->createCategory();

        $post = Post::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Comment Test Post',
            'slug' => 'comment-' . Str::random(8),
            'body' => 'Testing comment ownership.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $comment = $post->comments()->create([
            'user_id' => $owner->id,
            'body' => 'Owner comment.',
        ]);

        $token = $this->createToken($anotherUser);

        $this->withToken($token)
            ->deleteJson('/api/v1/comments/' . $comment->id)
            ->assertForbidden();
    }

    public function test_posts_can_be_searched(): void
    {
        $category = $this->createCategory();

        Post::create([
            'user_id' => User::factory()->create()->id,
            'category_id' => $category->id,
            'title' => 'Laravel for Beginners',
            'slug' => 'laravel-for-beginners',
            'body' => 'Learning Laravel framework.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->getJson('/api/v1/posts?search=Laravel')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Laravel for Beginners']);
    }

    public function test_posts_can_be_filtered_by_category(): void
    {
        $category = $this->createCategory();

        Post::create([
            'user_id' => User::factory()->create()->id,
            'category_id' => $category->id,
            'title' => 'Category Test Post',
            'slug' => 'category-test-post',
            'body' => 'Testing category filtering.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->getJson('/api/v1/posts?category=' . $category->slug)
            ->assertOk()
            ->assertJsonFragment(['title' => 'Category Test Post']);
    }

    public function test_authenticated_user_can_add_comment(): void
    {
        $user = User::factory()->create();
        $category = $this->createCategory();

        $post = Post::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Comment Test Post',
            'slug' => 'comment-test-post',
            'body' => 'Testing comments.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $token = $this->createToken($user);

        $this->withToken($token)
            ->postJson('/api/v1/posts/' . $post->id . '/comments', [
                'body' => 'This is an automated test comment.',
            ])
            ->assertCreated()
            ->assertJsonFragment([
                'body' => 'This is an automated test comment.',
            ]);
    }

    public function test_draft_posts_are_hidden_from_public_listing(): void
    {
        $user = User::factory()->create();
        $category = $this->createCategory();

        Post::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Private Draft Post',
            'slug' => 'private-draft-post',
            'body' => 'This should not be publicly visible.',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->getJson('/api/v1/posts')
            ->assertOk()
            ->assertJsonMissing(['title' => 'Private Draft Post']);
    }

    public function test_draft_posts_cannot_be_viewed_publicly(): void
    {
        $user = User::factory()->create();
        $category = $this->createCategory();

        $post = Post::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Another Private Draft',
            'slug' => 'another-private-draft',
            'body' => 'This draft must remain private.',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->getJson('/api/v1/posts/' . $post->id)
            ->assertNotFound();
    }
}