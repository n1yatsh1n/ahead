<?php

namespace App\Http\Controllers;

use App\Models\Cage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $cages = Cage::with('animals')->get();
        return view('cages.index', compact('cages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('cages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
        ]);

        Cage::create($request->all());

        return redirect()->route('cages.index')
            ->with('success', 'Клетка успешно создана!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $cage = Cage::with('animals')->findOrFail($id);
        return view('cages.show', compact('cage'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $cage = Cage::findOrFail($id);
        return view('cages.edit', compact('cage'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $cage = Cage::with('animals')->findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:' . $cage->animals->count(),
        ]);

        $cage->update($request->all());

        return redirect()->route('cages.index')
            ->with('success', 'Клетка успешно обновлена!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $cage = Cage::with('animals')->findOrFail($id);
        
        if ($cage->animals->count() > 0) {
            return redirect()->route('cages.index')
                ->with('error', 'Нельзя удалить клетку, в которой есть животные!');
        }

        $cage->delete();

        return redirect()->route('cages.index')
            ->with('success', 'Клетка успешно удалена!');
    }
}
