<?php

namespace App\Repo\Core\Search;

trait GetDataWorldForSearch
{


    public function get($model)
    {



        if ($this->paginate > 0) {

            $data = (!$this->status_search)
                            ? $model::where(['world_id' => auth()->user()->world_id])->latest('id')->paginate($this->paginate)
                            : $model::where(['world_id' => auth()->user()->world_id ])->where($this->name, 'LIKE', '%'.$this->data.'%')->latest('id')->paginate($this->paginate)->appends($this->input, request($this->input));

        } else {

            $data = (!$this->status_search)
            ? $model::where(['world_id' => auth()->user()->world_id])->latest('id')->get()
            : $model::where(['world_id' => auth()->user()->world_id ])->where($this->name, 'LIKE', '%'.$this->data.'%')->latest('id')->get();

        }


        $this->output =  $data;

        return $this;

    }

    public function getWhere($model, array $where)
    {

        $where['world_id'] =auth()->user()->world_id;

        if ($this->paginate > 0) {

            $data = (!$this->status_search)
                            ? $model::where($where)->latest('id')->paginate($this->paginate)
                            : $model::where($where)->where($this->name, 'LIKE', '%'.$this->data.'%')->latest('id')->paginate($this->paginate)->appends($this->input, request($this->input));

        } else {

            $data = (!$this->status_search)
                            ? $model::where($where)->latest('id')->get()
                            : $model::where($where)->where($this->name, 'LIKE', '%'.$this->data.'%')->latest('id')->get();

        }


        $this->output =  $data;

        return $this;

    }

    public function getWith($model, string $with)
    {

        if ($this->paginate > 0) {

            $data = (!$this->status_search)
                ? $model::where(['world_id' => auth()->user()->world_id])->latest('id')->with($with)->paginate($this->paginate)
                : $model::where(['world_id' => auth()->user()->world_id])->where($this->name, 'LIKE', '%'.$this->data.'%')->with($with)->latest('id')->paginate($this->paginate)->appends($this->input, request($this->input));

        } else {

            $data = (!$this->status_search)
                ? $model::where(['world_id' => auth()->user()->world_id])->latest('id')->with($with)->get()
                : $model::where(['world_id' => auth()->user()->world_id])->where($this->name, 'LIKE', '%'.$this->data.'%')->with($with)->latest('id')->get();


        }

        $this->output =  $data;


        return $this;

    }

    public function getWhereWith($model, array $where, string $with)
    {

        $where['world_id'] =auth()->user()->world_id;

        if ($this->paginate > 0) {

            $data = (!$this->status_search)
                ? $model::where($where)->latest('id')->with($with)->paginate($this->paginate)
                : $model::where($where)->where($this->name, 'LIKE', '%'.$this->data.'%')->with($with)->latest('id')->paginate($this->paginate)->appends($this->input, request($this->input));

        } else {

            $data = (!$this->status_search)
                ? $model::where($where)->latest('id')->with($with)->get()
                : $model::where($where)->where($this->name, 'LIKE', '%'.$this->data.'%')->with($with)->latest('id')->get();

        }




        $this->output =  $data;

        return $this;

    }

}
