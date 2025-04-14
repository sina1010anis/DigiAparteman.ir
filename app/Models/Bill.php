<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = ['title', 'code_pay','img_bill', 'img_pay' , 'code_sharing', 'world_id', 'status', 'type', 'bill_type_id', 'price'];

    public function world()
    {
        return $this->belongsTo(World::class, 'world_id', 'id');
    }

    public function billType()
    {
        return $this->belongsTo(BillType::class, 'bill_type_id', 'id');
    }


    public function has(int $id): bool
    {

        return $this->whereId($id)->exists();

    }
}
