<?php

namespace App\Http\Controllers;

use App\Models\ShoppingItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShoppingListController extends Controller
{
    public function showPage()
    {
        $items = ShoppingItem::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('shopping.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        ShoppingItem::create([
            'user_id' => Auth::id(),
            'name' => $data['name'],
            'quantity' => $data['quantity'],
            'purchased' => false,
        ]);

        return redirect()->back();
    }

    public function togglePurchased(ShoppingItem $item)
    {
        abort_unless($item->user_id === Auth::id(), 403);

        $item->purchased = ! $item->purchased;
        $item->save();

        return redirect()->back();
    }

    public function destroy(ShoppingItem $item)
    {
        abort_unless($item->user_id === Auth::id(), 403);

        $item->delete();

        return redirect()->back();
    }
}
