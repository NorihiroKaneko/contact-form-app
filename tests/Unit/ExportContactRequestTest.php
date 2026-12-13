<?php

namespace Tests\Unit;

use App\Http\Requests\ExportContactRequest;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ExportContactRequestTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 正しいフィルタ条件を受け付ける(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $data = [
            'category_id' => $category->id,
            'keyword' => '山田',
            'gender' => 1,
            'date' => '2026-12-12',
        ];
        $request = new ExportContactRequest;
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function 不正な性別を拒否する(): void
    {
        $category = Category::create(['content' => '商品トラブル']);
        $data = [
            'category_id' => $category->id,
            'keyword' => '山田',
            'gender' => 4, // 不正な性別
            'date' => '2026-12-12',
        ];
        $request = new ExportContactRequest;
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
    }

    /** @test */
    public function 存在しないカテゴリ_i_dを拒否する(): void
    {
        $data = [
            'category_id' => 999, // 存在しないカテゴリID
            'keyword' => '山田',
            'gender' => 1,
            'date' => '2026-12-12',
        ];
        $request = new ExportContactRequest;
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
    }
}
