<?php

namespace App\Repo\Redirect;

trait RedirectRequest
{

    use Messages;

    public function redirectBackEditOk()
    {

        return redirect()->back()->with('ok_create_cost', $this->ok_edit_msg);

    }

        public function redirectBackMyOk(string $msg = null)
    {

        return redirect()->back()->with('ok_create_cost', $msg);

    }

    public function redirectBackMyError(string $msg = null)
    {

        return redirect()->back()->with('error_page', $msg);

    }
    public function redirectBackNewOk()
    {

        return redirect()->back()->with('ok_create_cost', $this->ok_new_msg);

    }

    public function redirectBackDeleteOk()
    {

        return redirect()->back()->with('ok_create_cost', $this->ok_delete_msg);

    }

    public function redirectBackError()
    {

        return redirect()->back()->with('error_page', $this->error_msg);

    }


}
