<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    public function index()
    {
        // Mengambil todo khusus milik pengguna yang sedang login
        $todos = Auth::user()->todos()->latest()->get();
        return view('index', compact('todos'));
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255']);

        Auth::user()->todos()->create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function update(Request $request, Todo $todo)
    {
        // Memastikan pengguna hanya bisa mengubah todo miliknya sendiri
        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }

        $todo->update([
            'is_completed' => $request->has('is_completed')
        ]);

        return redirect()->back();
    }

    public function destroy(Todo $todo)
    {
        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }
        $todo->delete();
        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }

    public function updateStatus(Request $request, Todo $todo)
    {
        // Memastikan pengguna hanya bisa mengubah tugas miliknya sendiri
        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }

        // Jika checkbox kosong (uncheck), maka is_completed otomatis diisi false (0) alias PENDING
        $todo->update([
            'is_completed' => $request->has('is_completed') ? true : false
        ]);

        return redirect()->back();
    }
}
