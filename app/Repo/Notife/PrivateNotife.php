<?php

namespace App\Repo\Notife;

use App\Models\Alert;
use App\Repo\System\UploadFile;
use App\Repo\World\GetDataWorld;

trait PrivateNotife
{

    public function createAlert(string $title, string $desc ) :void
    {

        try{

            Alert::create([
                'title' => $title,
                'desc' => $desc,
                'image' =>Null,
                'world_id' => GetDataWorld::get()->id
            ]);

        }catch(\Exception $e){


        }


    }

}
