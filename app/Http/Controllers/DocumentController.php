<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentCategory;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $categorySlug = $request->query('category');
        $search = trim((string) $request->query('q'));

        $categories = DocumentCategory::withCount([
                'documents' => fn ($q) => $q->where('is_published', true),
            ])
            ->orderBy('sort')
            ->get();

        $documents = Document::published()
            ->with('category')
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when($search !== '', function ($q) use ($search) {
                // Procura no título e na descrição, nas 3 línguas, sem distinguir maiúsculas
                $term = '%' . addcslashes(mb_strtolower($search), '%_\\') . '%';
                $q->where(function ($w) use ($term) {
                    foreach (['title', 'description'] as $field) {
                        foreach (['pt', 'fr', 'en'] as $locale) {
                            $w->orWhereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT({$field}, '$.{$locale}'))) LIKE ?", [$term]);
                        }
                    }
                });
            })
            ->orderByDesc('year')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pages.documents.index', [
            'documents' => $documents,
            'categories' => $categories,
            'total' => $categories->sum('documents_count'),
            'currentCategory' => $categorySlug,
            'search' => $search,
        ]);
    }
}