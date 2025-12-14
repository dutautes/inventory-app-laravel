<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::with('category')->get();
        return view('items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('items.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|string',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        try {
            if ($request->hasFile('cover_image')) {
                $validated['cover_image'] = $request->file('cover_image')->store('cover_images', 'public');
            }

            Item::create($validated);

            return redirect()->route('items.index')->with('success', 'item created successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to create item: ' . $e->getMessage());
            return redirect()->route('items.create')->with('error', 'Failed to create item. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        try {
            return view('items.show', compact('item'));
        } catch (\Exception $e) {
            Log::error('Failed to retrieve item: ' . $e->getMessage());
            return redirect()->route('items.index')->with('error', 'Failed to retrieve item. Please try again.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $categories = Category::all();
        return view('items.edit', compact('item', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|string',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        try {
            if ($request->hasFile('cover_image')) {
                // Delete the old cover image if it exists
                if ($item->cover_image) {
                    Storage::disk('public')->delete($item->cover_image);
                }
                $validated['cover_image'] = $request->file('cover_image')->store('cover_images', 'public');
            }

            $item->update($validated);

            return redirect()->route('items.index')->with('success', 'item updated successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to update item: ' . $e->getMessage());
            return redirect()->route('items.edit', $item->id)->with('error', 'Failed to update item. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        try {
            // Delete the cover image if it exists
            if ($item->cover_image) {
                Storage::disk('public')->delete($item->cover_image);
            }

            $item->delete();

            return redirect()->route('items.index')->with('success', 'item deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to delete item: ' . $e->getMessage());
            return redirect()->route('items.index')->with('error', 'Failed to delete item. Please try again.');
        }
    }

    public function welcome(Request $request)
    {
        try {
            $search = $request->input('search');
            $items = Item::when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%");
            })->get();

            return view('welcome', compact('items', 'search'));
        } catch (\Exception $e) {
            Log::error('Failed to load welcome page: ' . $e->getMessage());
            return redirect()->route('items.index')->with('error', 'Failed to load items. Please try again.');
        }
    }

    public function showUser($id)
    {
        $item = Item::with('category')->findOrFail($id);
        return view('items.showuser', compact('item'));
    }
}
