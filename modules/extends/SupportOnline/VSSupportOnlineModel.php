<?php
/**
 * Class VSSupportOnlineModel
 */

class VSSupportOnlineModel extends VSModelBackend
{
    protected $_tableName     = TABLE_PREFIX . 'support_online';
    protected $_primaryKey    = 'support_online_id';
    protected $_fieldPrefix   = 'support_online_';
    protected $_supportOnline = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSSupportOnlineEntity');
    }

    public function getAll()
    {
        $supportonlinesData = $this->get(array(), array(), "LIMIT 0,10");
        foreach ($supportonlinesData as $k => $v) {
            $supportonlineItem = clone $this->_entity->init($v);
            $this->_supportOnline[$supportonlineItem->getId()] = $supportonlineItem;
        }

        return $this->_supportOnline;
    }

    public function getAllPublic()
    {
        $supportonlinesData = $this->get(
            array(

                $this->_primaryKey,
                $this->_fieldPrefix . 'skype',
                $this->_fieldPrefix . 'yahoo'
            ),
            array($this->_fieldPrefix . 'status >' => 0), "LIMIT 0,10");
        foreach ($supportonlinesData as $k => $v) {
            $supportonlineItem = clone $this->_entity->init($v);
            $this->_supportOnline[$supportonlineItem->getId()] = $supportonlineItem;
        }

        return $this->_supportOnline;
    }
}
