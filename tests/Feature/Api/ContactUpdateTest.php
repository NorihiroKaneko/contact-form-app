<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactUpdateTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function お問い合わせを更新できる(): void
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
        $data['first_name'] = '山田';
        $response = $this->putJson('/api/v1/contacts/'.$contact->id, $data);
        $response->assertStatus(200);
        $this->assertDatabaseHas('contacts', ['id' => $contact->id, 'first_name' => '山田']);
    }

    /** @test */
    public function 存在しない_i_dだと404が返る(): void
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
        $response = $this->putJson('/api/v1/contacts/'. 999, $data);
        $response->assertStatus(404);
        $response->assertJsonPath('error', 'お問い合わせが見つかりませんでした。');
    }

    /** @test */
    public function 不正な値だと422が返る(): void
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
        $data['gender'] = 9;
        $response = $this->putJson('/api/v1/contacts/'.$contact->id, $data);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['gender']);
    }
}
