<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function バリデーション通過時に確認ページが表示される(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $data = [
            'first_name' => '田中',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'taro@example.com',
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];
        $this->post('/contacts/confirm', $data)
            ->assertStatus(200)
            ->assertViewIs('contact.confirm');
    }

    /** @test */
    public function 入力内容が確認ページに表示される(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $data = [
            'first_name' => '田中',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'taro@example.com',
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];
        $this->post('/contacts/confirm', $data)
            ->assertSee('田中')
            ->assertSee('太郎')
            ->assertSee('taro@example.com')
            ->assertSee('商品トラブル');
    }

    /** @test */
    public function 確認時にバリデーションエラー時はリダイレクトされエラーが返る(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $data = [
            'first_name' => '田中',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => '',      // emailが空欄
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];

        $this->post('/contacts/confirm', $data)
            ->assertRedirect()
            ->assertSessionHasErrors('email');
    }

    /** @test */
    public function バリデーション通過時にcontactsテーブルに保存される(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $data = [
            'first_name' => '田中',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'taro@example.com',
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];
        $this->post('/contacts', $data);
        $this->assertDatabaseHas('contacts', [
            'first_name' => '田中',
            'last_name' => '太郎',
            'email' => 'taro@example.com',
            'category_id' => $category->id,
        ]);
    }

    /** @test */
    public function タグがcontact_tagテーブルに記録される(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $tag = Tag::create(['name' => '質問']);
        $data = [
            'first_name' => '田中',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'taro@example.com',
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
            'tag_ids' => [$tag->id],
        ];

        $this->post('/contacts', $data);
        $this->assertDatabaseHas('contact_tag', ['tag_id' => $tag->id]);
    }

    /** @test */
    public function 送信後にサンクスページへリダイレクトされる(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $data = [
            'first_name' => '田中',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'taro@example.com',
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];

        $this->post('/contacts', $data)
            ->assertRedirect('/thanks');
    }

    /** @test */
    public function 送信時にバリデーションエラー時はリダイレクトされエラーが返る(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $data = [
            'first_name' => '田中',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => '',      // emailが空欄
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];

        $this->post('/contacts', $data)
            ->assertRedirect()
            ->assertSessionHasErrors('email');
        $this->assertDatabaseCount('contacts', 0);
    }
}
