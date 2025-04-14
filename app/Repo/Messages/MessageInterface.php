<?php

namespace App\Repo\Messages;

interface MessageInterface
{

    public function sendMessage(): void;

    public function sendAll(): void;

    public function sendSingel(): void;

}
