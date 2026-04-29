<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Category;
use App\Models\Contact;

class ContactController extends Controller
{
  public function index()
  {
    $categories = Category::all();

    return view('index', compact('categories'));
  }

  public function confirm(ContactRequest $request)
  {
    $validated = $request->validated();
    $category = Category::find($validated['category_id']);

    $contact = [
      'last_name' => $validated['last_name'],
      'first_name' => $validated['first_name'],
      'name' => $validated['last_name'] . ' ' . $validated['first_name'],
      'gender' => $validated['gender'],
      'gender_label' => $this->genderLabel($validated['gender']),
      'email' => $validated['email'],
      'tel1' => $validated['tel1'],
      'tel2' => $validated['tel2'],
      'tel3' => $validated['tel3'],
      'tel' => $validated['tel1'] . $validated['tel2'] . $validated['tel3'],
      'address' => $validated['address'],
      'building' => $validated['building'] ?? '',
      'category_id' => $validated['category_id'],
      'category_name' => $category ? $category->name : '',
      'detail' => $validated['detail'],
      'content' => $validated['detail'],
    ];

    return view('confirm', compact('contact'));
  }

  public function store(ContactRequest $request)
  {
    $validated = $request->validated();

    Contact::create([
      'last_name' => $validated['last_name'],
      'first_name' => $validated['first_name'],
      'name' => $validated['last_name'] . ' ' . $validated['first_name'],
      'gender' => $validated['gender'],
      'email' => $validated['email'],
      'tel1' => $validated['tel1'],
      'tel2' => $validated['tel2'],
      'tel3' => $validated['tel3'],
      'tel' => $validated['tel1'] . $validated['tel2'] . $validated['tel3'],
      'address' => $validated['address'],
      'building' => $validated['building'] ?? null,
      'category_id' => $validated['category_id'],
      'detail' => $validated['detail'],
      'content' => $validated['detail'],
    ]);

    return view('thanks');
  }

  private function genderLabel(string $gender): string
  {
    if ($gender === 'male') {
      return '男性';
    }

    if ($gender === 'female') {
      return '女性';
    }

    return 'その他';
  }
}