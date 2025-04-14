<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\IdRequest;
use App\Http\Requests\NewCommentTiketReuqest;
use App\Http\Requests\NewTiketRequest;
use App\Http\Requests\RequestZarin;
use App\Jobs\BaldeMyClassJob;
use App\Jobs\MyMessage;
use App\Models\CommentTiket;
use App\Models\DocumentZarinpal;
use App\Models\Tiket;
use App\Models\User;
use App\Repo\CheckInWorld\Has;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\Notife\SendNotife;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\System\UploadFile;
use App\Repo\User\CheckZarinpal;
use Exception;
use Illuminate\Http\Request;

class HelpController extends Controller
{

    use RedirectRequest, SendNotife;

    public function index(GetDataDB $getDataDB)
    {

        $tikets = $getDataDB->search('title')->page(10)->getWhereNotWorld(Tiket::class, ['user_id' => auth()->user()->id])->getOutput();

        $user = DocumentZarinpal::whereUser_id(auth()->user()->id)->first();

        return view('panel.help.index', compact('tikets', 'user'));

    }

    public function zarinReload(DeleteForId $delete)
    {

        try{

            if (CheckZarinpal::checkHasRequest() and CheckZarinpal::checkNoStatusRequest()){

                $document = DocumentZarinpal::whereUser_id(auth()->user()->id)->first();

                $delete->deleteFile($document->cart)->deleteFile($document->form)->delete(DocumentZarinpal::class, $document->id);

                $mobile = auth()->user()->mobile;

                BaldeMyClassJob::dispatch("کاربری با شماره '{$mobile}' درخواست زیرن لینک خود را مجدد راه اندازی کرد");

                return $this->redirectBackMyOk('درخواست شما مجدد باز شد.');

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function newZarin(RequestZarin $request)
    {

        try{

            if (!checkRequestZarin()){

                DocumentZarinpal::create([
                    'time' => 'Normal',
                    'shaba' => $request->shaba,
                    'home' => $request->home,
                    'phone' => $request->phone,
                    'post' => $request->post,
                    'cart' => UploadFile::move($request->img_cart_uploaded_name, 'zarin/'.auth()->user()->id),
                    'form' => UploadFile::move($request->img_form_uploaded_name, 'zarin/'.auth()->user()->id),
                    'user_id' => auth()->user()->id,
                ]);

                $mobile = auth()->user()->mobile;

                BaldeMyClassJob::dispatch("کاربری با شماره '{$mobile}' یک درخواست دریافت زرین لینک ذخیره کرد.");

                return $this->redirectBackNewOk();

            }

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function newTiket(NewTiketRequest $request)
    {

        try{

            Tiket::create([
                'title'=>$request->title,
                'user_id'=> auth()->user()->id,
            ]);

            $mobile = auth()->user()->mobile;

            $id = auth()->user()->id;

            MyMessage::dispatch("یک بستر پشتیبانی جدید با موضوع  '{$request->title}' توسط کاربری با شماره '{$mobile}' با ایدی '{$id}' ثبت شده است.");

            return $this->redirectBackNewOk();

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function closeTiket(IdRequest $request, DeleteForId $delete)
    {

        try{

            if (HasCost::check($request->id, Tiket::class) and Has::checkUserId($request->id, Tiket::class)) {

                $tiket = Tiket::find($request->id);

                if ($tiket->status == 'غیر فعال') {

                    return $this->redirectBackMyError('بستر قبلا بسته شده است');

                }

                $mobile = auth()->user()->mobile;

                $id = auth()->user()->id;

                $tiket->update(['status' => 'غیر فعال']);

                MyMessage::dispatch("یک بستر پشتیبانی توسط کاربری با شماره '{$mobile}' و با ایدی '{$id}' با موضوع '{$tiket->title}' بسته شد.");

                return $this->redirectBackDeleteOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function chatTiket($id)
    {

        try{

            if (HasCost::check($id, Tiket::class) and Has::checkUserId($id, Tiket::class)) {

                $tiket = Tiket::find($id);

                return view('panel.help.chat', ['chats' => $tiket->chats, 'tiket' => $tiket]);

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function newChat($id, NewCommentTiketReuqest $request)
    {

        try{

            if (HasCost::check($id, Tiket::class) and Has::checkUserId($id, Tiket::class)) {

                $tiket = Tiket::find($id);

                if ($tiket->status == 'فعال') {

                    CommentTiket::create([
                        'body' => $request->body,
                        'image' => UploadFile::move($request->image_1_uploaded_name, 'tikets'),
                        'tiket_id' => $id,
                        'from' => 'user'
                    ]);

                    $mobile = auth()->user()->mobile;

                    $user_id = auth()->user()->id;

                    MyMessage::dispatch("یک پیام جدید برای بستر پشتیابی ثبت شده برای موضوعی '{$tiket->title}' توسط کاربری با شماره '{$mobile}' با ایدی '{$user_id}' صبت شده است.");

                    return $this->redirectBackNewOk();
                }


            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }
}
