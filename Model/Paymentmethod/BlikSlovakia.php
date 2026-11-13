<?php

namespace Paynl\Payment\Model\Paymentmethod;

class BlikSlovakia extends PaymentMethod
{
    protected $_code = 'paynl_payment_blikslovakia';

    /**
     * @return integer
     */
    protected function getDefaultPaymentOptionId()
    {
        return 4779;
    }
}
