<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = \App\Models\Transaction::with('user')->latest()->paginate(10);
        return view('admin.transactions.index', compact('transactions'));
    }

    public function create()
    {
        $users = \App\Models\User::all();
        return view('admin.transactions.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_code' => 'required|string',
            'amount' => 'required|numeric',
            'payment_status' => 'required|string',
            'payment_method' => 'required|string',
            'status' => 'required|string',
        ]);

        \App\Models\Transaction::create($request->all());

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dibuat.');
    }

    public function show(string $id)
    {
        // Not used for now
    }

    public function edit(string $id)
    {
        $transaction = \App\Models\Transaction::findOrFail($id);
        $users = \App\Models\User::all();
        return view('admin.transactions.edit', compact('users', 'transaction'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'product_code' => 'required|string',
            'amount' => 'required|numeric',
            'payment_status' => 'required|string',
            'payment_method' => 'required|string',
            'status' => 'required|string',
        ]);

        $transaction = \App\Models\Transaction::findOrFail($id);
        $transaction->update($request->all());

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $transaction = \App\Models\Transaction::findOrFail($id);
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
