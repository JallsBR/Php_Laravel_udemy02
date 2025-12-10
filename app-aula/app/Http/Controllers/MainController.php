<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Note;
use App\Services\Operations;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;


class MainController extends Controller
{
    public function index()
    {
        //teste
        //echo "Main Controller - Index Method";

        // load users notes
        $id = session('user.id');
        //$user = User::find($id)->toArray();

        $notes = User::find($id)
                        ->notes
                        ->whereNull('deleted_at')
                        ->toArray();

        //teste
        //echo "<pre>";
        //print_r($user);
        //print_r($notes);
        //die();

        // show notes view
        return view('home', ['notes' => $notes]);
    }

    public function newNote()
    {
        //show new note view
        return view('new_note');
    }

    public function newNoteSubmit(Request $request)
    {
        // validate request
        $request->validate(
            [
            'text_title' => 'required||min:3|max:200',
            'text_note' => 'required|min:3|max:3000',
            ],
            // custom error messages
            [
            'text_title.required' => 'O título é obrigatório',
            'text_title.min' => 'O título deve ter no mínimo :min caracteres',
            'text_title.max' => 'O título  deve ter no máximo :max caracteres',

            'text_note.required' => 'A nota é obrigatória',
            'text_nota.min' => 'A nota deve ter no mínimo :min caracteres',
            'text_nota.max' => 'A nota deve ter no máximo :max caracteres',
            ]
        );


        // get user id from session
        $id = session('user.id');

        //create new note
        $note = new Note();
        $note->user_id = $id;
        $note->title = $request->text_title;
        $note->text = $request->text_note;
        $note->save();

        //redirect to home
        return redirect()->route('home');
    }

    public function editNote($id)
    {
        $id = $this->decryptId($id);
        if ($id == null) {
            return redirect()->route('home');
        }
        // load note
        $note = Note::find($id);

        // show edit note view
        return view('edit_note', ['note' => $note]);
    }

    public function editNoteSubmit(Request $request)
    {
        // validate request
        $request->validate(
            [
            'text_title' => 'required||min:3|max:200',
            'text_note' => 'required|min:3|max:3000',
            ],
            // custom error messages
            [
            'text_title.required' => 'O título é obrigatório',
            'text_title.min' => 'O título deve ter no mínimo :min caracteres',
            'text_title.max' => 'O título  deve ter no máximo :max caracteres',

            'text_note.required' => 'A nota é obrigatória',
            'text_nota.min' => 'A nota deve ter no mínimo :min caracteres',
            'text_nota.max' => 'A nota deve ter no máximo :max caracteres',
            ]
        );
        // check if note_id exist

        // decrypt id
        $id = $this->decryptId($request->note_id);
        if ($request->note_id == null) {
            return redirect()->to('home');
        }
        // load note
        $note = Note::find($id);

        // update note
        $note->title = $request->text_title;
        $note->text = $request->text_note;
        $note->save();

        // redirect to home
        return redirect()->route('home');
    }

    public function deleteNote($id)
    {
        $id = $this->decryptId($id);
        if ($id == null) {
            return redirect()->route('home');
        }
        // load note
        $note = Note::find($id);
        //show delete note view
        return view('delete_note', ['note' => $note]);
    }

    public function deleteNoteConfirm($id)
    {
        $id = $this->decryptId($id);
        if ($id == null) {
            return redirect()->route('home');
        }

        $note = Note::find($id);

        // hard delete note
        //$note->delete();

        // soft delete note
        // $note->deleted_at = date('Y-m-d H:i:s');
        // $note->save();

        // soft delete in model
        $note->delete();

        // hard delete in model
        //$note->forceDelete();

        // redirect to home
        return redirect()->route('home');
    }

    private function decryptId($id)
    {
        $id = Operations::decryptId($id);
        return $id;
    }

}
