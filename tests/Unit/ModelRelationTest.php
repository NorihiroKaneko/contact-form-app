<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function カテゴリから紐づくお問い合わせを取得できる(): void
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
        $this->assertTrue($category->contacts->contains($contact));
    }

    /** @test */
    public function お問い合わせからカテゴリとタグを取得できる(): void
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
        $tag = Tag::create(['name' => '質問']);
        $contact->tags()->attach($tag->id);

        $this->assertTrue($contact->tags->contains($tag));
        $this->assertEquals($contact->category->content, '商品トラブル');
    }

    /** @test */
    public function タグから紐づくお問い合わせを取得できる(): void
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
        $tag = Tag::create(['name' => '質問']);
        $contact->tags()->attach($tag->id);

        $this->assertTrue($tag->contacts->contains($contact));
    }
}
