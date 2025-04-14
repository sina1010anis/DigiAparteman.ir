<?php

namespace App\Repo\Delete;

trait DeleteForWhere
{

    public function deleteWhere($model, array $where): self
    {

        $model::where($where)->delete();

        return $this;

    }

}
