<?php

namespace App\Repo\Core\Report;

class ReportDataDB{

    private $output;

    public function __construct(private string $date_s, private string $date_e, private $model){}

    public function getAll(){

        $this->output =  $this->model::whereDate('created_at', '>=', $this->date_s)->whereDate('created_at', '<=', $this->date_e)->latest('id');

        return $this;

    }

    public function getWorld(){

        $this->output =  $this->model::whereWorld_id(auth()->user()->world_id)->whereDate('created_at', '>=', $this->date_s)->whereDate('created_at', '<=', $this->date_e)->latest('id');

        return $this;

    }

    public function getUser(){

        $this->output =  $this->model::whereUser_id(auth()->user()->id)->whereDate('created_at', '>=', $this->date_s)->whereDate('created_at', '<=', $this->date_e)->latest('id');

        return $this;

    }


    public function whereArray(array $where)
    {

        $this->output = $this->output->where($where);

        return $this;

    }

    public function whereSingel(string $filde, string $oprator, string $value)
    {

        $this->output = $this->output->where($filde, $oprator, $value);

        return $this;

    }

    public function withCost(string $filde)
    {

        $this->output = $this->output->with($filde, function ($query) {

            $query->with('user');

        });

        return $this;

    }

    public function withNormal(string $filde)
    {

        $this->output = $this->output->with($filde);

        return $this;

    }

    public function withFunction(string $filde, $function)
    {

        $this->output = $this->output->with($filde, $function);

        return $this;

    }

    public function getOutput()
    {

        return $this->output->get();

    }
}
