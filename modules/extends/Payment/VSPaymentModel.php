<?php
/**
 * Class VSOrderModel
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSPaymentModel extends VSModelBackend
{
    protected $_tableName          = TABLE_PREFIX . 'user_payments';
    protected $_primaryKey         = 'user_payments_id';
    protected $_fieldPrefix        = 'user_payments_';

    public $modelStripe = null;

    public function add($data = [], $options = []) {
        $paymentId = parent::add($data, $options);

        $this->modelStripe->add([
            'payment_id' => $paymentId,
            'user' => $data['user']
        ]);

        return $paymentId;
    }

    /**
     * Get payment entity by specified user
     *
     * @param VSUserEntity $user
     * @param boolean $autoCreate  If TRUE, payment entity will be auto created if there is no result.
     * @return VSPaymentEntity
     */
    public function getByUser(VSUserEntity $user, $autoCreate = false):VSPaymentEntity {
        $data = $this->first([], [
            $this->_fieldPrefix.'user_id' => $user->getId()
        ]);
        
        // Create new payment if auto create flagged
        if(empty($data) && $autoCreate) {
            $paymentId = $this->add([
                'user_id' => $user->getId(),
                'gateway_object' => 'Stripe',
                'user' => $user
            ]);

            $payment = $this->getItem($paymentId);
        }
        else $payment = $this->parseEntity($data);

        $this->modelStripe->loadByPayment($payment);

        return $payment;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);

        $this->modelStripe = VSModel::load($this, 'Stripe');
    }
}
