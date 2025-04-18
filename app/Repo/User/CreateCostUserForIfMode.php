<?php

namespace App\Repo\User;

use App\Exports\UserMyWorld;
use App\Jobs\NewIfModeMessage;
use App\Jobs\UserCostIfMode;
use App\Models\Cost;
use App\Models\CostBreack;
use App\Models\User;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\World\GetDataWorld;
use Illuminate\Support\Collection;

class CreateCostUserForIfMode
{

    use RedirectRequest;

    private array|Collection $user;

    public function make(array $datas): self
    {

        $users = User::whereWorld_id(auth()->user()->world_id);

        if (isset($datas['home_block'])) {

            $block_id = explode(',', $datas['home_block']);

        }

        foreach($datas as $key => $data) {

            if (!empty($data)) {

                switch($key){

                    case 'home_room_bet':
                        $users->where('home_room', '!=', null)->where('home_room', '>', $data['up'])->where('home_room', '<', $data['down']);
                    break;
                    case 'home_room_down':
                        $users->where('home_room', '!=', null)->where('home_room', '<=', $data);
                    break;
                    case 'home_room_up':
                        $users->where('home_room', '!=', null)->where('home_room', '>=', $data);
                    break;
                    case 'home_type':
                        $users->where('home_type', '!=', null)->where('home_type', $data);
                    break;
                    case 'home_store':
                        $users->where('home_store', '!=', null)->where('home_store', $data);
                    break;
                    case 'home_parking':
                        $users->where('home_parking', '!=', null)->where('home_parking', $data);
                    break;
                    case 'home_family_bet':
                        $users->where('home_family', '!=', null)->where('home_family', '>', $data['up'])->where('home_family', '<', $data['down']);
                    break;
                    case 'home_family_down':
                        $users->where('home_family', '!=', null)->where('home_family', '<=', $data);
                    break;
                    case 'home_family_up':
                        $users->where('home_family', '!=', null)->where('home_family', '>=', $data);
                    break;
                    case 'home_size_bet':
                        $users->where('home_size', '!=', null)->where('home_size', '>', $data['up'])->where('home_size', '<', $data['down']);
                    break;
                    case 'home_size_down':
                        $users->where('home_size', '!=', null)->where('home_size', '<=', $data);
                    break;
                    case 'home_size_up':
                        $users->where('home_size', '!=', null)->where('home_size', '>=', $data);
                    break;
                    case 'home_block':
                        $users->whereIn('block_id', $block_id);
                    break;
                    default:
                        abort(404);
                    break;
                }

            }

        }

        $this->user =  $users->get();

        return $this;

    }

    public function create(int $cost_id)
    {

        if (!empty($this->user) and count($this->user) > 0) {

            $cost = Cost::find($cost_id);

            $price = ceil($cost->total_price / count($this->user));

            UserCostIfMode::dispatch(collect($this->user)->all(), $cost_id, $price)->onQueue('select');

            NewIfModeMessage::dispatch(collect($this->user->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), $cost->title, GetDataWorld::get()->plane_id);

            return $this->redirectBackNewOk();

        }

        return $this->redirectBackMyError('کاربری یافت نشد');


    }

}
