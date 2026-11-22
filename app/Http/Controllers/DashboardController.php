<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $start = now()->startOfMonth()->subMonths(11);

        // One query for the last 12 months, then grouped in PHP.
        $rows = $user->transactions()
            ->with('category')
            ->where('status', '!=', 'failed')
            ->where('occurred_on', '>=', $start)
            ->get();

        $byMonth = $rows->groupBy(fn ($t) => $t->occurred_on->format('Y-m'));
        $sum = fn (string $month, string $type) => round(
            (float) ($byMonth->get($month)?->where('type', $type)->sum('amount') ?? 0), 2
        );

        $labels = $income = $expenses = [];
        for ($i = 0; $i < 12; $i++) {
            $month = $start->copy()->addMonths($i);
            $labels[] = $month->translatedFormat('M');
            $income[] = $sum($month->format('Y-m'), 'income');
            $expenses[] = $sum($month->format('Y-m'), 'expense');
        }

        $thisIncome = $income[11];
        $thisExpense = $expenses[11];
        $change = fn (float $now, float $before) => $before > 0 ? round(($now - $before) / $before * 100, 1) : null;

        $categories = ($byMonth->get(now()->format('Y-m')) ?? collect())
            ->where('type', 'expense')
            ->groupBy(fn ($t) => $t->category?->name ?? __('Uncategorised'))
            ->map(fn ($group, $name) => [
                'name' => $name,
                'color' => $group->first()->category?->color ?? '#94a3b8',
                'total' => round((float) $group->sum('amount'), 2),
            ])
            ->sortByDesc('total')
            ->values()
            ->take(6);

        $accounts = $user->accounts()->orderBy('name')->get()->each->loadBalance();
        $limit = (float) $user->monthly_limit;

        return view('dashboard', [
            'labels' => $labels,
            'incomeSeries' => $income,
            'expenseSeries' => $expenses,
            'thisIncome' => $thisIncome,
            'thisExpense' => $thisExpense,
            'incomeChange' => $change($thisIncome, $income[10]),
            'expenseChange' => $change($thisExpense, $expenses[10]),
            'savingsRate' => $thisIncome > 0 ? round(($thisIncome - $thisExpense) / $thisIncome * 100) : null,
            'categories' => $categories,
            'accounts' => $accounts,
            'netWorth' => $accounts->sum('balance'),
            'limit' => $limit,
            'limitUsed' => $limit > 0 ? min(100, round($thisExpense / $limit * 100)) : 0,
            'recent' => $user->transactions()
                ->with(['account', 'toAccount', 'category'])
                ->orderBy('occurred_on', 'desc')->orderBy('created_at', 'desc')
                ->take(7)->get(),
        ]);
    }
}
