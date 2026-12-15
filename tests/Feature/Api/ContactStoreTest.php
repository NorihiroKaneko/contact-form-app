<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactStoreTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function お問い合わせを作成できる(): void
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

        $response = $this->postJson('/api/v1/contacts', $data);
        $response->assertStatus(201);
        $this->assertDatabaseHas('contacts', ['email' => 'taro@example.com']);
    }

    /** @test */
    public function 必須項目が空だと422が返る(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $data = [
            'first_name' => '',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => '',
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];

        $response = $this->postJson('/api/v1/contacts', $data);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['first_name', 'email']);
    }
}
