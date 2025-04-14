<?php

namespace App\Repo\Messages;

use App\Models\Notife;
use App\Models\World;
use App\Repo\World\GetDataWorld;

class NormalNotifeClass implements MessageClassInterface  {

    public function __construct(public array $mobiles, public $world){}

    public function sendMessage($text) {

        foreach ($this->mobiles as $mobile) {

            $this->sendSingel( "از طرف  ( {$mobile} ) ".$text);

        }


    }

    public function sendSingel(string|array $data)
    {

        return Notife::create([
            'body' => $data,
            'model' => 'عادی',
            'from' => 'اطلاع رسانی',
            'world_id' => $this->world->id,
        ]);

    }



}
