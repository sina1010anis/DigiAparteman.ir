<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\EditDocumentRequest;
use App\Http\Requests\IdRequest;
use App\Http\Requests\NewBillPrivateRequest;
use App\Http\Requests\NewDocumentRequest;
use App\Models\SubZun;
use App\Models\Zun;
use App\Repo\CheckInWorld\Has;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\GetDataWorld\Geter;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\System\UploadFile;
use App\Repo\User\CheckIDInModel;
use Exception;
use Illuminate\Http\Request;

class DocumentController extends Controller
{

    use RedirectRequest;

    public function getSub(IdRequest $request, Zun $zun)
    {

        try{

            if (HasCost::check($request->id, Zun::class) and Has::check($request->id, Zun::class)) {

                return ['data' => (is_admin()) ?  Zun::find($request->id)->subZuns: SubZun::where(['zun_id'=> $request->id, 'hidden' => 'true'])->latest('id')->get(),
                        'zun' =>  Zun::whereId($request->id)->first(),
                        'zuns' => (!is_admin()) ?: Geter::get(Zun::class),
                ];

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $zun->redirectBackError();

        }

    }

    public function deleteDocument($id, DeleteForId $delete)
    {

        try{

            if (HasCost::check($id, SubZun::class)) {

                $sub_zun = SubZun::find($id);

                if (Has::check($sub_zun->zun->id, Zun::class)) {

                    $delete->deleteFile($sub_zun->image)->delete(SubZun::class, $id);

                    return $this->redirectBackDeleteOk();

                }


            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function viewDocuments()
    {

        $zuns = (is_admin()) ?  Geter::get(Zun::class) : Geter::getWhere(Zun::class, ['hidden' => 'true']);

        return view('panel.document.index', compact('zuns'));

    }

    public function newSub(NewDocumentRequest $request)
    {

        try{

            if (HasCost::check($request->id, Zun::class) and Has::check($request->id, Zun::class)) {

                SubZun::create([
                    'title' => $request->title,
                    'desc' => $request->desc,
                    'image' => UploadFile::move($request->photo_uploaded_name, 'sub_zuns'),
                    'hidden' => setHidden(boolval($request->hidden)),
                    'zun_id' => $request->id,
                ]);

                return $this->redirectBackNewOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editSub(EditDocumentRequest $request)
    {

        try{

            if (HasCost::check($request->id, SubZun::class)) {

                $sub_zun = SubZun::find($request->id);

                if (Has::check($sub_zun->zun->id, Zun::class)) {

                    $sub_zun->update([
                        'title' => $request->title_doc,
                        'desc' => $request->desc_doc,
                        'image' => UploadFile::update($request, 'photo_doc', $sub_zun->image, 'sub_zuns'),
                        'hidden' => setHidden(boolval($request->hidden_doc)),
                        'zun_id' => intval($request->zun_id_doc),
                    ]);

                    return $this->redirectBackDeleteOk();

                }

            }

            throw new Exception('Error');

        }catch(Exception $e){

            dd($e->getMessage());

            return $this->redirectBackError();

        }

    }
}
