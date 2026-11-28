<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PromoPlacement;
use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PromoController extends Controller
{
    public function index(Request $request): View
    {
        $placement = (string) $request->query('placement', '');
        $query = Promo::query()->ordered();

        if ($placement !== '' && PromoPlacement::tryFrom($placement) !== null) {
            $query->where('placement', $placement);
        }

        return view('admin.promos.index', [
            'promos' => $query->paginate(12)->withQueryString(),
            'placements' => PromoPlacement::cases(),
            'activePlacement' => $placement,
        ]);
    }

    public function create(): View
    {
        $nextOrder = ((int) Promo::query()->max('sort_order')) + 1;

        return view('admin.promos.create', [
            'placements' => PromoPlacement::cases(),
            'nextOrder' => $nextOrder,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'placement' => ['required', Rule::enum(PromoPlacement::class)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $path = $request->file('image')->store('promos', 'public');

        Promo::query()->create([
            'image' => $path,
            'placement' => $validated['placement'],
            'sort_order' => $validated['sort_order'],
        ]);

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Gambar promo Section 3 berhasil ditambahkan.');
    }

    public function edit(Promo $promo): View
    {
        return view('admin.promos.edit', [
            'promo' => $promo,
            'placements' => PromoPlacement::cases(),
        ]);
    }

    public function update(Request $request, Promo $promo): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'placement' => ['required', Rule::enum(PromoPlacement::class)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $path = $promo->image;
        if ($request->hasFile('image')) {
            if ($promo->hasLocalImage()) {
                Storage::disk('public')->delete($promo->image);
            }
            $path = $request->file('image')->store('promos', 'public');
        }

        $promo->update([
            'image' => $path,
            'placement' => $validated['placement'],
            'sort_order' => $validated['sort_order'],
        ]);

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Gambar promo Section 3 berhasil diperbarui.');
    }

    public function destroy(Promo $promo): RedirectResponse
    {
        if ($promo->hasLocalImage()) {
            Storage::disk('public')->delete($promo->image);
        }

        $promo->delete();

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Gambar promo Section 3 berhasil dihapus.');
    }
}
