<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use App\Models\Category;


class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::all();
        return view('backend.book.list', compact('items'));
        $query = Item::query();

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        return response()->json($query->get());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('backend.item.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'itemName' => 'required|string|max:100|min:3',
            'itemPrice' => 'required|numeric',
            'itemCategory' => 'required|exists:categories,id',
            'itemImage' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'itemDescription' => 'required|string',
        ]);

        $item = new Item();
        $item->name = $request->itemName;
        $item->price = $request->itemPrice;
        $item->category_id = $request->itemCategory;
        $item->description = $request->itemDescription;

        if ($request->hasFile('itemImage')) {
            $image = $request->file('itemImage');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $uploadPath = public_path('images/items');
            $image->move($uploadPath, $imageName);
            $item->image = 'images/items/' . $imageName;
        }

        $item->save();

        return redirect()->route('items.index')->with('success', 'Item created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        $item->load('category');
        
         return view('backend.item.detail',compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {   
        $categories = Category::all();
        return view('backend.item.edit', compact('item', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'itemName' => 'required|string|max:100|min:3',
            'itemPrice' => 'required|numeric',
            'itemCategory' => 'required|exists:categories,id',
            'itemImage' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'itemDescription' => 'required|string',
        ]);

        // $book = new Book();
        $item->name = $request->itemName;
        $item->price = $request->itemPrice;
        $item->category_id = $request->itemCategory;
        $item->description = $request->itemDescription;

        if ($request->hasFile('itemImage')) {
            // Delete the old image if it exists
            if ($item->image && file_exists(public_path($item->image))) {
                unlink(public_path($item->image));
            }

            // Upload the new image
            $image = $request->file('itemImage');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $uploadPath = public_path('images/items');
            $image->move($uploadPath, $imageName);
            $item->image = 'images/items/' . $imageName;
        }

        $item->save();

        return redirect()->route('items.index')->with('success', 'Item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        if($item->image && file_exists(public_path($item->image))){
            unlink(public_path($item->image));
        }
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Item deleted successfully');
    }
}