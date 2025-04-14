<?php

namespace App\Repo\Delete;

use Illuminate\Support\Facades\Storage;

class DeleteForId
{

    use DeleteForWhere;

    public function delete($model, int $id): self
    {

        $model::findOrFail($id)->delete();

        return $this;

    }

    public function deleteFile(string|null $patch): self
    {

        ($patch == null) ?: Storage::delete($patch);

        return $this;

    }

}
