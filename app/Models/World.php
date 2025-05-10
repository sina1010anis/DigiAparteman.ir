<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class World extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'test_plane', 'limit_ai', 'expire', 'pelan', 'link_pay', 'id_bot', 'token', 'plane_id', 'date_end', 'date_start', 'key'];

    public function world_user()
    {

        return $this->belongsTo(WorldUser::class, 'world_id', 'id');

    }


    public function blocks()
    {

        return $this->hasMany(Block::class, 'world_id', 'id');

    }

    public function saveCosts()
    {

        return $this->hasMany(SaveCost::class, 'world_id', 'id');

    }

    public function plane()
    {

        return $this->belongsTo(Plane::class, 'plane_id', 'id');

    }

    public function users()
    {

        return $this->hasMany(User::class, 'world_id', 'id');

    }

    public function factors()
    {

        return $this->hasMany(Factor::class, 'world_id', 'id');

    }

    public function payments()
    {

        return $this->hasMany(PaymentConst::class, 'world_id', 'id');

    }

    public function costs()
    {

        return $this->hasMany(Cost::class, 'world_id', 'id');

    }

    public function categorys()
    {

        return $this->hasMany(Category::class, 'world_id', 'id');

    }

    public function bills()
    {
        return $this->hasMany(Bill::class, 'world_id', 'id');
    }

    public function costRequests()
    {
        return $this->hasMany(CostRequest::class, 'world_id', 'id');
    }

    public function bstVotes()
    {

        return $this->hasMany(BstVote::class, 'world_id', 'id');

    }

    public function rules()
    {

        return $this->hasMany(Rule::class, 'world_id', 'id');

    }

    public function notifes()
    {
        return $this->hasMany(Notife::class, 'world_id', 'id');
    }

    public function warnings()
    {

        return $this->hasMany(Warning::class, 'world_id', 'id');

    }

    public function cleanRequests()
    {

        return $this->hasMany(CleanerRequest::class, 'world_id', 'id');

    }

    public function cleans()
    {

        return $this->hasMany(Clean::class, 'world_id', 'id');

    }

    public function alerts()
    {

        return $this->hasMany(Alert::class, 'world_id', 'id');

    }

    public function commnets()
    {

        return $this->hasMany(Comment::class, 'world_id', 'id');

    }

    public function commentAdmins()
    {

        return $this->hasMany(CommentAdmin::class, 'world_id', 'id');

    }

    public function commentTemps()
    {

        return $this->belongsTo(AdminTempalteComment::class, 'world_id', 'id');

    }


    public function zuns()
    {
        return $this->hasMany(Zun::class, 'world_id', 'id');
    }

    public function guards()
    {

        return $this->hasMany(GuardCar::class, 'world_id', 'id');

    }

    public function events()
    {

        return $this->hasMany(Event::class, 'world_id', 'id');

    }

}
