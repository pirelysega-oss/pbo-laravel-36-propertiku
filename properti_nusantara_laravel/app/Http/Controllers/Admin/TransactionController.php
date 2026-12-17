<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\InvalidPropertyOperationException;
use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Transaction;
use App\Models\User;
use App\Services\TransactionService;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['property.location', 'user'])->latest()->paginate(15);

        return view('admin.transactions.index', compact('transactions'));
    }

    public function create()
    {
        return view('admin.transactions.form', [
            'transaction' => new Transaction(),
            'properties' => Property::orderBy('title')->get(),
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, TransactionService $service)
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'status' => 'required|in:proses,selesai,batal',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $service->create($data);
        } catch (InvalidPropertyOperationException $e) {
            return back()->withInput()->withErrors(['property_id' => $e->getMessage()]);
        }

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dicatat.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['property.location', 'property.category', 'user']);

        return view('admin.transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        return view('admin.transactions.form', [
            'transaction' => $transaction,
            'properties' => Property::orderBy('title')->get(),
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Transaction $transaction, TransactionService $service)
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'status' => 'required|in:proses,selesai,batal',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $service->update($transaction, $data);
        } catch (InvalidPropertyOperationException $e) {
            return back()->withInput()->withErrors(['status' => $e->getMessage()]);
        }

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
