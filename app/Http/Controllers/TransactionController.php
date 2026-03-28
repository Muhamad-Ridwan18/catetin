<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $transactions = Transaction::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate(20);

        return view('transactions.index', [
            'transactions' => $transactions,
            'categories' => config('finance.categories', []),
        ]);
    }

    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $transaction = Transaction::query()->create($data);

        return response()->json([
            'success' => true,
            'data' => $this->transactionPayload($transaction),
        ]);
    }

    public function destroy(Request $request, Transaction $transaction): JsonResponse
    {
        if ((int) $transaction->user_id !== (int) $request->user()->id) {
            abort(403);
        }

        $transaction->delete();

        return response()->json(['success' => true]);
    }

    private function transactionPayload(Transaction $t): array
    {
        $cats = config('finance.categories', []);

        return [
            'id' => $t->id,
            'type' => $t->type,
            'amount' => (string) $t->amount,
            'category' => $t->category,
            'category_label' => $cats[$t->category] ?? $t->category,
            'note' => $t->note,
            'occurred_at' => $t->occurred_at->format('Y-m-d'),
            'occurred_at_label' => $t->occurred_at->format('M j, Y'),
        ];
    }
}
