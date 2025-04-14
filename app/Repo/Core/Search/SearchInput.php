<?php

namespace App\Repo\Core\Search;

abstract class SearchInput
{

    public bool $status_search = false;

    public string $name;

    public string $data;

    public string $input;

    public function search(string $filde, string $input = 'search_global')
    {

        if (isset($_GET[$input]) and $_GET[$input] != null) {

            $this->status_search = true;

            $this->data = $_GET[$input];

            $this->name = $filde;

            $this->input = $input;

        }

        return $this;


    }



}
