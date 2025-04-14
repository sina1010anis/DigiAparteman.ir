<?php

namespace App\Repo\Core\Search;

trait GetDataNotWorldForSearch
{

    public function getWhereNotWorld($model, array $where)
    {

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


    public function getNotWorld($model)
    {

        if ($this->paginate > 0) {

            $data = (!$this->status_search)
                ? $model::latest('id')->paginate($this->paginate)
                : $model::where($this->name, 'LIKE', '%'.$this->data.'%')->latest('id')->paginate($this->paginate)->appends($this->input, request($this->input));

        }else {

            $data = (!$this->status_search)
                ? $model::latest('id')->get()
                : $model::where($this->name, 'LIKE', '%'.$this->data.'%')->latest('id')->get();

        }


        $this->output =  $data;

        return $this;

    }


    public function getWithNotWorld($model, string $with)
    {

        if ($this->paginate > 0) {

            $data = (!$this->status_search)
                ? $model::latest('id')->with($with)->paginate($this->paginate)
                : $model::where($this->name, 'LIKE', '%'.$this->data.'%')->with($with)->latest('id')->paginate($this->paginate)->appends($this->input, request($this->input));

        } else {

            $data = (!$this->status_search)
                ? $model::latest('id')->with($with)->get()
                : $model::where($this->name, 'LIKE', '%'.$this->data.'%')->with($with)->latest('id')->get();

        }



        $this->output =  $data;

        return $this;

    }

    public function getWhereWithNotWorld($model, array $where, string $with)
    {

        if ($this->paginate > 0) {

            $data = (!$this->status_search)
                ? $model::where($where)->latest('id')->with($with)->paginate($this->paginate)
                : $model::where($where)->where($this->name, 'LIKE', '%'.$this->data.'%')->with($with)->latest('id')->paginate($this->paginate)->appends($this->input, request($this->input));

        }else {

            $data = (!$this->status_search)
                ? $model::where($where)->latest('id')->with($with)->get()
                : $model::where($where)->where($this->name, 'LIKE', '%'.$this->data.'%')->with($with)->latest('id')->get();

        }


        $this->output =  $data;

        return $this;

    }
}
