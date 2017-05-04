<?php
/**
 * Class VSSeoserviceKeywordPriceEntity
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSSeoserviceKeywordPriceEntity extends VSEntity {
    private $__keyword = null;

    public function keyword() {
        return $this->__keyword;
    }
    
    public function setKeyword(VSEntity $keyword) {
        $this->__keyword = $keyword;
    }
}
