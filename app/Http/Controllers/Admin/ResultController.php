<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\User;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $query = Result::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%$search%"));
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $results = $query->latest()->paginate(10);
        return view('admin.results.index', compact('results'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        return view('admin.results.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'category' => 'required|string|max:100',
            'scores' => 'required|integer|min:0|max:100',
        ]);

        Result::create($request->all());

        return redirect()->route('admin.results.index')->with('success', 'Hasil tes berhasil ditambahkan.');
    }

    public function show(Result $result)
    {
        return view('admin.results.show', compact('result'));
    }

    public function edit(Result $result)
    {
        $users = User::orderBy('name')->get();
        return view('admin.results.edit', compact('result', 'users'));
    }

    public function update(Request $request, Result $result)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'category' => 'required|string|max:100',
            'scores' => 'required|integer|min:0|max:100',
        ]);

        $result->update($request->all());

        return redirect()->route('admin.results.index')->with('success', 'Hasil tes berhasil diperbarui.');
    }

    public function destroy(Result $result)
    {
        $result->delete();
        return redirect()->route('admin.results.index')->with('success', 'Data hasil tes berhasil dihapus.');
    }
}
