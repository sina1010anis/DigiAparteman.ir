<?php

namespace App\Repo\MessageNotife\SendMessage;

interface SendMessageInterface
{

    public function sendSms(?int $plane = null): void;

    public function sendBale(?int $plane = null): void;

    public function sendNotife(?int $plane = null): void;

}
