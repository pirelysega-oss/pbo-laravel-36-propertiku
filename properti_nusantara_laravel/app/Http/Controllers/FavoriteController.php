<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $favorites = Favorite::with(['property.category', 'property.location', 'property.agent'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(9);

        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Request $request, Property $property)
    {
        $favorite = Favorite::where('user_id', $request->user()->id)
            ->where('property_id', $property->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            return back()->with('success', 'Properti dihapus dari favorit.');
        }

        Favorite::create([
            'user_id' => $request->user()->id,
            'property_id' => $property->id,
        ]);

        return back()->with('success', 'Properti disimpan ke favorit.');
    }
}
