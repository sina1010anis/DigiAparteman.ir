<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Repo\Notife\SendNotife;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\World\GetDataWorld;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, RedirectRequest, SendNotife;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'world_id',
        'role_id',
        'mobile',
        'block_id',
        'total_debt',
        'home_size',
        'home_parking',
        'home_type',
        'home_family',
        'home_room',
        'home_store',
        'code_verify',
        'status',
        'token_mobile',
    ];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }

    public function block()
    {

        return $this->belongsTo(Block::class, 'block_id', 'id');

    }

    public function saveCostItems()
    {

        return $this->hasMany(SaveCostItem::class, 'user_id', 'id');

    }

    public function zarin()
    {

        return $this->belongsTo(DocumentZarinpal::class, 'user_id', 'id');

    }

    public function newUserHas(Request $request)
    {
        $this->where('mobile', $request->mobile)->update(['name' => $request->name, 'mobile' => $request->mobile, 'role_id' => $request->role_id, 'home_size' => $request->home_size, 'home_family' => $request->home_family, 'home_parking' => $request->home_parking, 'home_store' => $request->home_store, 'home_room' => $request->home_room, 'home_type' => $request->home_type, 'world_id' => GetDataWorld::get()->id]);
        return $this;

    }

    public function newUserNotHas(Request $request)
    {

        $request->request->add(['world_id' => GetDataWorld::get()->id, 'password' => Hash::make($request->mobil)]);

        ($request->total_debt) ?: $request->request->add(['total_debt' => 0]);

        $this->create($request->all());

        return $this;

    }
    public function payments()
    {

        return $this->hasMany(PaymentConst::class, 'user_id', 'id');

    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id', 'id');
    }

    public function billPrivates()
    {
        return $this->hasMany(BillPrivate::class, 'user_id', 'id');
    }


    public function userWarning()
    {

        return $this->hasMany(UserWarning::class, 'user_id', 'id');

    }

    public function warnings()
    {

        return $this->hasMany(Warning::class, 'user_id', 'id');

    }

    public function costBreacks()
    {

        return $this->hasMany(CostBreack::class, 'user_id', 'id');

    }

    public function role()
    {

        return $this->belongsTo(Role::class, 'role_id', 'id');

    }

    public function roles()
    {

        return $this->hasMany(RoleUser::class, 'user_id', 'id');

    }

    public function tikets()
    {

        return $this->hasMany(Tiket::class, 'user_id', 'id');

    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function userVotes()
    {
        return $this->hasMany(UserVote::class, 'user_id', 'id');
    }

    public function loginUsername()
    {
        return 'mobile';
    }

    public function isAdmin(): bool
    {

        return $this->role_id == 8;

    }

    public function hasUser(int $id): bool
    {

        return $this->whereId($id)->exists();

    }

    public function inWorld(int $id): bool
    {

        return auth()->user()->world_id == $this->find($id)->world_id;

    }

    public function costRequests()
    {
        return $this->hasMany(CostRequest::class, 'user_id', 'id');
    }

    public function bstVotes()
    {
        return $this->hasMany(BstVote::class, 'user_id', 'id');
    }

    public function notes()
    {

        return $this->hasMany(Note::class, 'user_id', 'id');

    }


}
