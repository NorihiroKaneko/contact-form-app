<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index()
    {
        Log::info('ContactController@index 開始');

        $categories = Category::all();
        $tags = Tag::all();

        return view('contact.index', compact('categories', 'tags'));
    }

    public function confirm(StoreContactRequest $request)
    {
        Log::info('ContactController@confirm 開始');

        $validated = $request->validated();
        $category = Category::find($validated['category_id']);
        $tags = Tag::whereIn('id', $validated['tag_ids'] ?? [])->get();

        return view('contact.confirm', compact('validated', 'category', 'tags'));
    }

    public function store(StoreContactRequest $request)
    {
        Log::info('ContactController@store 開始');

        $contact = Contact::create($request->validated());
        $tagIds = $request->tag_ids;
        $contact->tags()->attach($tagIds);

        return redirect('/thanks');
    }

    public function thanks()
    {
        Log::info('ContactController@thanks 開始');

        return view('contact.thanks');
    }
}
