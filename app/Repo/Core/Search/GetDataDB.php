<?php

namespace App\Repo\Core\Search;

class GetDataDB extends SearchInput
{

    private $output;

    protected $paginate = 0;

    use GetDataWorldForSearch, GetDataNotWorldForSearch;



    public function page(int $number)
    {

        $this->paginate = $number;

        return $this;

    }



    public function getOutput()
    {

        return $this->output;

    }
}
