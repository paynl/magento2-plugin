<?php

namespace Paynl\Payment\Model\Paymentmethod;

use Paynl\Payment\Model\Config;

class Cashbackxl extends PaymentMethod
{
    protected $_code = 'paynl_payment_cashbackxl';

    /**
     * @return integer
     */
    protected function getDefaultPaymentOptionId()
    {
        return 5490;
    }
}
