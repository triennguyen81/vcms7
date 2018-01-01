<?php
/**
 * Class VSSeoserviceAchieveEntity
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMs 7.5, Seoservice 1.0.1
 */

class VSSeoserviceAchieveEntity extends VSEntity {
    private $__keyword = null;

    public function keyword() {
        return $this->__keyword;
    }

    public function setKeyword(VSEntity $keyword) {
        $this->__keyword = $keyword;
        return $this;
    }

    public function __construct() {
        parent::__construct();
    }
}
