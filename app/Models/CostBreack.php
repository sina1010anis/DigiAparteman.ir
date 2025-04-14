<?php

namespace App\Models;

use App\Repo\Notife\SendNotife;
use App\Repo\Redirect\RedirectRequest;
use Illuminate\Database\Eloquent\Model;

class CostBreack extends Model
{

    use SendNotife, RedirectRequest;

    protected $fillable = ['price', 'body', 'status', 'cost_id', 'user_id'];

    protected $atrbutes = ['price' => 0, 'body' => null];

    public function cost()
    {

        return $this->belongsTo(Cost::class, 'cost_id', 'id');

    }

    public function user()
    {

        return $this->belongsTo(User::class, 'user_id', 'id');

    }

    public function paymentCosts()
    {

        return $this->hasMany(PaymentConst::class, 'cost_breack_id', 'id');

    }
}
