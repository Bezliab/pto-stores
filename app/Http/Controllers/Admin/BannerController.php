<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::orderBy('sort_order')->paginate(20);
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:500',
            'image'       => 'required|image|max:2048',
            'link'        => 'nullable|url',
            'button_text' => 'nullable|string|max:50',
            'sort_order'  => 'integer',
            'is_active'   => 'boolean',
        ]);

        $data['image'] = $request->file('image')->store('banners', 'public');
        Banner::create($data);
        return back()->with('success', 'Banner created.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();
        return back()->with('success', 'Banner deleted.');
    }
}
