<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');
        $query = Question::query();

        if ($category) {
            $query->where('category', $category);
        }

        $categories = Question::select('category')->distinct()->pluck('category');
        $questions = $query->latest()->paginate(10);

        return view('admin.questions.index', compact('questions', 'categories', 'category'));
    }

    public function create()
    {
        return view('admin.questions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'question_text' => 'required|string|max:255',
            'category' => 'required|string|max:100',
        ]);

        Question::create($request->only('question_text', 'category'));
        return redirect()->route('admin.questions.index')->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function edit(Question $question)
    {
        return view('admin.questions.edit', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        $request->validate([
            'question_text' => 'required|string|max:255',
            'category' => 'required|string|max:100',
        ]);

        $question->update($request->only('question_text', 'category'));
        return redirect()->route('admin.questions.index')->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return redirect()->route('admin.questions.index')->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
