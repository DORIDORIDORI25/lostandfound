<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Claim;
use App\Models\FoundItem;
use App\Models\LostItem;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'lost_item_id' => 'required|exists:lost_items,id',
            'found_item_id' => 'required|exists:found_items,id',
            'proof_description' => 'required|string',
        ]);

        $lostItem = LostItem::findOrFail($request->lost_item_id);
        if ($lostItem->user_id !== auth()->id()) {
            abort(403);
        }

        $qrData = 'CLAIM-' . $request->lost_item_id . '-' . $request->found_item_id . '-' . time();

        $claim = Claim::create([
            'lost_item_id' => $request->lost_item_id,
            'found_item_id' => $request->found_item_id,
            'user_id' => auth()->id(),
            'status' => 'pending',
            'proof_description' => $request->proof_description,
            'qr_code' => $qrData,
        ]);

        ActivityLog::log('claim', 'Klaim barang: ' . $lostItem->title);
        return redirect()->back()->with('success', 'Klaim diajukan. Menunggu persetujuan admin.');
    }

    public function approve(Claim $claim)
    {
        $claim->update(['status' => 'approved', 'admin_id' => auth()->id()]);
        $claim->lostItem->update(['status' => 'claimed']);
        $claim->foundItem->update(['status' => 'claimed']);
        ActivityLog::log('claim_approve', 'Setujui klaim: ' . $claim->lostItem->title);
        return redirect()->back()->with('success', 'Klaim disetujui.');
    }

    public function reject(Claim $claim)
    {
        $claim->update(['status' => 'rejected', 'admin_id' => auth()->id()]);
        ActivityLog::log('claim_reject', 'Tolak klaim: ' . $claim->lostItem->title);
        return redirect()->back()->with('success', 'Klaim ditolak.');
    }

    public function index(Request $request)
    {
        $query = Claim::with(['lostItem.user', 'foundItem', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $claims = $query->latest()->paginate(15);
        return view('admin.claims', compact('claims'));
    }
}
