<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Favorite;
use App\Models\Inquiry;
use App\Models\Location;
use App\Models\Property;
use App\Models\Transaction;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, ReportService $reportService)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return view('dashboard', [
                'isAdmin' => true,
                'propertyCount' => Property::count(),
                'availableCount' => Property::where('status', 'tersedia')->count(),
                'categoryCount' => Category::count(),
                'locationCount' => Location::count(),
                'agentCount' => User::count(),
                'inquiryCount' => Inquiry::count(),
                'pendingInquiryCount' => Inquiry::where('status', 'menunggu')->count(),
                'transactionCount' => Transaction::count(),
                'latest' => Property::with(['category', 'location'])->latest()->take(5)->get(),
                'recentInquiries' => Inquiry::with(['user', 'property'])->latest()->take(5)->get(),
            ]);
        }

        $userReport = $reportService->forRole('user');

        return view('dashboard', [
            'isAdmin' => false,
            'availableCount' => Property::where('status', 'tersedia')->count(),
            'favoriteCount' => Favorite::where('user_id', $user->id)->count(),
            'myInquiryCount' => Inquiry::where('user_id', $user->id)->count(),
            'myTransactionCount' => Transaction::where('user_id', $user->id)->count(),
            'userReport' => $userReport,
            'myFavorites' => Favorite::with(['property.location', 'property.category'])
                ->where('user_id', $user->id)
                ->latest()
                ->take(4)
                ->get(),
            'myInquiries' => Inquiry::with(['property.location'])
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
