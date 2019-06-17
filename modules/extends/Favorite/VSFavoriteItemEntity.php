<?php
/**
 * Class VSFavoriteItemEntity
 * @category Module
 * @package Favorite
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSFavoriteItemEntity extends VSEntity {
    private $__object = null;

    public function object() {
        return $this->__object;
    }
    
    public function addObject(VSEntity $object) {
        $this->__object = $object;
    }

    public function __construct() {
        parent::__construct();
    }
}
