<?php
/**
 * Class VSPaymentStripeCardModel
 * @category Module
 * @package Payment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.4
 */

class VSPaymentStripeCardModel extends VSModelBackend
{
    protected $_tableName          = TABLE_PREFIX . 'payment_stripe_cards';
    protected $_primaryKey         = 'payment_stripe_cards_id';
    protected $_fieldPrefix        = 'payment_stripe_cards_';

    public function getById(VSPaymentStripeEntity $paymentStripe, $id = 0) {
        $data = $this->first([], [
            $this->_primaryKey => $id,
            $this->_fieldPrefix.'stripe_id' => $paymentStripe->getId(),
        ]);

        if(empty($data)) return null;

        return $this->parseEntity($data);
    }

    /**
     * Load list of card by specified stripe account
     *
     * @param VSPaymentStripeEntity $paymentStripe
     * @return array
     */
    public function loadByStripe(VSPaymentStripeEntity $paymentStripe):array {
        $data = $this->get([], [
            $this->_fieldPrefix.'stripe_id' => $paymentStripe->getId()
        ]);

        if(empty($data)) return [];

        $cards = $this->parseEntities($data);
        $paymentStripe->addCards($cards);

        return $cards;
    }

    public function hasCard($stripeId = 0) {
        return $this->count($this->_fieldPrefix.'stripe_id = '.intval($stripeId)) > 0;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
    }
}
