<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\FoundItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FoundItemController extends Controller
{
    public function index(Request $request)
    {
        $query = FoundItem::with('admin');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $foundItems = $query->latest()->paginate(15);
        $categories = FoundItem::distinct()->pluck('category');

        return view('admin.found-items.index', compact('foundItems', 'categories'));
    }

    public function create()
    {
        return view('admin.found-items.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'color' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'date' => 'required|date',
            'image' => 'nullable|image|max:5120',
        ]);

        $data = $request->except('image');
        $data['admin_id'] = auth()->id();
        $data['status'] = 'available';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('found-items', 'public');
        }

        $item = FoundItem::create($data);
        ActivityLog::log('upload', 'Upload barang ditemukan: ' . $item->title);

        return redirect()->route('admin.found-items.index')->with('success', 'Barang ditemukan ditambahkan.');
    }

    public function show(FoundItem $foundItem)
    {
        $matches = $foundItem->matchResults()->with('lostItem.user')->orderByDesc('similarity')->get();
        return view('admin.found-items.show', compact('foundItem', 'matches'));
    }

    public function edit(FoundItem $foundItem)
    {
        return view('admin.found-items.edit', compact('foundItem'));
    }

    public function update(Request $request, FoundItem $foundItem)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'color' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'date' => 'required|date',
            'image' => 'nullable|image|max:5120',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($foundItem->image) {
                Storage::disk('public')->delete($foundItem->image);
            }
            $data['image'] = $request->file('image')->store('found-items', 'public');
        }

        $foundItem->update($data);
        ActivityLog::log('edit', 'Edit barang ditemukan: ' . $foundItem->title);

        return redirect()->route('admin.found-items.index')->with('success', 'Barang ditemukan diperbarui.');
    }

    public function destroy(FoundItem $foundItem)
    {
        if ($foundItem->image) {
            Storage::disk('public')->delete($foundItem->image);
        }
        $title = $foundItem->title;
        $foundItem->delete();
        ActivityLog::log('delete', 'Hapus barang ditemukan: ' . $title);
        return redirect()->back()->with('success', 'Barang ditemukan dihapus.');
    }
}
