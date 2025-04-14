<?php

namespace App\Models;

use App\Repo\Notife\SendNotife;
use Illuminate\Database\Eloquent\Model;

class CostRequest extends Model
{

    use SendNotife;

    protected $fillable = ['title', 'elt', 'code', 'desc', 'status', 'follow', 'price','pass', 'time', 'world_id', 'category_id', 'user_id'];

    public function world()
    {
        return $this->belongsTo(World::class, 'world_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
