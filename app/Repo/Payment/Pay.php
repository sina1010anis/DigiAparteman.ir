<?php

namespace App\Repo\Payment;

use App\Repo\Notife\SendNotife;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;

class Pay
{

    use PayOneUser, SendNotife, PayPlane, PayUserExcel, PayRevival;

}
