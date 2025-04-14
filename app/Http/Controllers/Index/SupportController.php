<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Http\Requests\BodyRequest;
use App\Http\Requests\NewSupportRequest;
use App\Jobs\BaldeMyClassJob;
use App\Models\Support;
use App\Models\SupportChat;
use App\Repo\Cost\HasCost;
use App\Repo\Messages\BaleMyClass;
use App\Repo\Redirect\RedirectRequest;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class SupportController extends Controller
{

    use RedirectRequest;

    public function newChat($id, BodyRequest $request)
    {

        try{

            if (HasCost::check($id, Support::class)) {

                $support = Support::find($id);

                if ($this->getCookie() != null and $this->getCookie() == $support->S_id) {

                    SupportChat::create([
                        'body' => $request->body,
                        'support_id' => $support->id,
                        'mode' => 'user'
                    ]);

                    BaldeMyClassJob::dispatch('یک کاربر برای بستریی ا موضوع '.'"'.Support::find($support->id)->title.'"'. 'یک پیام ثبت کرده است.');

                    $support->update(['status' => 'user']);

                    return $this->redirectBackMyOk('پیام با موفقیت ثبت شد.');

                }

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function supportChat($id)
    {

        try{

            if (HasCost::check($id, Support::class) ) {

                $support = Support::find($id);

                if ($this->getCookie() != null and $this->getCookie() == $support->S_id) {

                    $chats = SupportChat::whereSupport_id($support->id)->latest('id')->get();

                    return view('index.page.support_chat', compact('chats', 'support'));

                }

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function indexTicket()
    {

        $datas = Support::where('s_id', $this->getCookie())->latest('id')->paginate(20);

        return view('index.page.support', compact('datas'));

    }

    public function newSupport(NewSupportRequest $request,)
    {


        try{

            Support::create([
                'title' => $request->title,
                'mobile' => $request->mobile,
                'S_id' => $this->getCookie(),
                'status' => 'user'

            ]);

            BaldeMyClassJob::dispatch(' یک بستر جدید رای گیری ساخته شده است با عنوان '.'"'.$request->title.'"'.' توسط شماره '.'"'.$request->mobile.'"');

            return $this->redirectBackNewOk();

        } catch(\Exception $e) {

            return $this->redirectBackError();

        }

    }

    private function getCookie()
    {


        if (isset($_COOKIE['s_id_support_digitalaparteman'])) {

            return $_COOKIE['s_id_support_digitalaparteman'];

        }

        return null;


    }
}
