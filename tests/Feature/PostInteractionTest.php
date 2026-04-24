<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostInteractionTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_a_post(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('posts.store'), [
                'title' => 'A new community post',
                'content' => 'This is a post written by a platform user.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('posts', [
            'title' => 'A new community post',
            'content' => 'This is a post written by a platform user.',
            'user_id' => $user->id,
            'is_publish' => true,
        ]);
    }

    public function test_published_posts_are_listed_and_viewable(): void
    {
        $author = User::factory()->create();

        $post = Post::create([
            'title' => 'My first post',
            'content' => 'A published post body.',
            'user_id' => $author->id,
            'is_publish' => true,
        ]);

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('My first post');

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee('A published post body.');
    }

    public function test_authenticated_user_can_comment_on_a_post(): void
    {
        $author = User::factory()->create();
        $commenter = User::factory()->create();

        $post = Post::create([
            'title' => 'Commentable post',
            'content' => 'Body',
            'user_id' => $author->id,
            'is_publish' => true,
        ]);

        $this->actingAs($commenter)
            ->post(route('posts.comments.store', $post), [
                'content' => 'Nice article.',
            ])
            ->assertRedirect(route('posts.show', $post));

        $this->assertDatabaseHas('comments', [
            'posts_id' => $post->id,
            'users_id' => $commenter->id,
            'content' => 'Nice article.',
        ]);
    }

    public function test_authenticated_user_can_toggle_like_on_a_post(): void
    {
        $author = User::factory()->create();
        $reader = User::factory()->create();

        $post = Post::create([
            'title' => 'Likable post',
            'content' => 'Body',
            'user_id' => $author->id,
            'is_publish' => true,
        ]);

        $this->actingAs($reader)
            ->post(route('posts.like', $post))
            ->assertRedirect(route('posts.show', $post));

        $this->assertDatabaseHas('likes', [
            'post_id' => $post->id,
            'user_id' => $reader->id,
        ]);

        $this->actingAs($reader)
            ->post(route('posts.like', $post))
            ->assertRedirect(route('posts.show', $post));

        $this->assertDatabaseMissing('likes', [
            'post_id' => $post->id,
            'user_id' => $reader->id,
        ]);
    }
}
