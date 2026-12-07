<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;

class AdminController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $contacts = Contact::with(['category', 'tags'])->paginate(7);
        $tags = Tag::all();

        return view('admin.index', compact(
            'categories',
            'contacts',
            'tags'
        ));
    }
}
