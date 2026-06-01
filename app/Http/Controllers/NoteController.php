<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Http\Requests\StoreNoteRequest;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::all()->sortByDesc('created_at');
        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(StoreNoteRequest $request)
    {
        // Logic to store a new note
        Note::create($request->only('title', 'content'));

        return redirect()->route('notes.index')->with('success', 'Note created successfully!'); 
    }

    public function show($id)
    {
        return view('notes.show', compact('id'));
    }

    public function edit($id)
    {
        $note = Note::findOrFail($id);
        return view('notes.edit', compact('note'));
    }

    public function update(StoreNoteRequest $request, $id)
    {
        // Logic to update the note
        $note = Note::findOrFail($id);
        $note->update($request->only('title', 'content'));

        return redirect()->route('notes.index')->with('success', 'Note updated successfully!');
    }

    public function destroy($id)
    {
        // Logic to delete the note
        $note = Note::findOrFail($id);
        $note->delete();

        return redirect()->route('notes.index')->with('success', 'Note deleted successfully!');
    }
}
