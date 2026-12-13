<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContactTest extends TestCase
{
    use RefreshDatabase;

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
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin?keyword=田中')
            ->assertSee('田中')
            ->assertDontSee('佐藤');

    }

    /** @test */
    public function 性別で絞り込める(): void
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

        $this->actingAs($user)->get('/admin?gender=1')
            ->assertSee('田中')
            ->assertDontSee('佐藤');
    }

    /** @test */
    public function カテゴリで絞り込める(): void
    {
        $trouble = Category::create(['content' => '商品トラブル']);
        $others = Category::create(['content' => 'その他']);
        $tanaka = [
            'first_name' => '田中',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'taro@example.com',
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $trouble->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];
        $sato = [
            'first_name' => '佐藤',
            'last_name' => '花子',
            'gender' => 2,
            'email' => 'hanako@example.com',
            'tel' => '0312345678',
            'address' => '東京都千代田区',
            'category_id' => $others->id,
            'detail' => '届いた商品がすでに壊れていました',
        ];
        Contact::create($tanaka);
        Contact::create($sato);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin?category_id='.$trouble->id)
            ->assertSee('田中')
            ->assertDontSee('佐藤');

    }

    /** @test */
    public function 日付で絞り込める(): void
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

        $this->actingAs($user)->get('/admin?date='.now()->format('Y-m-d'))
            ->assertSee('田中')
            ->assertDontSee('佐藤');
    }

    /** @test */
    public function 結果が7件ごとにページネーションされる(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        for ($i = 1; $i <= 8; $i++) {
            Contact::create([
                'first_name' => '田中'.$i,
                'last_name' => '太郎',
                'gender' => 1,
                'email' => "taro{$i}@example.com",
                'tel' => '0312345678',
                'address' => '東京都千代田区',
                'category_id' => $category->id,
                'detail' => '届いた商品がすでに壊れていました',
            ]);
        }
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/admin');
        $count = $response->viewData('contacts')->count();
        $total = $response->viewData('contacts')->total();

        $this->assertEquals(7, $count);
        $this->assertEquals(8, $total);

    }

    /** @test */
    public function 指定したお問い合わせが詳細ページに表示される(): void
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
        $contact = Contact::create($tanaka);
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/admin/contacts/'.$contact->id);

        $response->assertStatus(200)
            ->assertViewIs('admin.show')
            ->assertSee('田中');
    }

    /** @test */
    public function カテゴリ情報付きで表示される(): void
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
        $contact = Contact::create($tanaka);
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/admin/contacts/'.$contact->id);

        $response->assertSee('商品トラブル');
    }

    /** @test */
    public function お問い合わせが削除できる(): void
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
        $contact = Contact::create($tanaka);
        $user = User::factory()->create();
        $this->actingAs($user)->delete('/admin/contacts/'.$contact->id);

        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
    }

    /** @test */
    public function 削除後に管理画面へリダイレクトされる(): void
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
        $contact = Contact::create($tanaka);
        $user = User::factory()->create();
        $this->actingAs($user)->delete('/admin/contacts/'.$contact->id)
            ->assertRedirect('/admin');
    }
}
