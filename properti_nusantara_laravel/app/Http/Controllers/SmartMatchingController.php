<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidPropertyOperationException;
use App\Models\Category;
use App\Models\Location;
use App\Services\SmartMatchingService;
use Illuminate\Http\Request;

class SmartMatchingController extends Controller
{
    public function index(Request $request, SmartMatchingService $service)
    {
        $criteria = $request->only([
            'min_budget',
            'max_budget',
            'type',
            'category_id',
            'city',
            'min_bedrooms',
            'min_bathrooms',
            'min_area',
        ]);

        $errorMessage = null;
        try {
            $result = $service->recommend($criteria);
        } catch (InvalidPropertyOperationException $e) {
            $errorMessage = $e->getMessage();
            $result = $service->recommend([]);
        }

        return view('smart-matching.index', [
            'criteria' => $criteria,
            'result' => $result,
            'errorMessage' => $errorMessage,
            'categories' => Category::orderBy('name')->get(),
            'cities' => Location::select('city')->distinct()->orderBy('city')->pluck('city'),
        ]);
    }
}

