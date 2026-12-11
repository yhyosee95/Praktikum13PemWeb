<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Menampilkan semua daftar task di halaman utama
    public function index()
    {
        $tasks = Task::orderBy('created_at', 'desc')->get();
        return view('index', compact('tasks'));
    }

    // Menyimpan task baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Task::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return redirect('/')->with('success', 'Tugas berhasil ditambahkan.');
    }

    // Menampilkan halaman form edit berdasarkan ID task
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('edit', compact('task'));
    }

    // Memperbarui data task yang dipilih
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,completed',
        ]);

        $task = Task::findOrFail($id);
        $task->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect('/')->with('success', 'Tugas berhasil diperbarui.');
    }

    // Menghapus data task yang dipilih
    public function delete($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect('/')->with('success', 'Tugas berhasil dihapus.');
    }
}