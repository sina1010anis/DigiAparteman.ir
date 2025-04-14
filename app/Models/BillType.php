<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillType extends Model
{
    protected $fillable = ['name'];

    public function bills()
    {
        return $this->hasMany(Bill::class, 'bill_type_id', 'id');
    }

    public function has(int $id): bool
    {

        return $this->whereId($id)->exists();

    }

    public function billPrivates()
    {
        return $this->hasMany(BillPrivate::class, 'bill_type_id', 'id');
    }

    public function getBillPrivate(int $id)
    {

        if (auth()->check()) {

            return $this->find($id)->billPrivates();

        }

    }
}
