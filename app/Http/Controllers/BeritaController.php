<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::query()
            ->with(['user', 'category'])
            ->when(request('q'), function ($q, $search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('judul', 'like', "%{$search}%")
                       ->orWhere('isi_berita', 'like', "%{$search}%");
                });
            })
            ->when(request('category'), function ($q, $category) {
                $q->whereHas('category', function ($qq) use ($category) {
                    $qq->where('slug', $category);
                });
            })
            ->where('status', 'publish')
            ->orderByDesc('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('berita.index', compact('beritas'));
    }

    public function show(Berita $berita)
    {
        $berita->load(['user', 'category']);

        $prev = null;
        $next = null;

        if ($berita->published_at) {
            $prev = Berita::where('status', 'publish')
                ->whereNotNull('published_at')
                ->where('published_at', '<', $berita->published_at)
                ->orderByDesc('published_at')
                ->first();

            $next = Berita::where('status', 'publish')
                ->whereNotNull('published_at')
                ->where('published_at', '>', $berita->published_at)
                ->orderBy('published_at')
                ->first();
        }

        $lainnya = Berita::where('status', 'publish')
            ->where('id', '!=', $berita->id)
            ->orderByDesc('published_at')
            ->limit(5)
            ->get();

        return view('berita.show', compact('berita', 'prev', 'next', 'lainnya'));
    }
}
