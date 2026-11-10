<?php

namespace Paynl\Payment\Model\Paymentmethod;

use Paynl\Payment\Model\Config;

class Billinkfactoring extends PaymentMethod
{
    protected $_code = 'paynl_payment_billinkfactoring';

    /**
     * @return integer
     */
    protected function getDefaultPaymentOptionId()
    {
        return 5466;
    }
}
