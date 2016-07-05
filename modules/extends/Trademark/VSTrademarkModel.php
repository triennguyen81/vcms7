<?php
/**
 * Class VSTrademarkModel
 */

class VSTrademarkModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'trademarks';
    protected $_primaryKey  = 'trademarks_id';
    protected $_fieldPrefix = 'trademarks_';
    protected $_trademarks  = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSTrademarkEntity');
    }

    public function getAll()
    {
        $trademarksData = $this->get(array(), array(), "LIMIT 0,10");
        foreach ($trademarksData as $k => $v) {
            $trademarkItem                              = clone $this->_entity->init($v);
            $this->_trademarks[$trademarkItem->getId()] = $trademarkItem;
        }

        return $this->_trademarks;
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
