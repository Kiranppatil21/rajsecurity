<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::ordered()->paginate(10);
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'meta_description' => 'nullable|max:160',
            'meta_keywords' => 'nullable|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
            'show_in_header' => 'nullable|boolean',
            'show_in_footer_links' => 'nullable|boolean',
            'show_in_footer_services' => 'nullable|boolean',
            'footer_order' => 'nullable|integer'
        ]);

        Page::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $request->sort_order ?? 0,
            // Checkbox values come as 'on' or missing, so:
            'show_in_header' => $request->has('show_in_header'),
            'show_in_footer_links' => $request->has('show_in_footer_links'),
            'show_in_footer_services' => $request->has('show_in_footer_services'),
            'footer_order' => $request->input('footer_order', 0),


        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully!');
    }

    public function show(Page $page)
    {
        return view('admin.pages.show', compact('page'));
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'meta_description' => 'nullable|max:160',
            'meta_keywords' => 'nullable|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $page->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->sort_order,
             // Checkbox values come as 'on' or missing, so:
            'show_in_header' => $request->has('show_in_header'),
            'show_in_footer_links' => $request->has('show_in_footer_links'),
            'show_in_footer_services' => $request->has('show_in_footer_services'),
            'footer_order' => $request->input('footer_order', 0),
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully!');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted successfully!');
    }
}
