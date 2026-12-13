<?php

namespace Tests\Unit;

use App\Http\Requests\StoreTagRequest;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreTagRequestTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 新しいタグ名は有効である(): void
    {
        $data = [
            'name' => '質問',
        ];
        $request = new StoreTagRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function タグ名が未入力の場合は拒否する(): void
    {
        $data = [
            'name' => '',
        ];
        $request = new StoreTagRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }

    /** @test */
    public function タグ名は50文字まで許可する(): void
    {
        $data = [
            'name' => str_repeat('あ', 50),
        ];
        $request = new StoreTagRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function タグ名は51文字は拒否する(): void
    {
        $data = [
            'name' => str_repeat('あ', 51),
        ];
        $request = new StoreTagRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }

    /** @test */
    public function 既存タグと同じ名前は拒否する(): void
    {
        Tag::create(['name' => '質問']);
        $data = [
            'name' => '質問',
        ];
        $request = new StoreTagRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }
}
