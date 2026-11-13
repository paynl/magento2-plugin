<?php

namespace Paynl\Payment\Model;

use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Framework\Escaper;
use Magento\Payment\Helper\Data as PaymentHelper;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Checkout\Model\Cart;

class ConfigProvider implements ConfigProviderInterface
{
    /**
     * @var string[]
     */
    protected $methodCodes = [
        'paynl_payment_afterpay',
        'paynl_payment_afterpay_international',
        'paynl_payment_alipay',
        'paynl_payment_alipayplus',
        'paynl_payment_alma',
        'paynl_payment_amazonpay',
        'paynl_payment_amex',
        'paynl_payment_applepay',
        'paynl_payment_babycadeaubon',
        'paynl_payment_bancomat',
        'paynl_payment_bataviacadeaukaart',
        'paynl_payment_bbqcadeaukaart',
        'paynl_payment_beautycadeau',
        'paynl_payment_beautyandmorecadeaukaart',
        'paynl_payment_biercheque',
        'paynl_payment_biller',
        'paynl_payment_billink',
        'paynl_payment_billinkfactoring',
        'paynl_payment_bizum',
        'paynl_payment_bioscoopbon',
        'paynl_payment_blik',
        'paynl_payment_blikslovakia',
        'paynl_payment_bloemencadeaukaart',
        'paynl_payment_boekenbon',
        'paynl_payment_boekencadeau',
        'paynl_payment_brite',
        'paynl_payment_creditcardgroup',
        'paynl_payment_cadeaubonnen',
        'paynl_payment_capayable_gespreid',
        'paynl_payment_cartebleue',
        'paynl_payment_cashbackxl',
        'paynl_payment_cashly',
        'paynl_payment_creditclick',
        'paynl_payment_cult',
        'paynl_payment_dankort',
        'paynl_payment_decadeaukaart',
        'paynl_payment_doenkado',
        'paynl_payment_doenkadoticket',
        'paynl_payment_dinerbon',
        'paynl_payment_energieloketcadeaukaart',
        'paynl_payment_eps',
        'paynl_payment_fashioncheque',
        'paynl_payment_fashionchequebeauty',
        'paynl_payment_fashiongiftcard',
        'paynl_payment_festivalcadeaukaart',
        'paynl_payment_floa',
        'paynl_payment_flyingblueplus',
        'paynl_payment_gezondheidsbon',
        'paynl_payment_giftforgood',
        'paynl_payment_givacard',
        'paynl_payment_good4fun',
        'paynl_payment_googlepay',
        'paynl_payment_horsesandgifts',
        'paynl_payment_huisdierencadeaukaart',
        'paynl_payment_huisentuincadeau',
        'paynl_payment_ideal',
        'paynl_payment_in3business',
        'paynl_payment_incasso',
        'paynl_payment_instore',
        'paynl_payment_invoice',
        'paynl_payment_keuzecadeau',
        'paynl_payment_kidsorteen',
        'paynl_payment_klarna',
        'paynl_payment_klarnakp',
        'paynl_payment_kunstencultuurkaart',
        'paynl_payment_leescadeaukaart',
        'paynl_payment_maestro',
        'paynl_payment_mastercard',
        'paynl_payment_mbway',
        'paynl_payment_metjebank',
        'paynl_payment_mistercash',
        'paynl_payment_mobilepay',
        'paynl_payment_monizze',
        'paynl_payment_mooigiftcard',
        'paynl_payment_multibanco',
        'paynl_payment_nationalegolfbon',
        'paynl_payment_nationaletuinbon',
        'paynl_payment_nexi',
        'paynl_payment_overboeking',
        'paynl_payment_onlinebankbetaling',
        'paynl_payment_parfumcadeaukaart',
        'paynl_payment_payconiq',
        'paynl_payment_paypal',
        'paynl_payment_paysafecard',
        'paynl_payment_pix',
        'paynl_payment_podiumcadeaukaart',
        'paynl_payment_poortvliet',
        'paynl_payment_postepay',
        'paynl_payment_przelewy24',
        'paynl_payment_profuomo',
        'paynl_payment_prontowonen',
        'paynl_payment_cardrefund',
        'paynl_payment_rotterdamcitycard',
        'paynl_payment_rvrpas',
        'paynl_payment_saseurobonus',
        'paynl_payment_satispay',
        'paynl_payment_saunaenwellnesscadeaukaart',
        'paynl_payment_scholierenpas',
        'paynl_payment_shoesandsneakers',
        'paynl_payment_sodexo',
        'paynl_payment_sofort',
        'paynl_payment_sofortbanking',
        'paynl_payment_sofortbanking_hr',
        'paynl_payment_sofortbanking_ds',
        'paynl_payment_sportsgiftcard',
        'paynl_payment_spraypay',
        'paynl_payment_stadspasamsterdam',
        'paynl_payment_stadspaspurmerend',
        'paynl_payment_swish',
        'paynl_payment_telefonischbetalen',
        'paynl_payment_trustly',
        'paynl_payment_twint',
        'paynl_payment_upas',
        'paynl_payment_vipps',
        'paynl_payment_visamastercard',
        'paynl_payment_visa',
        'paynl_payment_vvvgiftcard',
        'paynl_payment_webshopgiftcard',
        'paynl_payment_wechatpay',
        'paynl_payment_wero',
        'paynl_payment_wijncadeau',
        'paynl_payment_winkelcheque',
        'paynl_payment_wisselcadeaukaart',
        'paynl_payment_xafaxmynetpay',
        'paynl_payment_yourgift',
        'paynl_payment_yourgreengift'
    ];

    /**
     * @var \Magento\Payment\Model\Method\AbstractMethod[]
     */
    protected $methods = [];

    /**
     * @var Escaper
     */
    protected $escaper;

    /**
     * @var Config
     */
    protected $paynlConfig;

    /**
     * @var ProductRepositoryInterface
     */
    protected $productRepository;

    /**
     * @var Cart
     */
    protected $cart;

    /**
     * @var null
     */
    protected static $apm = null;

    /**
     * ConfigProvider constructor.
     * @param PaymentHelper $paymentHelper
     * @param Escaper $escaper
     * @param Config $paynlConfig
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function __construct(
        PaymentHelper $paymentHelper,
        Escaper $escaper,
        Config $paynlConfig,
        ProductRepositoryInterface $productRepository,
        Cart $cart
    ) {
        $this->paynlConfig = $paynlConfig;
        $this->escaper = $escaper;
        $this->productRepository = $productRepository;
        $this->cart = $cart;
        foreach ($this->methodCodes as $code) {
            $this->methods[$code] = $paymentHelper->getMethodInstance($code);
        }
    }

    /**
     * {@inheritdoc}
     * @return array
     */
    public function getConfig()
    {
        $config = [];
        foreach ($this->methodCodes as $code) {
            if ($this->methods[$code]->isAvailable()) {
                $config['payment']['instructions'][$code] = $this->getInstructions($code);
                $config['payment']['paymentoptions'][$code]        = $this->getPaymentOptions($code);
                $config['payment']['showpaymentoptions'][$code]    = $this->showPaymentOptions($code);
                $config['payment']['defaultpaymentoption'][$code]  = $this->getDefaultPaymentOption($code);
                $config['payment']['hidepaymentoptions'][$code]    = $this->hidePaymentOptions($code);
                $config['payment']['icon'][$code]         = $this->getIcon($code);
                $config['payment']['showcompanyfield'][$code] = $this->getCompanyField($code);
                $config['payment']['showkvk'][$code]      = $this->getKVK($code);
                $config['payment']['showvat'][$code]      = $this->getVAT($code);
                $config['payment']['showdob'][$code]      = $this->getDOB($code);
                $config['payment']['showpinmoment'][$code] = $this->getPinMoment($code);
                $config['payment']['pinmomentterminal'][$code] = $this->getPinLocationTerminal($code);
                $config['payment']['showforcompany'][$code] = $this->getCompany($code);
                $config['payment']['showforgroup'][$code] = $this->getCustomerGroup($code);

                $config['payment']['disallowedshipping'][$code] = $this->getDisallowedShippingMethods($code);
                $config['payment']['currentipisvalid'][$code]    = $this->methods[$code]->isCurrentIpValid();
                $config['payment']['currentagentisvalid'][$code] = $this->methods[$code]->isCurrentAgentValid();
                $config['payment']['defaultpaymentmethod'][$code] = $this->methods[$code]->isDefaultPaymentOption();

                $config['payment']['defaultinactive'][$code] = $this->isDefaultInactive($code);
                $config['payment']['allowedpaymentmethods'][$code] = $this->getIsAllowedByProduct($code);
            }
        }

        $config['payment']['useAdditionalValidation'] = $this->paynlConfig->getUseAdditionalValidation();

        return $config;
    }

    /**
     * @param $code
     * @return bool
     */
    protected function getIsAllowedByProduct($code)
    {
        $availableMethodsForCartProducts = $this->getCustomProductPaymentMethods();
        return in_array($code, $availableMethodsForCartProducts);
    }

    /**
     * Retrieve the quote/cart and check which methods to display at checkout
     *
     * @return arrays
     */
    protected function getCustomProductPaymentMethods()
    {
        if (self::$apm === null) {
            $methods = null;

            foreach ($this->cart->getItems() as $product) {
                $attr = $this->productRepository
                    ->getById($product->getProductId())
                    ->getCustomAttribute('paynl_product_allowed_payment_methods');

                if (!$attr) {
                    self::$apm = [];
                    return self::$apm;
                }

                $current = explode(',', $attr->getValue());
                $methods = $methods === null ? $current : array_intersect($methods, $current);

                if (empty($methods)) {
                    break;
                }
            }

            self::$apm = $methods ?? [];
        }

        return self::$apm;
    }


    /**
     * @param string $code
     * @return string
     */
    protected function isDefaultInactive($code)
    {
        $methodsString = $this->paynlConfig->getProductExclusive();
        $methodCodes = array_filter(explode(',', $methodsString));
        return in_array($code, $methodCodes);
    }

    /**
     * Get instructions text from config
     *
     * @param string $code
     *
     * @return string
     */
    protected function getInstructions($code)
    {
        return nl2br($this->escaper->escapeHtml($this->methods[$code]->getInstructions()));
    }

    /**
     * @param string $code
     * @return string
     */
    protected function getPaymentOptions($code)
    {
        return $this->methods[$code]->getPaymentOptions();
    }

    /**
     * @param string $code
     * @return string
     */
    protected function showPaymentOptions($code)
    {
        return $this->methods[$code]->showPaymentOptions();
    }

    /**
     * @param string $code
     * @return string
     */
    protected function getDefaultPaymentOption($code)
    {
        return $this->methods[$code]->getDefaultPaymentOption();
    }

    /**
     * @param string $code
     * @return string
     */
    protected function hidePaymentOptions($code)
    {
        return $this->methods[$code]->hidePaymentOptions();
    }

    /**
     * @param string $code
     * @return string
     */
    protected function getCompanyField($code)
    {
        return $this->methods[$code]->getCompanyField();
    }

    /**
     * @param string $code
     * @return string
     */
    protected function getKVK($code)
    {
        return $this->methods[$code]->getKVK();
    }

    /**
     * @param string $code
     * @return string
     */
    protected function getVAT($code)
    {
        return $this->methods[$code]->getVAT();
    }

    /**
     * @param string $code
     * @return string
     */
    protected function getDOB($code)
    {
        return $this->methods[$code]->getDOB();
    }

    /**
     * @param string $code
     * @return mixed
     */
    protected function getPinMoment($code)
    {
        return $this->methods[$code]->getPinMoment();
    }

    /**
     * @param string $code
     * @return mixed
     */
    protected function getPinLocationTerminal($code)
    {
        return $this->methods[$code]->getPinLocationTerminal();
    }

    /**
     * @param string $code
     * @return string
     */
    protected function getDisallowedShippingMethods($code)
    {
        return $this->methods[$code]->getDisallowedShippingMethods();
    }

    /**
     * @param string $code
     * @return string
     */
    protected function getCompany($code)
    {
        return $this->methods[$code]->getCompany();
    }

    /**
     * @param string $code
     * @return string
     */
    protected function getCustomerGroup($code)
    {
        return $this->methods[$code]->getCustomerGroup();
    }

    /**
     * @param string $code
     * @return string
     */
    protected function getIcon($code)
    {
        return $this->paynlConfig->getIconUrl($code);
    }
}
