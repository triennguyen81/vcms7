<?php
/**
 * Class VSElearningExerciseModel
 * @category Module
 * @package Elearning
 * @author Spider (Thanh Tung) <tung.lct@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSElearningExerciseModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'exercises';
    protected $_primaryKey     = 'exercises_id';
    protected $_fieldPrefix    = 'exercises_';

    protected $_tableObject  = TABLE_PREFIX . 'exercises_objects';
    protected $_prefixObject = 'exercises_objects_';

    protected $_useCategory = true;

    public $modelObjectExercise = null;

    /**
     * GetItem
     * @param  integer $itemId
     * @param boolean $reload reload item (query db) or get it from cache
     * @return object return Entity object
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $exercise = parent::getItem($itemId, $reload);

        return $exercise;
    }

    public function getAll($filters = [])
    {
        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a ';

        /**
         * Determine condition
         */
        $condition = [];

        if (!empty($filters['ignore_ids'])) {
            $condition[] = 'a.' . $this->_primaryKey . ' NOT IN (' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }

        $order = '';
        // Default sorting
        $order = 'ORDER BY a.' . $this->_primaryKey . ' DESC';
        if (VSRequest::get('sort')) {
            $order = 'ORDER BY a.' . $this->_fieldPrefix . VSRequest::get('sort') . ' ' . VSRequest::get('order');
        }

        $limit = VSSetting::s('elearning_lession_admin_limit', 15);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        if (!empty($condition)) {
            $sql .= 'WHERE ' . VSString::implode(' AND ', $condition);
        }

        $sql .= ' ' . $order;

        $data      = $this->getPagingByCustomSQL($sql, $limit, $paging);
        $exercises = $this->parseEntities($data);

        if (!empty($filters['load_subjects'])) {
            $modelSubject = VSModel::load($this, 'Subject');
            $modelSubject->loadByExercises($exercises);
        }

        return $exercises;
    }

    public function addToObject($object, $data = [], $objectId = 0) {
        return $this->modelObjectExercise->addToObject($object, $data, $objectId);
    }

    public function removeFromObject($object, $objectId = 0, $exerciseId = 0)
    {
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object, object id is empty');
        }

        $values = [$object, $objectId];
        $sql    = 'DELETE FROM ' . $this->_tableObject . '
            WHERE ' . $this->_prefixObject . 'object_type = ?
                AND ' . $this->_prefixObject . 'object_id = ?';

        if (!empty(intval($exerciseId))) {
            $sql .= ' AND ' . $this->_prefixObject . 'exercise_id = ?';
            $values[] = $exerciseId;
        }

        $result = $this->query($sql, $values);
        if (false === $result) {
            throw new VSException(__METHOD__ . ' - Remove exercise error');
        }

        return true;
    }

    public function getByObject(VSEntity $object = null)
    {
        if (empty($object)) {
            return [];
        }

        $objectName = VSModule::parseName($object);

        $sql = 'SELECT e.*, eo.* FROM ' . $this->_tableName . ' AS e
            RIGHT JOIN ' . $this->_tableObject . ' AS eo
                ON e.' . $this->_fieldPrefix . 'id = eo.' . $this->_prefixObject . 'exercise_id
            WHERE eo.' . $this->_prefixObject . 'object_id = ' . $object->getId() . '
                AND eo.' . $this->_prefixObject . 'object_type = ' . $this->doQuote($objectName);

        $data = $this->query($sql);
        if (empty($data)) {
            return [];
        }

        $exercises = [];
        foreach ($data as $row) {
            $item     = $this->parseEntity($row);
            $exercise = $this->modelObjectExercise->parseEntity($row)->setExercise($item);

            $exercises[$item->getId()] = $exercise;
        }

        return $exercises;
    }

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);

        $modelElearning            = VSModel::load('Elearning');
        $this->modelObjectExercise = VSModel::load($modelElearning, 'ObjectExercise');
    }
}
