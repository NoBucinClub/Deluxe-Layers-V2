<?php

namespace App\Http\Controllers;

use App\Models\PointTransaction;
use App\Models\Promotion;
use App\Models\PromotionUsage;
use App\Models\StoreSetting;
use App\Services\PointService;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function __construct(private PointService $points)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $promos = Promotion::query()
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->orderBy('points_cost')
            ->orderBy('name')
            ->get();

        return view('promos.index', [
            'points' => $this->points->balance($user),
            'promos' => $promos,
            'usedByMe' => PromotionUsage::where('user_id', $user->id)
                ->selectRaw('promotion_id, COUNT(*) as total')->groupBy('promotion_id')->pluck('total', 'promotion_id'),
            'usedByAll' => PromotionUsage::selectRaw('promotion_id, COUNT(*) as total')
                ->groupBy('promotion_id')->pluck('total', 'promotion_id'),
            'history' => PointTransaction::where('user_id', $user->id)->latest()->limit(20)->get(),
            'bonus' => (int) StoreSetting::get('points_order_bonus', 5),
            'step' => (int) StoreSetting::get('points_amount_step', 1000),
        ]);
    }
}
