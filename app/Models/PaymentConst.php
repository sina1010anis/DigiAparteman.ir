<?php

namespace App\Models;

use App\Repo\Notife\SendNotife;
use Illuminate\Database\Eloquent\Model;

class PaymentConst extends Model
{

    use SendNotife;

    protected $fillable = ['user_id', 'world_id', 'desc', 'status', 'cost_breack_id'];

    public function user()
    {

        return $this->belongsTo(User::class, 'user_id', 'id');

    }

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }

    public function costBreack()
    {

        return $this->belongsTo(CostBreack::class, 'cost_breack_id', 'id');

    }
}
