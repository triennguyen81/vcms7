<?php
/**
 * Class VSSupportonlineModel
 */

class VSSupportonlineModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'support_online';
    protected $_primaryKey  = 'support_online_id';
    protected $_fieldPrefix = 'support_online_';
    private $__labelModel;

    public function __construct()
    {
        parent::__construct();
        $this->_entity      = VSEntity::getInstance()->load($this);
        $this->__labelModel = VSModel::getInstance()->load('Label');
    }

    public function getItem($id = 0, $reload = false)
    {
        $item   = parent::getItem($id, $reload);
        $labels = $this->__labelModel->getItemLabels($this, $item->getId());

        $item->addLabels($labels);

        return $item;
    }

    public function edit($id = 0, $data = array())
    {
        // Beginning transaction
        $this->start();
        parent::setNoCommit();

        parent::edit($id, $data);

        $labelIds = $data['labels'];
        $this->__addLabels($id, $labelIds);

        $this->end();

        return true;
    }

    private function __addLabels($itemId, $labelIds)
    {
        try {
            $this->__labelModel = VSModel::getInstance()->load('Label');
            $this->__labelModel->setNoCommit();
            $this->__labelModel->addLabels($this, $itemId, $labelIds);
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }
    }

    public function add($data = array())
    {
        // Beginning transaction
        $this->start();
        parent::setNoCommit();

        $itemId = parent::add($data);

        $labelIds = $data['labels'];
        if (!empty($labelIds)) {
            $this->__addLabels($itemId, $labelIds);
        }
        $this->end();

        return $itemId;
    }

    public function getAll()
    {
        /**
         * Determine condition
         */
        $where = array($this->_fieldPrefix . 'lang' => VSLanguageBackend::getInstance()->getContentLanguage()->getCode());

       

        $elements['where'] = $where;

        /**
         * For sorting
         */
        $orderBy = "";
        $sc      = "";

        $orderBy = $this->_fieldPrefix . 'id';
        $sc = ' DESC';
        $elements['order'] = $orderBy . $sc;

        

        $list     = $this->getPaging($elements);
        $data = array();
        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $data[$item->getId()]         = $item;
            $this->_items[$item->getId()] = $item;
        }

       
        return $data;
    }
}
