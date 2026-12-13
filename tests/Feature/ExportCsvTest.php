<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportCsvTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function フィルタ条件付きで_cs_vをダウンロードできる(): void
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
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get('/contacts/export?gender=1');
        $content = $response->streamedContent();
        $this->assertStringContainsString('田中', $content);
        $this->assertStringNotContainsString('佐藤', $content);
    }

    /** @test */
    public function フィルタ未指定時は新着順で出力される(): void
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
        $satoContact = Contact::create($sato);
        $satoContact->forceFill(['created_at' => '2026-12-01'])->save();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/contacts/export');
        $content = $response->streamedContent();
        $this->assertTrue(strpos($content, '田中') < strpos($content, '佐藤'));
    }
}
