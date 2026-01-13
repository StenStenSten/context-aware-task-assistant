import React, { useEffect, useState } from "react";
import axios from "axios";

export default function ShoppingList() {
  const [items, setItems] = useState([]);
  const [newName, setNewName] = useState("");
  const [newQuantity, setNewQuantity] = useState(1);

  useEffect(() => {
    axios.get("/shopping-list").then((res) => setItems(res.data));
  }, []);

  const addItem = async (e) => {
    e.preventDefault();
    if (!newName.trim()) return;

    const res = await axios.post("/shopping-list", {
      name: newName,
      quantity: newQuantity,
    });

    setItems([res.data, ...items]);
    setNewName("");
    setNewQuantity(1);
  };

  const togglePurchased = async (item) => {
    const res = await axios.patch(`/shopping-list/${item.id}/toggle`);
    setItems(items.map((i) => (i.id === item.id ? res.data : i)));
  };

  const deleteItem = async (item) => {
    await axios.delete(`/shopping-list/${item.id}`);
    setItems(items.filter((i) => i.id !== item.id));
  };

  return (
    <div className="max-w-md mx-auto bg-white p-6 rounded shadow mt-6">
      <h1 className="text-2xl font-bold mb-4">Shopping List</h1>

      <form onSubmit={addItem} className="mb-4 flex gap-2">
        <input
          type="text"
          value={newName}
          onChange={(e) => setNewName(e.target.value)}
          placeholder="Item name"
          className="border p-2 rounded flex-1"
        />
        <input
          type="number"
          value={newQuantity}
          min="1"
          onChange={(e) => setNewQuantity(e.target.value)}
          className="border p-2 w-20 rounded"
        />
        <button type="submit" className="bg-blue-500 text-white px-4 rounded">
          Add
        </button>
      </form>

      <ul>
        {items.map((item) => (
          <li
            key={item.id}
            className={`flex justify-between items-center mb-2 p-2 border rounded ${
              item.purchased ? "line-through text-gray-400" : ""
            }`}
          >
            <div>
              {item.name} (x{item.quantity})
            </div>
            <div className="flex gap-2">
              <button
                onClick={() => togglePurchased(item)}
                className={`text-white px-2 rounded ${
                  item.purchased ? "bg-yellow-500" : "bg-green-500"
                }`}
              >
                {item.purchased ? "Uncheck" : "Bought"}
              </button>
              <button
                onClick={() => deleteItem(item)}
                className="bg-red-500 text-white px-2 rounded"
              >
                Delete
              </button>
            </div>
          </li>
        ))}
      </ul>
    </div>
  );
}
