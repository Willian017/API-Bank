<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Transaction\StoreRequest;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $per_page = $request->query('per_page',10);
        $transactions = Transaction::paginate($per_page);

        if($transactions->count() === 0)
            return response()->noContent(404);

        return response()->json($transactions);
    }

    public function show(Transaction $transaction)
    {
        return response()->json($transaction);
    }

    public function showSend(User $user, Request $request)
    {
        $per_page = $request->query('per_page',10);

        $transactions = $user->sentTransactions();

        if($transactions->count() === 0)
                return response()->noContent(404);

        $transactions = $transactions->paginate($per_page);

        return response()->json($transactions);
    }

    public function showRecive(User $user, Request $request)
    {
        $per_page = $request->query('per_page',10);
        $transactions = $user->receivedTransactions();

        if($transactions->count() === 0)
                return response()->noContent(404);
            
        $transactions = $transactions->paginate($per_page);

        return response()->json($transactions);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $sender = User::where('id', $data['user_sender'])->lockForUpdate()->first();
        $reciver = User::where('id', $data['user_reciver'])->lockForUpdate()->first();

        if($sender->balance < $data['value'])
            return response()->json([
                'message' => 'Insufficient balance'
            ],400);

        try
        {
            $transaction = DB::transaction(function () use ($sender, $reciver, $data){
                $sender->decrement('balance', $data['value']);
                $reciver->increment('balance', $data['value']);

                return Transaction::create($data);
            });

            return response()->json($transaction, 201);

        } 
        catch (\Exception $e)
        {
            return response()->json([
                'message' => 'Transaction failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // public function update(Transaction $transaction, Request $request)
    // {
    //     $transaction->update($request->validated());

    //     return response()->json($transaction);
    // }

    // public function destroy(Transaction $transaction)
    // {
    //     $transaction->delete();

    //     return response()->noContent();
    // }
}
