<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Navigation;
use Illuminate\Http\Request;

class NavigationController extends Controller
{
    public function index(Request $request)
    {
        $location = $request->get('location', 'header');

        $items = Navigation::where('location', $location)
            ->topLevel()
            ->with(['children' => function($q) {
                $q->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        $allParents = Navigation::where('location', $location)
            ->topLevel()
            ->orderBy('label')
            ->get();

        return view('admin.navigation.index', compact('items', 'location', 'allParents'));
    }

    public function create(?Request $request = null)
    {
        $location = $request ? $request->get('location', 'header') : 'header';
        $parents = Navigation::where('location', $location)->topLevel()->orderBy('label')->get();

        return view('admin.navigation.create', compact('location', 'parents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'nullable|string|max:500',
            'location' => 'required|in:header,footer',
            'parent_id' => 'nullable|exists:navigations,id',
            'sort_order' => 'nullable|integer',
            'target' => 'required|in:_self,_blank',
            'icon' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? (Navigation::where('location', $validated['location'])->max('sort_order') + 1);

        Navigation::create($validated);

        return redirect()->route('admin.navigations.index', ['location' => $validated['location']])
            ->with('success', 'Menu navigasi berhasil ditambahkan.');
    }

    public function edit(Navigation $navigation)
    {
        $parents = Navigation::where('location', $navigation->location)
            ->topLevel()
            ->where('id', '!=', $navigation->id)
            ->orderBy('label')
            ->get();

        return view('admin.navigation.edit', compact('navigation', 'parents'));
    }

    public function update(Request $request, Navigation $navigation)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'nullable|string|max:500',
            'location' => 'required|in:header,footer',
            'parent_id' => 'nullable|exists:navigations,id',
            'sort_order' => 'nullable|integer',
            'target' => 'required|in:_self,_blank',
            'icon' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        // Prevent setting self as parent
        if (!empty($validated['parent_id']) && $validated['parent_id'] == $navigation->id) {
            $validated['parent_id'] = null;
        }

        $validated['is_active'] = $request->boolean('is_active');

        $navigation->update($validated);

        return redirect()->route('admin.navigations.index', ['location' => $navigation->location])
            ->with('success', 'Menu navigasi berhasil diperbarui.');
    }

    public function toggle(Navigation $navigation)
    {
        return $this->toggleActive($navigation);
    }

    public function toggleActive(Navigation $navigation)
    {
        $navigation->update(['is_active' => !$navigation->is_active]);

        return back()->with('success', 'Status keaktifan menu berhasil diubah.');
    }

    public function destroy(Navigation $navigation)
    {
        $location = $navigation->location;
        $navigation->delete();

        return redirect()->route('admin.navigations.index', ['location' => $location])
            ->with('success', 'Menu navigasi berhasil dihapus.');
    }
}
