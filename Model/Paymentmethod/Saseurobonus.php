<?php

namespace Paynl\Payment\Model\Paymentmethod;

use Paynl\Payment\Model\Config;

class Saseurobonus extends PaymentMethod
{
    protected $_code = 'paynl_payment_saseurobonus';

    /**
     * @return integer
     */
    protected function getDefaultPaymentOptionId()
    {
        return 5481;
    }
}
