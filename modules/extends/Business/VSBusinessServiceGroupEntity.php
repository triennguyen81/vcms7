<?php
/**
 * Class VSCartItemEntity
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */


class VSBusinessServiceGroupEntity extends VSEntity {
    /**
     * Store sub-items.
     * @var array
     */
    private $__services = [];

    /**
     * GetInstance
     * @return $__instance
     */
    
    /**
     * Check if this has sub item.
     * @return boolean
     */
    public function hasServices() {
        return count($this->__services);
    }
    /**
     * Add sub items.
     * @param  array $items - List of VSCartItemEntity
     */
    public function addService(VSEntity $service) {
        $this->__services[$service->getId()]= $service;
    }
    public function addServices($services = []) {
        $this->__services += $services;
    }
    public function services()
    {
        return $this->__services;
    }

}
