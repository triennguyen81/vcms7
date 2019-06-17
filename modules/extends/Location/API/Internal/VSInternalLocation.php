<?php
/**
 * Class VSInternalLocationEntity
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4, Location 1.0
 */

class VSInternalLocation extends VSLocation implements VSLocationInterface {
    private $__entity = null;

    public function mappingData() {
        $data = array(
            'type' => 'Internal',
        );

        $productId = 0;
        if($this->__entity instanceof VSProductEntity) $productId = $this->__entity->getId();

        $data['productId'] = $productId;

        return $data;
    }
    /**
     * Get shipping fee.
     * @param  integer $cartTotal - Cart total to calculate fee.
     * @return float
     */
    public function fee($cartTotal = 0) {
        if(!$this->__entity instanceof VSProductEntity) return 0;

        $fee = $this->__entity->sellPrice();
        foreach($this->__entity->tierPrices() as $price) {
            if($cartTotal >= $price->getQuantity()) {
                $fee = $price->getPrice();
            }
        }

        return $fee;
    }

    public function setEntity(VSProductEntity $entity = null) {
        $this->__entity = $entity;
    }

    /**
     * Constructor.
     * @param  VSProductEntity $entity
     */
    public function __construct(VSProductEntity $entity = null) {
        parent::__construct();

        $this->setEntity($entity);
    }
}
