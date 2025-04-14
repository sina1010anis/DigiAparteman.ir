<?php

namespace App\Repo\Notife;

trait SendNotife
{

    public function sendNotife(string|null $body, string|null  $from = null, string|null $model = null, $is_role = null)
    {

        CreateNotife::create($body, $from, $model, $is_role);

        return $this;

    }

}
