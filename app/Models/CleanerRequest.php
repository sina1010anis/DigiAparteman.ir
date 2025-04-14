<?php

namespace App\Models;

use App\Repo\Notife\CreateNotife;
use App\Repo\Notife\SendNotife;
use App\Repo\Redirect\RedirectRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CleanerRequest extends Model
{

    use RedirectRequest, SendNotife;

    protected $fillable = ['title', 'desc', 'world_id'];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }

    public function updateRequest(Request $request, $id)
    {

        $this->find($id)->update(['title' => $request->elt, 'desc' => $request->desc]);

        $this->sendNotife(msg()->edit_clean_request, msg()->clean_admin, msg()->clean_admin);

        return $this;

    }


}
