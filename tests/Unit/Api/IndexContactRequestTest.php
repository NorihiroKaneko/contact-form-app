<?php

namespace Tests\Unit\Api;

use App\Http\Requests\Api\V1\IndexContactRequest;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class IndexContactRequestTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function キーワード・性別・カテゴリ・日付フィルタが有効である(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $data = [
            'category_id' => $category->id,
            'keyword' => '山田',
            'gender' => 1,
            'date' => '2026-12-12',
            'per_page' => 10,
        ];
        $request = new IndexContactRequest;

        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function 不正な性別値を拒否する(): void
    {
        $data = [
            'gender' => 0,
        ];
        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }

    /** @test */
    public function per_pageが101だと弾かれる(): void
    {
        $data = [
            'per_page' => 101,
        ];
        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }

    /** @test */
    public function 存在しないcategory_idを指定すると弾かれる(): void
    {
        $data = [
            'category_id' => 999,
        ];
        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }
}
