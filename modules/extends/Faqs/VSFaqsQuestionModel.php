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

class VSFaqsQuestionModel extends VSModelBackend {
    private static $__instance = null;

    // Schema config
    protected $_tableName   = TABLE_PREFIX . 'faqs_questions';
    protected $_primaryKey  = 'faqs_questions_id';
    protected $_fieldPrefix = 'faqs_questions_';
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
    public function getAll()
    {
        $data     = $this->getPagingData($elements);
        $items = $this->parseEntities($data);
        return $items;
    }
    public function getByObjectId($id = 0)
    {
        $sql = "SELECT * FROM " . $this->_tableName . ' WHERE ' . $this->_fieldPrefix . 'faqs_id = ' . $id;
        $data = $this->query($sql);
        $items = $this->parseEntities($data);
        return $items;
    }
    public function loadByObject($object = null)
    {
        if ($object == null) {
            throw new VSException(__METHOD__ . ' - Object not exist.');
        }
        $sql = "SELECT * FROM " . $this->_tableName . ' WHERE ' . $this->_fieldPrefix . 'object_id = ' . $object->getId();
        $data = $this->query($sql);
        $items = $this->parseEntities($data);
        $object->setQuestions($items);
        return $items;
    }
    public function addQuestion($data = [], $objectId = 0, $object ='')
    {
        foreach ($data['question'] as $key => $value) {
            if($value !=''){
                $item['question'] = $value;
                $item['answer'] = $data['answer'][$key];
                $faqsData[] = $item;
            }
        }
        foreach ($faqsData as $value) {
            $value['object_id'] = $objectId;
            $value['object_type'] = $object;
            parent::add($value);
        }
    }
}
