<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Cage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class AnimalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $animals = Animal::with('cage')->get();
        return view('animals.index', compact('animals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $cages = Cage::all();
        return view('animals.create', compact('cages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'species' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cage_id' => 'required|exists:cages,id',
        ]);

        $cage = Cage::findOrFail($request->cage_id);
        
        if (!$cage->hasAvailableSpace()) {
            return back()->withErrors(['cage_id' => 'В этой клетке нет свободного места!']);
        }

        $data = $request->all();

        // Обработка загрузки изображения
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('animals', 'public');
            $data['image'] = $imagePath;
        }

        Animal::create($data);

        return redirect()->route('animals.index')
            ->with('success', 'Животное успешно добавлено!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $animal = Animal::with('cage')->findOrFail($id);
        return view('animals.show', compact('animal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $animal = Animal::findOrFail($id);
        $cages = Cage::all();
        return view('animals.edit', compact('animal', 'cages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $animal = Animal::findOrFail($id);
        
        $request->validate([
            'species' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cage_id' => 'required|exists:cages,id',
        ]);

        $cage = Cage::findOrFail($request->cage_id);
        
        // Проверяем, есть ли место в новой клетке (если клетка изменилась)
        if ($animal->cage_id != $request->cage_id && !$cage->hasAvailableSpace()) {
            return back()->withErrors(['cage_id' => 'В этой клетке нет свободного места!']);
        }

        $data = $request->except('image');

        // Обработка загрузки нового изображения
        if ($request->hasFile('image')) {
            // Удаляем старое изображение
            if ($animal->image) {
                Storage::disk('public')->delete($animal->image);
            }
            
            $imagePath = $request->file('image')->store('animals', 'public');
            $data['image'] = $imagePath;
        }

        $animal->update($data);

        return redirect()->route('animals.index')
            ->with('success', 'Информация о животном успешно обновлена!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $animal = Animal::findOrFail($id);
        
        // Удаляем изображение при удалении животного
        if ($animal->image) {
            Storage::disk('public')->delete($animal->image);
        }
        
        $animal->delete();

        return redirect()->route('animals.index')
            ->with('success', 'Животное успешно удалено!');
    }
}
