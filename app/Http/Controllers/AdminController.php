<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\DigiflazzService;

class AdminController extends Controller
{
    protected $digiflazzService;

    public function __construct(DigiflazzService $digiflazzService)
    {
        $this->digiflazzService = $digiflazzService;
    }

    public function dashboard()
    {
        $balance = 0;
        try {
            $balanceData = $this->digiflazzService->checkBalance();
            $balance = $balanceData['deposit'] ?? 0;
        } catch (\Exception $e) {
            // Log error or set balance to 0/error message
            // For now, keep it 0 or handle gracefully
        }

        return view('admin.dashboard', compact('balance'));
    }

    public function users()
    {
        $users = \App\Models\User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function transactions()
    {
        $transactions = \App\Models\Transaction::with('user')->latest()->paginate(10);
        return view('admin.transactions.index', compact('transactions'));
    }

    public function updateTransactionStatus(Request $request, $id)
    {
        $transaction = \App\Models\Transaction::findOrFail($id);
        $transaction->update([
            'status' => $request->status
        ]);
        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }
}
