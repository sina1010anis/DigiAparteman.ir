<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewCommentAdminRequest;
use App\Models\Note;
use App\Models\User;
use App\Repo\CheckInWorld\Has;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\User\CheckIDInModel;
use Exception;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    use RedirectRequest;
    public function index(GetDataDB $getDataDB)
    {

        $notes = $getDataDB->search('title')->page(10)->getWhereNotWorld(Note::class, ['user_id'=>auth()->user()->id])->getOutput();

        return view('panel.notes.index', compact('notes'));

    }

    public function newNote(NewCommentAdminRequest $request, Note $note)
    {

        if (HasCost::check(auth()->user()->id, User::class)) {

            return $note->create([
                'title' => $request->title,
                'desc' => $request->desc,
                'user_id' => auth()->user()->id
            ])->redirectBackNewOk();

        }

        $note->redirectBackError();

    }

    public function deleteNote($id, DeleteForId $delete)
    {


        try{

            if (HasCost::check($id, Note::class) and Has::checkUserId($id, Note::class)) {

                $delete->delete(Note::class, $id);

                return $this->redirectBackDeleteOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editNote(NewCommentAdminRequest $request, $id)
    {

        try{

            if (HasCost::check($id, Note::class) and Has::checkUserId($id, Note::class)) {

                Note::find($id)->update(['title' => $request->title, 'desc' => $request->desc]);

                return $this->redirectBackEditOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }
}
