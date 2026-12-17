<?php

namespace App\Http\Controllers;

use App\Domain\Property\InstallmentCalculator;
use App\Exceptions\InvalidPropertyOperationException;
use App\Models\Category;
use App\Models\Location;
use App\Models\Property;
use App\Services\PropertyService;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['category', 'location', 'agent'])->where('status', 'tersedia');

        if ($request->filled('q')) {
            $keyword = '%' . trim((string) $request->q) . '%';
            $query->where(function ($sub) use ($keyword) {
                $sub->where('title', 'like', $keyword)
                    ->orWhere('description', 'like', $keyword)
                    ->orWhere('code', 'like', $keyword);
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('city')) {
            $query->whereHas('location', fn ($q) => $q->where('city', $request->city));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->max_price);
        }

        match ($request->input('sort')) {
            'termurah' => $query->orderBy('price', 'asc'),
            'termahal' => $query->orderBy('price', 'desc'),
            default => $query->latest(),
        };

        return view('properties.index', [
            'properties' => $query->paginate(9)->withQueryString(),
            'cities' => Location::select('city')->distinct()->orderBy('city')->pluck('city'),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Request $request, Property $property)
    {
        $property->load(['category', 'location', 'agent']);

        $dp = $request->filled('dp') ? (float) $request->input('dp') : 20.0;
        $rate = $request->filled('rate') ? (float) $request->input('rate') : 8.0;
        $years = $request->filled('years') ? (int) $request->input('years') : 15;

        $simulationError = null;
        try {
            $simulation = InstallmentCalculator::simulate((float) $property->price, $dp, $rate, $years);
        } catch (InvalidPropertyOperationException $e) {
            $simulationError = $e->getMessage();
            $simulation = InstallmentCalculator::simulate((float) $property->price);
        }

        return view('properties.show', [
            'property' => $property,
            'isFavorited' => $property->isFavoritedBy($request->user()),
            'simulation' => $simulation,
            'simulationError' => $simulationError,
        ]);
    }

    public function adminIndex(Request $request)
    {
        $query = Property::with(['category', 'location', 'agent']);

        if ($request->filled('q')) {
            $keyword = '%' . trim((string) $request->q) . '%';
            $query->where(function ($sub) use ($keyword) {
                $sub->where('title', 'like', $keyword)
                    ->orWhere('code', 'like', $keyword);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('admin.properties.index', [
            'properties' => $query->latest()->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.properties.form', [
            'property' => new Property(),
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('city')->get(),
        ]);
    }

    public function store(Request $request, PropertyService $service)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'price' => 'required|numeric|min:1',
            'type' => 'required|in:dijual,disewa',
            'status' => 'required|in:tersedia,terjual,disewa',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'area' => 'nullable|numeric|min:1',
            'image_url' => 'nullable|url',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
        ]);

        try {
            $service->create($data, (int) $request->user()->id);
        } catch (InvalidPropertyOperationException $e) {
            return back()->withInput()->withErrors(['title' => $e->getMessage()]);
        }

        return redirect()->route('admin.properti.index')->with('success', 'Properti berhasil ditambahkan.');
    }

    public function edit(Property $property)
    {
        return view('admin.properties.form', [
            'property' => $property,
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('city')->get(),
        ]);
    }

    public function update(Request $request, Property $property, PropertyService $service)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'price' => 'required|numeric|min:1',
            'type' => 'required|in:dijual,disewa',
            'status' => 'required|in:tersedia,terjual,disewa',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'area' => 'nullable|numeric|min:1',
            'image_url' => 'nullable|url',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
        ]);

        try {
            $service->update($property, $data);
        } catch (InvalidPropertyOperationException $e) {
            return back()->withInput()->withErrors(['title' => $e->getMessage()]);
        }

        return redirect()->route('admin.properti.index')->with('success', 'Properti berhasil diperbarui.');
    }

    public function destroy(Property $property)
    {
        $property->delete();

        return redirect()->route('admin.properti.index')->with('success', 'Properti berhasil dihapus.');
    }
}
