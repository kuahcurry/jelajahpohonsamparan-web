<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NotesController extends Controller
{
    // Show password verification page
    public function showPasswordPage()
    {
        return view('notes.password');
    }

    // Verify password
    public function verifyPassword(Request $request)
    {
        $request->validate([
            'answer' => 'required|string'
        ]);

        $answer = strtolower(trim($request->answer));
        
        if ($answer === 'little elephant') {
            // Set session for 2 days
            $request->session()->put('elephant_access', true);
            $request->session()->put('elephant_access_time', now()->addDays(2));
            
            return redirect()->route('notes.cake');
        }

        return back()->with('error', 'Incorrect answer. Think carefully about what brings you joy! 🌻');
    }

    // Show birthday cake page
    public function showCake(Request $request)
    {
        // Check if user has access
        if (!$request->session()->has('elephant_access')) {
            return redirect()->route('notes.password');
        }

        // Check if session expired
        $accessTime = $request->session()->get('elephant_access_time');
        if ($accessTime && now()->gt($accessTime)) {
            $request->session()->forget(['elephant_access', 'elephant_access_time']);
            return redirect()->route('notes.password')->with('error', 'Your access has expired. Please verify again! 🐘');
        }

        return view('notes.cake');
    }

    // Display timeline notes (public with session check)
    public function index(Request $request)
    {
        // Check if user has access
        if (!$request->session()->has('elephant_access')) {
            return redirect()->route('notes.password');
        }

        // Check if session expired
        $accessTime = $request->session()->get('elephant_access_time');
        if ($accessTime && now()->gt($accessTime)) {
            $request->session()->forget(['elephant_access', 'elephant_access_time']);
            return redirect()->route('notes.password')->with('error', 'Your access has expired. Please verify again! 🐘');
        }

        $notes = Note::orderBy('note_date', 'desc')->get();
        return view('notes.timeline', compact('notes'));
    }

    // Admin API endpoints
    public function apiIndex()
    {
        return response()->json([
            'success' => true,
            'data' => Note::orderBy('note_date', 'desc')->get()
        ]);
    }

    public function show(Note $note)
    {
        return response()->json([
            'success' => true,
            'data' => $note
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'note_date' => 'required|date',
            'image' => 'nullable|image|mimes:webp|max:2048',
            'password' => 'nullable|string|max:255'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(base_path('../public_html/uploads/notesImage'), $filename);
            $imagePath = 'uploads/notesImage/' . $filename;
        }

        $note = Note::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'note_date' => $validated['note_date'],
            'image_path' => $imagePath,
            'password' => $validated['password'] ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Note created successfully',
            'data' => $note
        ], 201);
    }

    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'note_date' => 'required|date',
            'image' => 'nullable|image|mimes:webp|max:2048',
            'password' => 'nullable|string|max:255'
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($note->image_path && file_exists(base_path('../public_html/' . $note->image_path))) {
                unlink(base_path('../public_html/' . $note->image_path));
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(base_path('../public_html/uploads/notesImage'), $filename);
            $validated['image_path'] = 'uploads/notesImage/' . $filename;
        }

        $note->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'note_date' => $validated['note_date'],
            'image_path' => $validated['image_path'] ?? $note->image_path,
            'password' => $request->has('password') ? $validated['password'] : $note->password
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Note updated successfully',
            'data' => $note
        ]);
    }

    public function destroy(Note $note)
    {
        // Delete image if exists
        if ($note->image_path && file_exists(base_path('../public_html/' . $note->image_path))) {
            unlink(base_path('../public_html/' . $note->image_path));
        }

        $note->delete();

        return response()->json([
            'success' => true,
            'message' => 'Note deleted successfully'
        ]);
    }

    // Show individual note (with password check)
    public function showNote(Request $request, Note $note)
    {
        // Check if user has main access
        if (!$request->session()->has('elephant_access')) {
            return redirect()->route('notes.password');
        }

        // If note is locked, always show password page
        if ($note->isLocked()) {
            return view('notes.note-password', compact('note'));
        }

        // Show the note
        return view('notes.show', compact('note'));
    }

    // Unlock individual note
    public function unlockNotePassword(Request $request, Note $note)
    {
        $request->validate([
            'password' => 'required|string'
        ]);

        if ($note->password === $request->password) {
            // Password correct, show the note directly
            return view('notes.show', compact('note'));
        }

        return back()->with('error', 'Incorrect password. Please try again! 🔒');
    }

    // Unlock a specific note (API for timeline modal)
    public function unlockNote(Request $request)
    {
        $request->validate([
            'note_id' => 'required|exists:notes,id',
            'password' => 'required|string'
        ]);

        $note = Note::find($request->note_id);
        
        if ($note->password === $request->password) {
            return response()->json([
                'success' => true,
                'message' => 'Note unlocked successfully! 🎉',
                'redirect_url' => route('note.show', $note->id)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Incorrect password. Try again! 🔒'
        ], 401);
    }
}
