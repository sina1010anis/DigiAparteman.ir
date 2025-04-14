<?php

namespace App\Repo\Messages;

interface MessageClassInterface
{

    public function sendMessage(string $text);

    public function sendSingel(string|array $data);


}
