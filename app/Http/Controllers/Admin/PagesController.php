<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CMS\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PagesController extends Controller
{
    public function index()
    {
        $pages = Page::orderByDesc('created_at')->paginate(20);
        $locales = ['tr','en','ru'];
        return view('admin.pages.index', compact('pages','locales'));
    }

    public function create()
    {
        $locales = ['tr','en','ru'];
        return view('admin.pages.create', compact('locales'));
    }

    public function store(Request $request)
    {
        $locales = ['tr','en','ru'];
        $rules = [
            'slug' => ['nullable','string','max:255'],
            'is_published' => ['sometimes','boolean'],
            'canonical_url' => ['nullable','url','max:255'],
            'meta_image' => ['nullable','image','mimes:jpg,jpeg,png,webp,svg','max:4096'],
        ];
        foreach ($locales as $loc) {
            $rules["title.$loc"] = ['required','string','max:255'];
            $rules["excerpt.$loc"] = ['nullable','string'];
            $rules["content.$loc"] = ['nullable','string'];
            $rules["meta_title.$loc"] = ['nullable','string','max:255'];
            $rules["meta_description.$loc"] = ['nullable','string'];
            $rules["meta_keywords.$loc"] = ['nullable','string'];
        }

        $data = $request->validate($rules);

        $page = new Page();
        $page->slug = $data['slug'] ?? Str::slug($data['title']['en'] ?? $data['title']['tr']);
        $page->is_published = $request->boolean('is_published');
        $page->created_by = Auth::id();
        $page->updated_by = Auth::id();
        $page->canonical_url = $data['canonical_url'] ?? null;
        $page->setTranslations('title', $data['title']);
        $page->setTranslations('excerpt', $data['excerpt'] ?? []);
        $page->setTranslations('content', $data['content'] ?? []);
        $page->setTranslations('meta_title', $data['meta_title'] ?? []);
        $page->setTranslations('meta_description', $data['meta_description'] ?? []);
        $page->setTranslations('meta_keywords', $data['meta_keywords'] ?? []);
        if ($request->hasFile('meta_image')) {
            $path = $request->file('meta_image')->store('public/site/pages');
            $page->meta_image = str_replace('public/', 'storage/', $path);
        }
        $page->save();

        return redirect()->route('admin.pages.edit', $page)->with('success', __('Saved.'));
    }

    public function edit(Page $page)
    {
        $locales = ['tr','en','ru'];
        $page->load('details');
        return view('admin.pages.edit', compact('page','locales'));
    }

    public function update(Request $request, Page $page)
    {
        $locales = ['tr','en','ru'];
        $rules = [
            'slug' => ['required','string','max:255'],
            'is_published' => ['sometimes','boolean'],
            'canonical_url' => ['nullable','url','max:255'],
            'meta_image' => ['nullable','image','mimes:jpg,jpeg,png,webp,svg','max:4096'],
        ];
        foreach ($locales as $loc) {
            $rules["title.$loc"] = ['required','string','max:255'];
            $rules["excerpt.$loc"] = ['nullable','string'];
            $rules["content.$loc"] = ['nullable','string'];
            $rules["meta_title.$loc"] = ['nullable','string','max:255'];
            $rules["meta_description.$loc"] = ['nullable','string'];
            $rules["meta_keywords.$loc"] = ['nullable','string'];
        }

        $data = $request->validate($rules);

        $page->slug = $data['slug'];
        $page->is_published = $request->boolean('is_published');
        $page->updated_by = Auth::id();
        $page->canonical_url = $data['canonical_url'] ?? null;
        $page->setTranslations('title', $data['title']);
        $page->setTranslations('excerpt', $data['excerpt'] ?? []);
        $page->setTranslations('content', $data['content'] ?? []);
        $page->setTranslations('meta_title', $data['meta_title'] ?? []);
        $page->setTranslations('meta_description', $data['meta_description'] ?? []);
        $page->setTranslations('meta_keywords', $data['meta_keywords'] ?? []);
        if ($request->hasFile('meta_image')) {
            $path = $request->file('meta_image')->store('public/site/pages');
            $page->meta_image = str_replace('public/', 'storage/', $path);
        }
        $page->save();

        return back()->with('success', __('Updated.'));
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', __('Deleted.'));
    }
}


