<?php
/**
 * Class VSFormbuilderModel
 * @category Module
 * @package Formbuilder
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Formbuilder 1.0
 */

class VSFaqsModel extends VSModelBackend {
    private static $__instance = null;

    // Schema config
    protected $_tableName   = TABLE_PREFIX . 'faqs';
    protected $_primaryKey  = 'faqs_id';
    protected $_fieldPrefix = 'faqs_';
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
        $this->modelQuestion = VSModel::load($this,'Question');
    }
    public function getAll()
    {
        $data     = $this->getPagingData($elements);
        $items = $this->parseEntities($data);
        return $items;
    }
    public function loadItems($faqs = null)
    {
        $items = $this->modelQuestion->getByObjectId($faqs->getId());
        $faqs->setItems($items);
        return;
    }
    
    public function getItem($id = 0, $reload= false)
    {
        $item = parent::getItem($id);
        $this->loadItems($item);
        return $item;
    }
    public function suggest($keyword = '', $ignoreIds = '', $limit = 30)
    {
        $conditions = [];
        $conditions[] = $this->_fieldPrefix . 'name LIKE ' . $this->doQuote('%' . $keyword . '%');
        $conditions[] = $this->_fieldPrefix . 'status = 1';

        if (!empty($ignoreIds)) {
            $conditions[] = $this->_primaryKey . ' NOT IN(' . $ignoreIds . ')';
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . VSString::implode(' AND ', $conditions) . ' LIMIT 0,' . $limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }
}
