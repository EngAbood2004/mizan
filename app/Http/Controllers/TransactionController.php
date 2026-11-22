<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $user = $request->user();

        $live = fn (string $type) => (float) $user->transactions()->filter($filters)
            ->where('type', $type)->where('status', '!=', 'failed')->sum('amount');

        return view('transactions.index', [
            'filters' => $filters,
            'transactions' => $user->transactions()->filter($filters)
                ->with(['account', 'toAccount', 'category'])
                ->orderBy('occurred_on', 'desc')->orderBy('created_at', 'desc')
                ->paginate(15)->withQueryString(),
            'totals' => ['income' => $live('income'), 'expense' => $live('expense')],
            'accounts' => $user->accounts()->orderBy('name')->get(),
            'categories' => $user->categories()->orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->form($request, new Transaction([
            'type' => 'expense', 'status' => 'completed', 'channel' => 'card', 'occurred_on' => now(),
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->transactions()->create($this->validated($request));

        return redirect()->route('transactions.index')->with('status', __('Transaction added.'));
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        $this->authorizeOwner($request, $transaction);

        return $this->form($request, $transaction);
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeOwner($request, $transaction);
        $transaction->update($this->validated($request));

        return redirect()->route('transactions.index')->with('status', __('Transaction updated.'));
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeOwner($request, $transaction);
        $transaction->delete();

        return back()->with('status', __('Transaction deleted.'));
    }

    /** CSV of whatever the current filters show. */
    public function export(Request $request): StreamedResponse
    {
        $query = $request->user()->transactions()
            ->filter($this->filters($request))
            ->with(['account', 'toAccount', 'category'])
            ->orderBy('occurred_on', 'desc')->orderBy('created_at', 'desc');

        $headings = array_map('__', [
            'Date', 'Reference', 'Merchant', 'Type', 'Category', 'Account',
            'To account', 'Channel', 'Status', 'Amount', 'Note',
        ]);

        // Stop spreadsheet apps from running a cell that starts with a formula character.
        $safe = fn (?string $v) => $v !== null && preg_match('/^[=+\-@]/', $v) ? "'".$v : $v;

        return response()->streamDownload(function () use ($query, $headings, $safe) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 mark so Excel shows Arabic, Chinese… correctly
            fputcsv($out, $headings, ',', '"', '\\');

            $query->chunk(500, function ($transactions) use ($out, $safe) {
                foreach ($transactions as $t) {
                    fputcsv($out, [
                        $t->occurred_on->format('Y-m-d'),
                        $t->reference,
                        $safe($t->merchant),
                        $t->type_label,
                        $safe($t->category?->name),
                        $safe($t->account?->name),
                        $safe($t->toAccount?->name),
                        $t->channel_label,
                        $t->status_label,
                        ($t->type === 'expense' ? '-' : '').number_format((float) $t->amount, 2, '.', ''),
                        $safe($t->note),
                    ], ',', '"', '\\');
                }
            });

            fclose($out);
        }, 'transactions-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function form(Request $request, Transaction $transaction): View
    {
        $user = $request->user();

        return view('transactions.form', [
            'transaction' => $transaction,
            'accounts' => $user->accounts()->orderBy('name')->get(),
            'categories' => $user->categories()->orderBy('name')->get()->groupBy('kind'),
        ]);
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(Transaction::TYPES)],
            'status' => ['nullable', Rule::in(Transaction::STATUSES)],
            'account' => ['nullable', 'string', 'max:40'],
            'category' => ['nullable', 'string', 'max:40'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);
    }

    private function validated(Request $request): array
    {
        $user = $request->user();

        // MongoDB ids are strings; this checks the id belongs to the signed-in user.
        $own = fn (string $relation) => function (string $attribute, mixed $value, Closure $fail) use ($user, $relation) {
            if (! is_string($value) || ! $user->{$relation}()->whereKey($value)->exists()) {
                $fail(__('This selection is not valid.'));
            }
        };

        $data = $request->validate([
            'type' => ['required', Rule::in(Transaction::TYPES)],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999'],
            'merchant' => ['required', 'string', 'max:120'],
            'account_id' => ['required', $own('accounts')],
            'to_account_id' => ['nullable', 'required_if:type,transfer', 'different:account_id', $own('accounts')],
            'category_id' => ['nullable', $own('categories')],
            'channel' => ['required', Rule::in(array_keys(Transaction::CHANNELS))],
            'status' => ['required', Rule::in(Transaction::STATUSES)],
            'occurred_on' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'to_account_id.required_if' => __('Choose the account the money is moving to.'),
            'to_account_id.different' => __('A transfer needs two different accounts.'),
        ]);

        // A transfer has a destination and no category; everything else is the reverse.
        if ($data['type'] === 'transfer') {
            $data['category_id'] = null;
        } else {
            $data['to_account_id'] = null;
        }

        return $data;
    }

    private function authorizeOwner(Request $request, Transaction $transaction): void
    {
        abort_unless((string) $transaction->user_id === (string) $request->user()->id, 403);
    }
}
