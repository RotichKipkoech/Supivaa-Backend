<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index(Page $page)
    {
        $sections = $page->sections()->orderBy('order')->get();
        return view('admin.sections.index', compact('page', 'sections'));
    }

    public function create(Page $page)
    {
        return view('admin.sections.create', compact('page'));
    }

    public function store(Request $request, Page $page)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'content' => 'nullable|array',
            'order' => 'integer',
            'is_active' => 'boolean',
        ]);

        $validated['page_id'] = $page->id;
        $validated['is_active'] = $request->has('is_active');

        Section::create($validated);

        return redirect()->route('admin.pages.sections.index', $page)->with('success', 'Section created successfully!');
    }

    public function edit(Section $section)
    {
        return view('admin.sections.edit', compact('section'));
    }

    public function update(Request $request, Section $section)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'content' => 'nullable|array',
            'order' => 'integer',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $section->update($validated);

        return redirect()->route('admin.pages.sections.index', $section->page)->with('success', 'Section updated successfully!');
    }

    public function destroy(Section $section)
    {
        $pageId = $section->page_id;
        $section->delete();
        return redirect()->route('admin.pages.sections.index', $pageId)->with('success', 'Section deleted successfully!');
    }
}