<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CMS\Page;
use App\Models\CMS\PageDetail;
use Illuminate\Http\Request;

class PageDetailsController extends Controller
{
    public function store(Request $request, Page $page)
    {
        $locales = ['tr','en','ru'];
        $rules = [
            'section_key' => ['required','string','max:100'],
            'position' => ['nullable','integer','min:0'],
            'is_active' => ['sometimes','boolean'],
        ];
        foreach ($locales as $loc) {
            $rules["title.$loc"] = ['nullable','string','max:255'];
            $rules["content.$loc"] = ['nullable','string'];
            $rules["media.$loc"] = ['nullable','string'];
        }
        $data = $request->validate($rules);

        $detail = new PageDetail();
        $detail->page_id = $page->id;
        $detail->section_key = $data['section_key'];
        $detail->position = $data['position'] ?? 0;
        $detail->is_active = $request->boolean('is_active');
        $detail->setTranslations('title', $data['title'] ?? []);
        $detail->setTranslations('content', $data['content'] ?? []);
        // decode per-locale media JSON if provided
        $mediaTranslations = [];
        foreach ($locales as $loc) {
            if (!empty($data['media'][$loc])) {
                $decoded = json_decode($data['media'][$loc], true);
                $mediaTranslations[$loc] = $decoded ?? $data['media'][$loc];
            }
        }
        if (!empty($mediaTranslations)) {
            $detail->setTranslations('media', $mediaTranslations);
        }
        $detail->save();

        return back()->with('success', __('Saved.'));
    }

    public function update(Request $request, PageDetail $detail)
    {
        $locales = ['tr','en','ru'];
        $rules = [
            'section_key' => ['required','string','max:100'],
            'position' => ['nullable','integer','min:0'],
            'is_active' => ['sometimes','boolean'],
        ];
        foreach ($locales as $loc) {
            $rules["title.$loc"] = ['nullable','string','max:255'];
            $rules["content.$loc"] = ['nullable','string'];
            $rules["media.$loc"] = ['nullable','string'];
        }
        $data = $request->validate($rules);

        $detail->section_key = $data['section_key'];
        $detail->position = $data['position'] ?? 0;
        $detail->is_active = $request->boolean('is_active');
        $detail->setTranslations('title', $data['title'] ?? []);
        $detail->setTranslations('content', $data['content'] ?? []);
        $mediaTranslations = [];
        foreach ($locales as $loc) {
            if (!empty($data['media'][$loc])) {
                $decoded = json_decode($data['media'][$loc], true);
                $mediaTranslations[$loc] = $decoded ?? $data['media'][$loc];
            }
        }
        if (!empty($mediaTranslations)) {
            $detail->setTranslations('media', $mediaTranslations);
        }
        $detail->save();

        return back()->with('success', __('Updated.'));
    }

    public function destroy(PageDetail $detail)
    {
        $detail->delete();
        return back()->with('success', __('Deleted.'));
    }
}


