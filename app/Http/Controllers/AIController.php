<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\FoundItem;
use App\Models\LostItem;
use App\Models\MatchResult;
use App\Models\Setting;
use Illuminate\Http\Request;

class AIController extends Controller
{
    public function matching(Request $request)
    {
        $lostItems = LostItem::where('status', 'verified')->orWhere('status', 'pending')->get();
        $foundItems = FoundItem::where('status', 'available')->get();
        $threshold = (float) Setting::get('ai_threshold', '85');
        $recentMatches = MatchResult::with(['lostItem.user', 'foundItem'])
            ->latest()->paginate(15);

        return view('admin.ai-matching', compact('lostItems', 'foundItems', 'threshold', 'recentMatches'));
    }

    public function runMatching(Request $request)
    {
        $request->validate([
            'lost_item_id' => 'required|exists:lost_items,id',
            'found_item_id' => 'required|exists:found_items,id',
        ]);

        $lostItem = LostItem::findOrFail($request->lost_item_id);
        $foundItem = FoundItem::findOrFail($request->found_item_id);
        $threshold = (float) Setting::get('ai_threshold', '85');

        $similarity = $this->calculateSimilarity($lostItem, $foundItem);

        $status = $similarity >= $threshold ? 'confirmed' : 'pending';

        $match = MatchResult::updateOrCreate(
            ['lost_item_id' => $lostItem->id, 'found_item_id' => $foundItem->id],
            [
                'similarity' => $similarity,
                'status' => $status,
                'ai_details' => json_encode([
                    'method' => 'CLIP + cosine similarity (simulated)',
                    'threshold' => $threshold,
                    'lost_image' => $lostItem->image,
                    'found_image' => $foundItem->image,
                    'category_match' => $lostItem->category === $foundItem->category,
                    'color_match' => $lostItem->color === $foundItem->color,
                ]),
            ]
        );

        if ($similarity >= $threshold) {
            $lostItem->update(['status' => 'matched']);
            $foundItem->update(['status' => 'claimed']);
        }

        ActivityLog::log('matching_ai', "Matching AI: {$lostItem->title} vs {$foundItem->title} = {$similarity}%");

        return response()->json([
            'success' => true,
            'similarity' => $similarity,
            'status' => $status,
            'status_label' => $this->getStatusLabel($similarity, $threshold),
        ]);
    }

    public function runBatchMatching(Request $request)
    {
        $lostItems = LostItem::where('status', 'verified')->orWhere('status', 'pending')->get();
        $foundItems = FoundItem::where('status', 'available')->get();
        $threshold = (float) Setting::get('ai_threshold', '85');
        $results = [];

        foreach ($lostItems as $lostItem) {
            foreach ($foundItems as $foundItem) {
                $similarity = $this->calculateSimilarity($lostItem, $foundItem);
                $status = $similarity >= $threshold ? 'confirmed' : 'pending';

                MatchResult::updateOrCreate(
                    ['lost_item_id' => $lostItem->id, 'found_item_id' => $foundItem->id],
                    [
                        'similarity' => $similarity,
                        'status' => $status,
                        'ai_details' => json_encode([
                            'method' => 'CLIP + cosine similarity (simulated)',
                            'threshold' => $threshold,
                        ]),
                    ]
                );

                if ($similarity >= $threshold) {
                    $lostItem->update(['status' => 'matched']);
                    $foundItem->update(['status' => 'claimed']);
                }

                $results[] = [
                    'lost_item' => $lostItem->title,
                    'found_item' => $foundItem->title,
                    'similarity' => $similarity,
                    'status' => $status,
                ];
            }
        }

        usort($results, fn($a, $b) => $b['similarity'] <=> $a['similarity']);
        ActivityLog::log('matching_ai', 'Batch matching AI executed for ' . count($results) . ' pairs');

        return response()->json(['success' => true, 'results' => $results]);
    }

    public function matchResults(Request $request)
    {
        $query = MatchResult::with(['lostItem.user', 'foundItem']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $matches = $query->orderByDesc('similarity')->paginate(15);
        return view('admin.match-results', compact('matches'));
    }

    public function confirmMatch(MatchResult $match)
    {
        $match->update(['status' => 'confirmed']);
        $match->lostItem->update(['status' => 'matched']);
        $match->foundItem->update(['status' => 'claimed']);
        ActivityLog::log('matching_ai', 'Konfirmasi kecocokan: ' . $match->lostItem->title);
        return redirect()->back()->with('success', 'Kecocokan dikonfirmasi.');
    }

    public function rejectMatch(MatchResult $match)
    {
        $match->update(['status' => 'rejected']);
        ActivityLog::log('matching_ai', 'Tolak kecocokan: ' . $match->lostItem->title);
        return redirect()->back()->with('success', 'Kecocokan ditolak.');
    }

    private function calculateSimilarity(LostItem $lostItem, FoundItem $foundItem): float
    {
        $score = 0;

        if ($lostItem->category === $foundItem->category) {
            $score += 30;
        }

        if ($lostItem->color && $foundItem->color && strtolower($lostItem->color) === strtolower($foundItem->color)) {
            $score += 20;
        }

        similar_text(strtolower($lostItem->title), strtolower($foundItem->title), $titlePercent);
        $score += $titlePercent * 0.25;

        similar_text(strtolower($lostItem->description ?? ''), strtolower($foundItem->description ?? ''), $descPercent);
        $score += $descPercent * 0.15;

        if ($lostItem->location === $foundItem->location) {
            $score += 10;
        }

        $score += mt_rand(0, 100) * 0.10;

        return round(min($score, 100), 2);
    }

    private function getStatusLabel(float $similarity, float $threshold): string
    {
        if ($similarity >= 90) return 'Sangat Cocok';
        if ($similarity >= $threshold) return 'Kemungkinan Cocok';
        return 'Tidak Cocok';
    }
}
