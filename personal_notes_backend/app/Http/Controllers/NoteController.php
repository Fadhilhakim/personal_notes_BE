<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        return response()->json(Note::with('category')->get());
    }

    public function show($id)
    {
        return response()->json(Note::with('category')->findOrFail($id));
    }

    public function byCategory($categoryId)
    {
        return response()->json(Note::where('category_id', $categoryId)->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        return response()->json(Note::create($request->only('category_id', 'title', 'content')), 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|min:3',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        $note = Note::findOrFail($id);
        $note->update($request->only('category_id', 'title', 'content'));

        return response()->json($note);
    }

    public function destroy($id)
    {
        Note::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}