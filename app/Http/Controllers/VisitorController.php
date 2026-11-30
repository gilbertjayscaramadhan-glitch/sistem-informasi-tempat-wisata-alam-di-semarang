<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Review;
use App\Models\Tourism;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VisitorController extends Controller
{
    public function landing(): View
    {
        return view('landing', [
            'popularTourisms' => Tourism::published()
                ->where('is_popular', true)
                ->with('category')
                ->withAvg('approvedReviews', 'rating')
                ->withCount('approvedReviews')
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }

    public function home(): View
    {
        return view('home', [
            'popularTourisms' => Tourism::published()
                ->where('is_popular', true)
                ->with('category')
                ->withAvg('approvedReviews', 'rating')
                ->withCount('approvedReviews')
                ->latest()
                ->take(6)
                ->get(),
            'categories' => Category::query()->withCount([
                'tourisms as published_tourisms_count' => fn ($query) => $query->where('is_published', true),
            ])->orderBy('name')->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'district' => ['nullable'],
            'category' => ['nullable'],
            'price' => ['nullable'],
            'sort' => ['nullable', Rule::in(['popular', 'rating', 'price_low', 'price_high'])],
        ]);
        $selectedDistricts = collect((array) ($validated['district'] ?? []))
            ->filter(fn ($district): bool => is_string($district) && mb_strlen($district) <= 120)
            ->values();
        $selectedCategories = collect((array) ($validated['category'] ?? []))
            ->filter(fn ($category): bool => filter_var($category, FILTER_VALIDATE_INT) !== false)
            ->map(fn ($category): int => (int) $category)
            ->values();
        $priceRanges = collect((array) ($validated['price'] ?? []))
            ->filter(fn ($price): bool => in_array($price, ['free', 'under_10', '10_25', 'over_25'], true))
            ->values();
        $categories = Category::query()
            ->withCount([
                'tourisms as published_tourisms_count' => fn ($query) => $query->where('is_published', true),
            ])
            ->orderBy('name')
            ->get();
        $priceLabels = [
            'free' => 'Gratis',
            'under_10' => 'Di bawah Rp10.000',
            '10_25' => 'Rp10.000–Rp25.000',
            'over_25' => 'Di atas Rp25.000',
        ];
        $selectedFilterLabels = $categories
            ->whereIn('id', $selectedCategories)
            ->map(fn (Category $category): string => 'Kategori: '.$category->name)
            ->concat($selectedDistricts->map(fn (string $district): string => 'Lokasi: '.$district))
            ->concat($priceRanges->map(fn (string $price): string => $priceLabels[$price]))
            ->values();

        $tourisms = Tourism::published()
            ->with('category')
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews')
            ->when(filled($validated['q'] ?? null), function ($query) use ($validated): void {
                $term = '%'.trim($validated['q']).'%';
                $query->where(function ($builder) use ($term): void {
                    $builder->where('name', 'like', $term)
                        ->orWhere('district', 'like', $term)
                        ->orWhere('address', 'like', $term);
                });
            })
            ->when($selectedDistricts->isNotEmpty(), fn ($query) => $query->whereIn('district', $selectedDistricts))
            ->when($selectedCategories->isNotEmpty(), fn ($query) => $query->whereIn('category_id', $selectedCategories))
            ->when($priceRanges->isNotEmpty(), function ($query) use ($priceRanges): void {
                $query->where(function ($priceQuery) use ($priceRanges): void {
                    if ($priceRanges->contains('free')) {
                        $priceQuery->orWhere('ticket_price', 0);
                    }

                    if ($priceRanges->contains('under_10')) {
                        $priceQuery->orWhereBetween('ticket_price', [1, 9999]);
                    }

                    if ($priceRanges->contains('10_25')) {
                        $priceQuery->orWhereBetween('ticket_price', [10000, 25000]);
                    }

                    if ($priceRanges->contains('over_25')) {
                        $priceQuery->orWhere('ticket_price', '>', 25000);
                    }
                });
            })
            ->when(($validated['sort'] ?? 'popular') === 'rating', fn ($query) => $query->orderByDesc('approved_reviews_avg_rating'))
            ->when(($validated['sort'] ?? 'popular') === 'price_low', fn ($query) => $query->orderBy('ticket_price'))
            ->when(($validated['sort'] ?? 'popular') === 'price_high', fn ($query) => $query->orderByDesc('ticket_price'))
            ->when(($validated['sort'] ?? 'popular') === 'popular', fn ($query) => $query->orderByDesc('is_popular'))
            ->paginate(9)
            ->withQueryString();

        return view('tourism.index', [
            'tourisms' => $tourisms,
            'categories' => $categories,
            'districts' => Tourism::published()->select('district')->distinct()->orderBy('district')->pluck('district'),
            'selectedDistricts' => $selectedDistricts,
            'selectedCategories' => $selectedCategories,
            'selectedPrices' => $priceRanges,
            'selectedFilterLabels' => $selectedFilterLabels,
        ]);
    }

    public function createReview(Tourism $tourism): View
    {
        abort_unless($tourism->is_published, 404);
        abort_if(auth()->user()->isAdmin(), 403, 'Admin tidak dapat mengirim ulasan pengunjung.');

        return view('tourism.review', [
            'tourism' => $tourism,
            'myReview' => $tourism->reviews()->where('user_id', auth()->id())->first(),
        ]);
    }

    public function show(Tourism $tourism): View
    {
        abort_unless($tourism->is_published, 404);
        $tourism->load('category');
        $tourism->loadAvg('approvedReviews', 'rating');

        return view('tourism.show', [
            'tourism' => $tourism,
            'reviews' => $tourism->approvedReviews()->with('user')->latest()->paginate(6, ['*'], 'reviews_page'),
            'previousTourism' => Tourism::published()->where('id', '<', $tourism->id)->orderByDesc('id')->first(['name', 'slug']),
            'nextTourism' => Tourism::published()->where('id', '>', $tourism->id)->orderBy('id')->first(['name', 'slug']),
            'myReview' => auth()->check()
                ? $tourism->reviews()->where('user_id', auth()->id())->first()
                : null,
        ]);
    }

    public function storeReview(Request $request, Tourism $tourism): RedirectResponse
    {
        abort_unless($tourism->is_published, 404);
        abort_if($request->user()->isAdmin(), 403, 'Admin tidak dapat mengirim ulasan pengunjung.');

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        Review::updateOrCreate(
            ['tourism_id' => $tourism->id, 'user_id' => $request->user()->id],
            ['rating' => $validated['rating'], 'comment' => $validated['comment'], 'is_approved' => false],
        );

        return to_route('tourism.show', $tourism)->with('success', 'Terima kasih sudah berbagi pengalaman. Ulasan Anda akan ditampilkan setelah ditinjau.');
    }
}
