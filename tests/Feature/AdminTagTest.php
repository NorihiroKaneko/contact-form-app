<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTagTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 編集画面が表示される(): void
    {
        $tag = Tag::create(['name' => '質問']);
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/tags/'.$tag->id.'/edit')
            ->assertStatus(200);
    }

    /** @test */
    public function タグを作成できて管理画面へリダイレクトされる(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/admin/tags', ['name' => '質問'])
            ->assertRedirect('/admin');
        $this->assertDatabaseHas('tags', ['name' => '質問']);
    }

    /** @test */
    public function タグを更新できて管理画面へリダイレクトされる(): void
    {
        $tag = Tag::create(['name' => '質問']);
        $user = User::factory()->create();

        $this->actingAs($user)->put('/admin/tags/'.$tag->id, ['name' => '要望'])
            ->assertRedirect('/admin');
        $this->assertDatabaseHas('tags', ['name' => '要望']);
    }

    /** @test */
    public function タグを削除できて管理画面へリダイレクトされる(): void
    {
        $tag = Tag::create(['name' => '質問']);
        $user = User::factory()->create();
        $this->actingAs($user)->delete('/admin/tags/'.$tag->id)
            ->assertRedirect('/admin');
        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
    }

    /** @test */
    public function 未認証ユーザーはタグ操作が拒否されログインへリダイレクトされる(): void
    {
        $tag = Tag::create(['name' => '質問']);
        $this->get('/admin/tags/'.$tag->id.'/edit')
            ->assertRedirect('/login');
        $this->put('/admin/tags/'.$tag->id, ['name' => '要望'])
            ->assertRedirect('/login');
        $this->delete('/admin/tags/'.$tag->id)
            ->assertRedirect('/login');
    }
}
