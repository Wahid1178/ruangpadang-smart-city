<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\MitraReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $mitra = $request->user()->mitra;

        $reviews = $mitra->reviews()
            ->when($request->rating, fn ($q) => $q->where('rating', $request->rating))
            ->latest()
            ->paginate(15);

        $summary = [
            'average' => $mitra->average_rating,
            'total' => $mitra->reviews()->count(),
            'unreplied' => $mitra->reviews()->whereNull('reply')->count(),
        ];

        return view('mitra.ulasan.index', compact('reviews', 'summary'));
    }

    public function reply(Request $request, MitraReview $review)
    {
        abort_unless($review->mitra_id === auth()->user()->mitra->id, 403);

        $data = $request->validate(['reply' => 'required|string|max:1000']);

        $review->update([
            'reply' => $data['reply'],
            'replied_at' => now(),
        ]);

        return back()->with('success', 'Balasan ulasan berhasil dikirim.');
    }
}
