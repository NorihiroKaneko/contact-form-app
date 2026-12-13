<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Illuminate\Support\Facades\Log;

class TagController extends Controller
{
    public function store(StoreTagRequest $request)
    {
        Log::info('TagController@store 開始');

        Tag::create($request->validated());

        return redirect('/admin');
    }

    public function edit(string $id)
    {
        Log::info('TagController@edit 開始');

        $tag = Tag::findOrFail($id);

        return view('admin.tags.edit', compact('tag'));
    }

    public function update(UpdateTagRequest $request, string $id)
    {
        Log::info('TagController@update 開始');

        $tag = Tag::findOrFail($id);
        $tag->update($request->validated());

        return redirect('/admin');
    }

    public function destroy(string $id)
    {
        Log::info('TagController@destroy 開始');

        $tag = Tag::findOrFail($id);
        $tag->delete();

        return redirect('/admin');
    }
}
