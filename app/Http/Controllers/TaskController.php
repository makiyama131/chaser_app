<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function store(Request $request, Customer $customer)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'due_date' => 'nullable|date',
        ]);

        $customer->tasks()->create([
            'title' => $request->title,
            'due_date' => $request->due_date,
            'user_id' => Auth::id(), // Assign to the logged-in user
        ]);

        return back()->with('success', 'タスクを追加しました。');
    }
}
