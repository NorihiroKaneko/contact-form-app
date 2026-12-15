<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactShowTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function お問い合わせ詳細を_jso_nで取得できる(): void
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

        $contact = Contact::create($data);

        $response = $this->getJson('/api/v1/contacts/'.$contact->id);
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => ['id', 'first_name', 'last_name', 'gender'],
        ]);
        $response->assertJsonPath('data.first_name', '田中');
    }

    /** @test */
    public function 存在しない_i_dだと404が返る(): void
    {
        $response = $this->getJson('/api/v1/contacts/999');
        $response->assertStatus(404);
        $response->assertJsonPath('error', 'お問い合わせが見つかりませんでした。');
    }
}
