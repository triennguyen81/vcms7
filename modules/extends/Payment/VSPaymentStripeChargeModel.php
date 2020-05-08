<?php
/**
 * Class VSPaymentStripeCardModel
 * @category Module
 * @package Payment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.4
 */

class VSPaymentStripeChargeModel extends VSModelBackend
{
    protected $_tableName          = TABLE_PREFIX . 'payment_stripe_charges';
    protected $_primaryKey         = 'payment_stripe_charges_id';
    protected $_fieldPrefix        = 'payment_stripe_charges_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
    }
}
