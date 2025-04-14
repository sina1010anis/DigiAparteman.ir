<?php

namespace App\Models;

use App\Repo\Redirect\RedirectRequest;
use App\Repo\System\UploadFile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class BillPrivate extends Model
{
    use RedirectRequest;
    protected $fillable = ['title', 'code_pay','image' , 'code_sharing', 'user_id', 'status', 'bill_type_id', 'price'];

    public function user()
    {
        return $this->belongsTo(World::class, 'user_id', 'id');
    }

    public function billType()
    {
        return $this->belongsTo(BillType::class, 'bill_type_id', 'id');
    }

    public function updatePrivate(Request $request, int $id)
    {

        $this->find($id)->update(['title' => $request->title, 'bill_type_id' => $request->bill_type_id, 'code_pay' => $request->code_pay, 'code_sharing' => $request->code_sharing, 'status' => $request->status, 'price' => filterPrice($request->price), 'image' => (!$request->image)?null: UploadFile::upload($request, 'image', 'bill_privates')]);

        return $this;

    }
}
