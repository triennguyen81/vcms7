<?php
/**
 * Class VSbannerModel
 */

class VSBannerModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'banners';
    protected $_primaryKey = 'banners_id';
    protected $_banners = array();
    protected $_fieldPrefix      = 'banners_';
    protected $_multipleCategory = true;
    private $__data              = array();
    private $__lang;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSBannerEntity');
    }

    public function getAll() {
        $bannersData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($bannersData as $k => $v) {
            $bannerItem = clone $this->_entity->init($v);
            $this->_banners[$bannerItem->getId()] = $bannerItem;
        }

        return $this->_banners;
    }
    public function add($data = array())
    {
        $this->start();
        if (empty($data)) {
            return;
        }
        $itemId = parent::add($data);
        $this->end();
        return $itemId;
    }
}
