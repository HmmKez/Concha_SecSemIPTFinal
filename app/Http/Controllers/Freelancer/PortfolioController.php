<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class PortfolioController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $portfolios = Portfolio::where('user_id', auth()->id())
            ->latest()
            ->paginate(9);

        return view('freelancer.portfolio.index', compact('portfolios'));
    }

    public function create()
    {
        return view('freelancer.portfolio.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'required|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'project_url'  => 'nullable|url',
            'technologies' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('portfolios', 'public');
        }

        $validated['user_id'] = auth()->id();

        Portfolio::create($validated);

        return redirect()->route('freelancer.portfolio.index')
            ->with('success', 'Portfolio item added!');
    }

    public function show(Portfolio $portfolio)
    {
        return view('freelancer.portfolio.show', compact('portfolio'));
    }

    public function edit(Portfolio $portfolio)
    {
        $this->authorize('update', $portfolio);
        return view('freelancer.portfolio.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $this->authorize('update', $portfolio);

        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'required|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'project_url'  => 'nullable|url',
            'technologies' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($portfolio->image) {
                Storage::disk('public')->delete($portfolio->image);
            }
            $validated['image'] = $request->file('image')
                ->store('portfolios', 'public');
        }

        $portfolio->update($validated);

        return redirect()->route('freelancer.portfolio.index')
            ->with('success', 'Portfolio item updated!');
    }

    public function destroy(Portfolio $portfolio)
    {
        $this->authorize('delete', $portfolio);

        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();

        return redirect()->route('freelancer.portfolio.index')
            ->with('success', 'Portfolio item deleted.');
    }
}