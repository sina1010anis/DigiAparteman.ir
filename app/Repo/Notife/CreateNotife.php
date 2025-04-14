<?php

namespace App\Repo\Notife;
use App\Models\Notife;
use App\Repo\Delete\DeleteForId;
use App\Repo\GetDataWorld\Geter;
use App\Repo\Notife\Messages\FromMessages;
use App\Repo\Notife\Messages\ModelMessages;
use App\Repo\Notife\Messages\StatusMessages;
use App\Repo\World\GetDataWorld;
use Illuminate\Support\Facades\Log;

class CreateNotife
{
    public static function create(StatusMessages|string|null $body, FromMessages|string|null  $from = null, ModelMessages|string|null $model = null, string $is_role = null): void
    {

        if (auth()->check()) {

            $notife_count = Geter::get(Notife::class);

            if ($notife_count->count() >= 50){

                $delete = new DeleteForId();

                $old_notife = Notife::where('world_id', auth()->user()->world_id)->oldest('id')->first();

                $delete->delete(Notife::class, $old_notife->id);

            }

            Notife::create([
                'body' => $body,
                'from' => $from,
                'model' => $model,
                'world_id' => GetDataWorld::get()->id,
                'is_role' => $is_role,
            ]);

        }

    }
}
