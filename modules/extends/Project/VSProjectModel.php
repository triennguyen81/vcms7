<?php
/**
 * Class VSProjectModel
 * @author BabyWolf (Tony Nguyen)
 */

class VSProjectModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . "projects";
    protected $_primaryKey  = "projects_id";
    protected $_fieldPrefix = "projects_";

    private $__labelModel = null;
    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
        $this->__labelModel = VSModel::getInstance()->load('Label');
    }

    private function __has($code = "",$ignoreId=0) {
        if(empty($code)) return null;

        $result = $this->count(
            $this->_fieldPrefix.'code='.$this->doQuote($code).
            (empty($ignoreId)?"":" AND ".$this->_fieldPrefix.'id <> '.intval($ignoreId))
        );
        if($result > 0) return true;

        return false;
    }

    /**
     * Overwrite edit method of backend model.
     */
    public function edit($id=0, $data=array()) {
        if($this->__has($data[$this->_fieldPrefix.'code'],$id)) {
            throw new VSException("Mã dự án bị trùng lặp với mã của dự án khác",'project_add_duplicate_code');
        }

        try {
            parent::setNoCommit();
            parent::edit($data);

            $labelIds = $data[$this->_fieldPrefix.'fields'];
            $labelIds[] = $data[$this->_fieldPrefix.'status'];
            $labelIds[] = $data[$this->_fieldPrefix.'circumstance'];

            if(!empty($labelIds)) {
                $this->__addLabels($itemId, $labelIds);
            }

            $this->end();
        }
        catch(VSException $e) {
            $this->back();
            throw $e;
        }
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

    /**
     * Overwrite add method of backend model.
     */
    public function add($data = array()) {
        // Check if code is duplicate
        if($this->__has($data[$this->_fieldPrefix.'code'])) {
            throw new VSException("Mã dự án bị trùng lặp với mã của dự án khác",'project_add_duplicate_code');
        }
        // Begin transaction
        $this->start();

        try {
            parent::setNoCommit();
            parent::add($data);

            $labelIds = $data[$this->_fieldPrefix.'fields'];
            $labelIds[] = $data[$this->_fieldPrefix.'status'];
            $labelIds[] = $data[$this->_fieldPrefix.'circumstance'];

            if(!empty($labelIds)) {
                $this->__addLabels($itemId, $labelIds);
            }

            $this->end();
        }
        catch(VSException $e) {
            $this->back();
            throw $e;
        }
    }

    public function getAll($getActive = false)
    {
        $elms = array();
        if ($getActive) {
            $elms['where'] = array($this->_fieldPrefix.'status' => 1);
        }
        $elms['order'] = $this->_fieldPrefix.'code';

        $data = $this->getPaging($elms);
        $projects = array();
        foreach ($data as $k => $v) {
            $project = clone $this->_entity->init($v);
            $projects[$project->getId()] = $project;
        }

        $this->_items = array_merge($projects,$this->_items);

        return $projects;
    }
}
