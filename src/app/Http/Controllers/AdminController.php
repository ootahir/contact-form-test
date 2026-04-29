<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $contacts = $this->buildContactsQuery($request)
            ->paginate(7)
            ->withQueryString();

        return view('admin', compact('categories', 'contacts'));
    }

    public function export(Request $request)
    {
        $query = $this->buildContactsQuery($request);
        $page = max(1, (int) $request->input('page', 1));

        $contacts = $query
            ->paginate(7, ['*'], 'page', $page)
            ->items();

        $fileName = 'contacts_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($contacts) {
            $stream = fopen('php://output', 'w');

            // Excelでの文字化けを防ぐためBOMを付与
            fwrite($stream, "\xEF\xBB\xBF");

            fputcsv($stream, ['お名前', 'メールアドレス', '電話番号', 'お問い合わせ内容']);

            foreach ($contacts as $contact) {
                fputcsv($stream, [
                    $contact->name,
                    $contact->email,
                    $contact->tel,
                    $contact->detail ?? $contact->content,
                ]);
            }

            fclose($stream);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildContactsQuery(Request $request)
    {
        $contacts = Contact::query()->with('category');

        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');

            $contacts->where(function ($query) use ($keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('tel', 'like', "%{$keyword}%")
                    ->orWhere('detail', 'like', "%{$keyword}%")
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

        return $contacts;
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect('/admin')->with('message', 'お問い合わせを削除しました');
    }
}
