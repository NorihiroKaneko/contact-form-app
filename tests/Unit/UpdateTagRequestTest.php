<?php

namespace Tests\Unit;

use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class UpdateTagRequestTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 新しいタグ名で更新できる(): void
    {
        Tag::create(['name' => '質問']);
        $data = [
            'name' => '要望',
        ];
        $request = new UpdateTagRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function 他のタグと同じ名前で失敗する(): void
    {
        Tag::create(['name' => '質問']);
        $tag = Tag::create(['name' => '要望']);
        $data = [
            'name' => '質問',
        ];
        $request = new UpdateTagRequest;
        $request->merge(['tag' => $tag->id]);
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }

    /** @test */
    public function 自分自身のタグ名で維持できる(): void
    {
        $tag = Tag::create(['name' => '質問']);
        $data = [
            'name' => '質問',
        ];
        $request = new UpdateTagRequest;
        $request->merge(['tag' => $tag->id]);
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->passes());
    }
}
