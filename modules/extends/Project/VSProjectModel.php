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
    protected $_multipleCategory = true;
    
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
