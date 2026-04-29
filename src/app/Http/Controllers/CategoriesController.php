<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $contacts = Contact::query();

        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');

            $contacts->where(function ($query) use ($keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('tel', 'like', "%{$keyword}%")
                    ->orWhere('content', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('date')) {
            $contacts->whereDate('created_at', $request->input('date'));
        }

        if ($request->input('sort') === 'oldest') {
            $contacts->oldest();
        } else {
            $contacts->latest();
        }
        
        $contacts = $contacts->paginate(7)->withQueryString();

        return view('admin', compact('categories', 'contacts'));
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect('/admin')->with('message', 'カテゴリを削除しました');
    }
}