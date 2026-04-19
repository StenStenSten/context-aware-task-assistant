<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShoppingItem;
use Illuminate\Http\Request;

class ShoppingItemApiController extends Controller
{
    public function index(Request $request)
    {
        $items = ShoppingItem::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        return response()->json(['data' => $items]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        $item = ShoppingItem::create([
            'user_id' => $request->user()->id,
            'name' => $data['name'],
            'quantity' => $data['quantity'],
            'purchased' => false,
        ]);

        return response()->json($item, 201);
    }

    public function update(Request $request, ShoppingItem $shopping_item)
    {
        $this->authorizeItem($request, $shopping_item);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'quantity' => 'sometimes|required|integer|min:1',
            'purchased' => 'sometimes|boolean',
        ]);

        $shopping_item->update($data);

        return response()->json($shopping_item->fresh());
    }

    public function destroy(Request $request, ShoppingItem $shopping_item)
    {
        $this->authorizeItem($request, $shopping_item);
        $shopping_item->delete();

        return response()->json(['message' => 'Deleted']);
    }

    public function toggle(Request $request, ShoppingItem $shopping_item)
    {
        $this->authorizeItem($request, $shopping_item);
        $shopping_item->purchased = ! $shopping_item->purchased;
        $shopping_item->save();

        return response()->json($shopping_item->fresh());
    }

    private function authorizeItem(Request $request, ShoppingItem $item): void
    {
        abort_unless($item->user_id === $request->user()->id, 403);
    }
}
