<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $accounts = $request->user()->accounts()->orderBy('name')->get()->each->loadBalance();

        return view('accounts.index', ['accounts' => $accounts, 'total' => $accounts->sum('balance')]);
    }

    public function create(): View
    {
        return view('accounts.form', ['account' => new Account(['type' => 'checking', 'opening_balance' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->accounts()->create($this->validated($request));

        return redirect()->route('accounts.index')->with('status', __('Account created.'));
    }

    public function edit(Request $request, Account $account): View
    {
        $this->authorizeOwner($request, $account);

        return view('accounts.form', ['account' => $account]);
    }

    public function update(Request $request, Account $account): RedirectResponse
    {
        $this->authorizeOwner($request, $account);
        $account->update($this->validated($request));

        return redirect()->route('accounts.index')->with('status', __('Account updated.'));
    }

    public function destroy(Request $request, Account $account): RedirectResponse
    {
        $this->authorizeOwner($request, $account);

        if ($request->user()->accounts()->count() === 1) {
            return back()->withErrors(['account' => __('You need at least one account.')]);
        }

        $account->delete(); // the model removes its transactions too

        return back()->with('status', __('Account and its transactions deleted.'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'type' => ['required', Rule::in(array_keys(Account::TYPES))],
            'opening_balance' => ['required', 'numeric', 'min:-9999999999', 'max:9999999999'],
        ]);
    }

    private function authorizeOwner(Request $request, Account $account): void
    {
        abort_unless((string) $account->user_id === (string) $request->user()->id, 403);
    }
}
