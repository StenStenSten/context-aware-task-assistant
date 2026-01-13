<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShoppingItem;

class ShoppingListController extends Controller
{
    // Show all items
    public function index()
    {
        $items = ShoppingItem::orderBy('created_at', 'desc')->get();
        return view('shopping.index', compact('items'));
    }

    // Add a new item
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        ShoppingItem::create($request->all());

        return redirect()->back();
    }

    // Toggle purchased
    public function togglePurchased(ShoppingItem $item)
    {
        $item->purchased = !$item->purchased;
        $item->save();

        return redirect()->back();
    }

    // Delete an item
    public function destroy(ShoppingItem $item)
    {
        $item->delete();
        return redirect()->back();
    }
}
