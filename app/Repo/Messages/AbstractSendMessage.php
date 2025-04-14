<?php

namespace App\Repo\Messages;

use App\Repo\World\GetDataWorld;

class AbstractSendMessage
{

    public function msgNewCost()
    {

        if (GetDataWorld::get()->pelan == 'pro') {

            // return SMSClass::send('754185', '09395231890', )

        }

    }

}
