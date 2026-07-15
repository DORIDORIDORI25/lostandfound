<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\LostItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LostItemController extends Controller
{
    public function index(Request $request)
    {
        $query = LostItem::where('user_id', auth()->id());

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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $lostItems = $query->latest()->paginate(10);
        $categories = LostItem::where('user_id', auth()->id())->distinct()->pluck('category');

        return view('user.lost-items.index', compact('lostItems', 'categories'));
    }

    public function create()
    {
        return view('user.lost-items.create');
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
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('lost-items', 'public');
        }

        $item = LostItem::create($data);
        ActivityLog::log('upload', 'Upload barang hilang: ' . $item->title);

        return redirect()->route('user.lost-items.index')->with('success', 'Laporan barang hilang berhasil dibuat.');
    }

    public function show(LostItem $lostItem)
    {
        if ($lostItem->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }
        $matches = $lostItem->matchResults()->with('foundItem')->orderByDesc('similarity')->get();
        return view('user.lost-items.show', compact('lostItem', 'matches'));
    }

    public function edit(LostItem $lostItem)
    {
        if ($lostItem->user_id !== auth()->id()) {
            abort(403);
        }
        return view('user.lost-items.edit', compact('lostItem'));
    }

    public function update(Request $request, LostItem $lostItem)
    {
        if ($lostItem->user_id !== auth()->id()) {
            abort(403);
        }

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
            if ($lostItem->image) {
                Storage::disk('public')->delete($lostItem->image);
            }
            $data['image'] = $request->file('image')->store('lost-items', 'public');
        }

        $lostItem->update($data);
        ActivityLog::log('edit', 'Edit laporan: ' . $lostItem->title);

        return redirect()->route('user.lost-items.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(LostItem $lostItem)
    {
        if ($lostItem->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        if ($lostItem->image) {
            Storage::disk('public')->delete($lostItem->image);
        }

        $title = $lostItem->title;
        $lostItem->delete();
        ActivityLog::log('delete', 'Hapus laporan: ' . $title);

        return redirect()->back()->with('success', 'Laporan berhasil dihapus.');
    }

    public function adminIndex(Request $request)
    {
        $query = LostItem::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $lostItems = $query->latest()->paginate(15);
        $categories = LostItem::distinct()->pluck('category');

        return view('admin.lost-items.index', compact('lostItems', 'categories'));
    }

    public function adminShow(LostItem $lostItem)
    {
        $matches = $lostItem->matchResults()->with('foundItem')->orderByDesc('similarity')->get();
        return view('admin.lost-items.show', compact('lostItem', 'matches'));
    }

    public function verify(LostItem $lostItem)
    {
        $lostItem->update(['status' => 'verified']);
        ActivityLog::log('verify', 'Verifikasi laporan: ' . $lostItem->title);
        return redirect()->back()->with('success', 'Laporan diverifikasi.');
    }

    public function reject(LostItem $lostItem)
    {
        $lostItem->update(['status' => 'rejected']);
        ActivityLog::log('reject', 'Tolak laporan: ' . $lostItem->title);
        return redirect()->back()->with('success', 'Laporan ditolak.');
    }

    public function updateStatus(Request $request, LostItem $lostItem)
    {
        $request->validate(['status' => 'required|in:pending,verified,rejected,matched,claimed']);
        $lostItem->update(['status' => $request->status]);
        ActivityLog::log('status_change', 'Ubah status ' . $lostItem->title . ' ke ' . $request->status);
        return redirect()->back()->with('success', 'Status diperbarui.');
    }
}
