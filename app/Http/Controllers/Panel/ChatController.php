<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewCommentRequest;
use App\Models\Comment;
use App\Models\CommentAdmin;
use App\Repo\CheckInWorld\Has;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\GetDataWorld\Geter;
use App\Repo\System\UploadFile;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {

        $comments = Geter::get(Comment::class)->take(100);

        return view('panel.chat.public', compact('comments'));

    }

    public function newComment(NewCommentRequest $request)
    {

        try{

            Comment::create([
                'text' => $request->text,
                'world_id' => GetDataWorld::get()->id,
                'user_id' => auth()->user()->id,
                'image' => UploadFile::move($request->image_1_uploaded_name, 'comments'),
            ]);

            return redirect()->back()->with('ok_create_cost', 'پیام با موفقیت ارسال شد.');

        }catch(Exception $e){


            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }

    public function deleteComment($id, DeleteForId $delete)
    {

        if (HasCost::check($id, Comment::class) and Has::check($id, Comment::class)) {

            $comment = Comment::find($id);

            if ($comment->user_id == auth()->user()->id or auth()->user()->role->id == Permmistions::getAdminOrginal()) {

                // if ($comment->image) {

                //     $delete->deleteFile($comment->image);

                // }

                $delete->deleteFile($comment->image)->delete(Comment::class, $id);

                return true;

            }

        }

        throw new Exception('Error');

    }

    public function getComment($id)
    {

        try {

            if (HasCost::check($id, Comment::class) and Has::check($id, Comment::class) ){

                $comment = Comment::find($id);

                if ($comment->user_id == auth()->user()->id){

                    return $comment->text;

                }


            }

            return new Exception('Error');

        }catch(Exception $e){

            throw new Exception('Error');

        }

    }

    public function editComment($id, NewCommentRequest $request)
    {

        try {

            if (HasCost::check($id, Comment::class) and Has::check($id, Comment::class) ){

                $comment = Comment::find($id);

                if ($comment->user_id == auth()->user()->id){

                    $comment->update(['text' => $request->text]);

                    return redirect()->back()->with('ok_create_cost', 'پیام با موفقیت ویرایش شد.');

                }

            }

            return new Exception('Error');

        }catch(Exception $e){

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }

    public function newReplyComment($id, NewCommentRequest $request)
    {

        try {

            if (HasCost::check($id, Comment::class) and Has::check($id, Comment::class) ){

                Comment::create([
                    'text' => $request->text,
                    'world_id' => GetDataWorld::get()->id,
                    'user_id' => auth()->user()->id,
                    'image' => UploadFile::move($request->image_2_uploaded_name, 'comments'),
                    'comment_id' => $id
                ]);

                return redirect()->back()->with('ok_create_cost', 'پیام با موفقیت ارسال شد.');

            }

            return new Exception('Error');

        }catch(Exception $e){

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }

    public function chatAdmin(GetDataDB $getDataDB)
    {

        $comments = $getDataDB->search('title')->page(10)->get(CommentAdmin::class)->getOutput();

        return view('panel.chat.admin', compact('comments'));

    }
}
