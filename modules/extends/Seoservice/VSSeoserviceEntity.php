<?php
/**
 * Class VSSeoserviceEntity
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSSeoserviceEntity extends VSEntity {
    private $__totalWebsite = 0;
    private $__totalQuotation = 0;
    private $__lastWebsiteId = 0;
    private $__lastQuotationTime = 0;

    public function lastQuotationTime() {
        return $this->__lastQuotationTime;
    }

    public function lastWebsiteId() {
        return $this->__lastWebsiteId;
    }

    public function totalWebsite() {
        return $this->__totalWebsite;
    }

    public function totalQuotation() {
        return $this->__totalQuotation;
    }

    public function init($data = array(), $fieldPrefix = "") {
        parent::init($data, $fieldPrefix);
        if(isset($data['total_website'])) $this->__totalWebsite = intval($data['total_website']);
        if(isset($data['total_quotation'])) $this->__totalQuotation = intval($data['total_quotation']);
        if(isset($data['last_website_id'])) $this->__lastWebsiteId = intval($data['last_website_id']);
        if(isset($data['last_quotation_time'])) $this->__lastQuotationTime = intval($data['last_quotation_time']);

        return $this;
    }
}
