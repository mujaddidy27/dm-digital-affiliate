<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AffiliateProductController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = Product::where('user_id', Auth::id())
            ->whereNotNull('affiliate_url')
            ->where('affiliate_url', '!=', '');

        $totalAffiliateProducts = (clone $baseQuery)->count();

        $activeAffiliateProducts = (clone $baseQuery)
            ->where('status', 'active')
            ->count();

        $averageCommission = (clone $baseQuery)
            ->avg('commission_rate') ?? 0;

        $products = (clone $baseQuery)
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($request->platform, function ($query, $platform) {
                $query->where('platform', $platform);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('affiliate-products.index', compact(
            'products',
            'totalAffiliateProducts',
            'activeAffiliateProducts',
            'averageCommission'
        ));
    }
}
