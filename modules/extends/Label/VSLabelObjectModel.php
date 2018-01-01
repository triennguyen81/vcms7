<?php
/**
 * Class LabelObjectModel
 * @category Module
 * @package Label
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSLabelObjectModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'labels_objects';
    protected $_primaryKey     = 'labels_objects_id';
    protected $_fieldPrefix    = 'labels_objects_';
    protected $_cTable         = TABLE_PREFIX . 'labels';
    protected $_cPrefix        = "labels_";

    public function addLabelIdsToItem($item, $callback="addLabelId") {
        if(!method_exists($item,$callback)) {
            throw new VSException(__METHOD__." - Method ".get_class($item)."::".$callback." does not exist");
        }
        
        $sql = "SELECT * FROM ".$this->_tableName.
            " WHERE ".$this->_fieldPrefix."item_id = ".$item->getId().
            " AND ".$this->_fieldPrefix."object_type=".$this->doQuote($item->getModuleName());
        $data = $this->query($sql);

        foreach($data as $loData) {
            $item->$callback($loData[$this->_fieldPrefix.'labels_id']);
        }
    }

    public function addLabelsToItems($items,$labels,$callback="addLabel") {
        if(empty($items) || empty($labels)) return;

        // Checking if callback method is exists
        $tItem = current($items);
        $callbackExist = false;
        if(method_exists($tItem,$callback)) $callbackExist = true;

        $itemIds = array_keys($items);
        $labelIds = array_keys($labels);
        $sql = "SELECT * FROM ".$this->_tableName.
            " WHERE ".$this->_fieldPrefix."item_id IN (".implode(",",$itemIds).")".
            " AND ".$this->_fieldPrefix."labels_id IN (".implode(",",$labelIds).")".
            " AND ".$this->_fieldPrefix."object_type=".$this->doQuote(current($items)->getModuleName());

        $data = $this->query($sql);
        foreach($data as $loData) {
            if(isset($labels[$loData[$this->_fieldPrefix.'labels_id']]))
                $label = $labels[$loData[$this->_fieldPrefix.'labels_id']];
            if(isset($items[$loData[$this->_fieldPrefix.'item_id']]))
                $item = $items[$loData[$this->_fieldPrefix.'item_id']];

            if(empty($label) || empty($item)) continue;
            if($callbackExist)
                $item->$callback($label);
            else {
                throw new VSException(__METHOD__." - Method ".get_class($item)."::".$callback." does not exist");
            }
        }
    }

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

}
