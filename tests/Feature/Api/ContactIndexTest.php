<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactIndexTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function お問い合わせ一覧を_jso_nで取得できる(): void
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

        Contact::create($data);

        $response = $this->getJson('/api/v1/contacts');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [['first_name', 'last_name', 'gender']],
            'meta' => ['current_page', 'last_page', 'per_page', 'total'],
        ]);
    }

    /** @test */
    public function キーワードで絞り込める(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $tanaka = [
            'first_name' => '田中',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'taro@example.com',
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];
        $sato = [
            'first_name' => '佐藤',
            'last_name' => '花子',
            'gender' => 2,
            'email' => 'hanako@example.com',
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];
        Contact::create($tanaka);
        Contact::create($sato);

        $response = $this->getJson('/api/v1/contacts?keyword=田中');
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.first_name', '田中');

    }

    /** @test */
    public function per_pageでページネーションできる(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $tanaka = [
            'first_name' => '田中',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'taro@example.com',
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];
        $sato = [
            'first_name' => '佐藤',
            'last_name' => '花子',
            'gender' => 2,
            'email' => 'hanako@example.com',
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];
        $jinguji = [
            'first_name' => '神宮寺',
            'last_name' => '麗子',
            'gender' => 3,
            'email' => 'reiko@example.com',
            'tel' => '0312345678',
            'address' => '東京都港区',
            'category_id' => $category->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];

        Contact::create($tanaka);
        Contact::create($sato);
        Contact::create($jinguji);

        $response = $this->getJson('/api/v1/contacts?per_page=2');
        $response->assertStatus(200);
        $response->assertJsonCount(2, 'data');
        $response->assertJsonPath('meta.total', 3);
    }

    /** @test */
    public function 不正な性別を指定すると422が返る(): void
    {
        $response = $this->getJson('/api/v1/contacts?gender=9');
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['gender']);
    }
}
