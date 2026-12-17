<?php

namespace App\Http\Controllers;

use App\Domain\Property\PropertyInquiry;
use App\Exceptions\InvalidPropertyOperationException;
use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $inquiries = Inquiry::with(['property.location', 'property.category'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('inquiries.index', compact('inquiries'));
    }

    public function store(Request $request, Property $property)
    {
        $data = $request->validate([
            'visit_date' => 'required|date|after_or_equal:today',
            'message' => 'nullable|string|max:1000',
        ]);

        try {
            if ($property->status !== 'tersedia') {
                throw new InvalidPropertyOperationException('Properti ini sedang tidak tersedia untuk survei.');
            }

            (new PropertyInquiry($property->id, $request->user()->id, $data['visit_date']))->validate();

            Inquiry::create([
                'user_id' => $request->user()->id,
                'property_id' => $property->id,
                'visit_date' => $data['visit_date'],
                'message' => $data['message'] ?? null,
                'status' => 'menunggu',
            ]);

            return back()->with('success', 'Pengajuan survei berhasil dikirim.');
        } catch (InvalidPropertyOperationException $e) {
            return back()->withInput()->withErrors(['visit_date' => $e->getMessage()]);
        }
    }

    public function destroy(Request $request, Inquiry $inquiry)
    {
        abort_if($inquiry->user_id !== $request->user()->id, 403, 'Anda tidak berhak membatalkan survei ini.');

        $inquiry->delete();

        return redirect()->route('inquiries.index')->with('success', 'Pengajuan survei dibatalkan.');
    }
}
