<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(Request $request): View
    {
        $categories = $request->user()->categories()->orderBy('kind')->orderBy('name')->get();
        $categories->each(fn (Category $c) => $c->used = $c->transactions()->count());

        return view('settings', ['user' => $request->user(), 'categories' => $categories]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->user()->update($request->validate([
            'name' => ['required', 'string', 'max:80'],
            'monthly_limit' => ['required', 'numeric', 'min:0', 'max:9999999999'],
        ]));

        return back()->with('status', __('Settings saved.'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'category_name' => ['required', 'string', 'max:40', function (string $attribute, mixed $value, Closure $fail) use ($user) {
                if ($user->categories()->where('name', $value)->exists()) {
                    $fail(__('You already have a category with this name.'));
                }
            }],
            'kind' => ['required', Rule::in(Category::KINDS)],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $user->categories()->create([
            'name' => $data['category_name'],
            'kind' => $data['kind'],
            'color' => $data['color'],
        ]);

        return back()->with('status', __('Category added.'));
    }

    public function destroyCategory(Request $request, Category $category): RedirectResponse
    {
        abort_unless((string) $category->user_id === (string) $request->user()->id, 403);
        $category->delete(); // the model un-categorises its transactions

        return back()->with('status', __('Category removed.'));
    }
}
