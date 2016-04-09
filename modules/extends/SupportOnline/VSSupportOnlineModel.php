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
    private $__labelModel;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
        $this->__labelModel = VSModel::getInstance()->load('Label');
    }

    public function getItem($id = 0, $reload=false) {
        $item = parent::getItem($id,$reload);
        $labels    = $this->__labelModel->getItemLabels($this, $item->getId());

        $item->addLabels($labels);

        return $item;
    }

    public function edit($id = 0, $data = array()) {
        // Beginning transaction
        $this->start();
        parent::setNoCommit();

        parent::edit($id, $data);

        $labelIds = $data[$this->_fieldPrefix.'labels'];
        $this->__addLabels($id, $labelIds);

        $this->end();
        
        return true;
    }

    private function __addLabels($itemId, $labelIds) {
        try {
            $this->__labelModel = VSModel::getInstance()->load('Label');
            $this->__labelModel->setNoCommit();
            $this->__labelModel->addLabels($this, $itemId, $labelIds);
        }
        catch(VSException $e) {
            $this->back();
            throw $e;
        }
    }

    public function add($data = array()) {
        // Beginning transaction
        $this->start();
        parent::setNoCommit();

        $itemId = parent::add($data);

        $labelIds = $data[$this->_fieldPrefix.'labels'];
        if(!empty($labelIds)) {
            $this->__addLabels($itemId, $labelIds);
        }
        $this->end();

        return $itemId;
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
