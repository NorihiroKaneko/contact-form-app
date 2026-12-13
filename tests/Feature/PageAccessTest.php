<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageAccessTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 入力ページが正常に表示される(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /** @test */
    public function categoriesとtagsがビュー変数として渡される(): void
    {
        Category::create(['content' => '商品トラブル']);
        Tag::create(['name' => '質問']);
        $response = $this->get('/');

        $response->assertViewHas('categories');
        $response->assertViewHas('tags');
    }

    /** @test */
    public function カテゴリ名とタグ名がページに表示される(): void
    {
        Category::create(['content' => '商品トラブル']);
        Tag::create(['name' => '質問']);
        $response = $this->get('/');

        $response->assertSee('商品トラブル');
        $response->assertSee('質問');
    }

    /** @test */
    public function サンクスページが正常に表示される(): void
    {
        $response = $this->get('/thanks');

        $response->assertStatus(200);
    }

    /** @test */
    public function 認証されたユーザーのみが管理ダッシュボードを表示できる(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertStatus(200);

    }

    /** @test */
    public function 未認証ユーザーはログインページにリダイレクトされる(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }
}
