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

    protected $_oTableName = TABLE_PREFIX . 'exercises_objects';
    protected $_oPrefix    = 'exercises_objects_';

    protected $_useCategory = true;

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
    }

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

    public function addToObject($object, $data = [], $objectId = 0)
    {
        if ($data['exercise_ids'] && $data['end_times_exercise']) {
            $data_exercise = array_combine($data['exercise_ids'], $data['end_times_exercise']);
            $modelExercise->removeFromItem('lesson', $elearningId);
            $modelExercise->addToItems('lesson', $elearningId, $data_exercise);
        }

        $classId = intval($classId);

        // If exercises' ids is empty, nothing to do next
        if (empty($exercisesArray) || !is_[$exercisesArray]) {
            return;
        }

        if (empty($object) || !isset($object)) {
            return;
        }
        // Start building mass insert query
        $data = array(
            $this->_oPrefix . 'object_type' => $object,
            $this->_oPrefix . 'object_id'   => $classId,
        );

        $arrValues = $arrBind = [];
        foreach ($exercisesArray as $key => $val) {
            if ($val == '' || empty($val)) {
                $data[$this->_oPrefix . 'end_time'] = date('Y-m-d', time() + 30 * 86400);
            } else {
                $date                               = VSDateTime::createFromFormat('d/m/Y', $val);
                $data[$this->_oPrefix . 'end_time'] = $date->format('Y-m-d');
            }

            $data[$this->_oPrefix . 'exercise_id'] = intval($key);
            $arrValues                             = array_merge(array_values($data), $arrValues);
            $arrBind[]                             = '(?,?,?,?)';
        }

        $insertSql = 'INSERT INTO ' . $this->_oTableName . ' ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Add exercises to class error');
        }
        return true;
    }

    public function removeFromItem($object, $itemId = 0, $exerciseId = 0)
    {
        if (empty($object) || empty($itemId)) {
            throw new VSException(__METHOD__ . ' - Object, item id is empty');
        }
        if (empty($exerciseId) || !isset($exerciseId)) {
            $sqlString = 'DELETE FROM ' . $this->_oTableName . ' WHERE ' . $this->_oPrefix . 'object_type=? AND ' . $this->_oPrefix . 'object_id=?';
            $arr_value = [$object, $itemId];
        } else {
            $sqlString = 'DELETE FROM ' . $this->_oTableName . ' WHERE ' . $this->_oPrefix . 'object_type=? AND ' . $this->_oPrefix . 'object_id=? AND ' . $this->_oPrefix . 'exercise_id=?';
            $arr_value = [$object, $itemId, $exerciseId];
        }

        $result = $this->query($sqlString, $arr_value);
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Remove exercise error');
        }

        return true;
    }

    public function getExerciseObjects($object, $itemId = [])
    {

        require_once 'VSExercise.php';

        $sqtString = 'SELECT e.*, o.* FROM ' . $this->_tableName . ' AS e ' .
        ' LEFT JOIN ' . $this->_oTableName . ' AS o ON e.' . $this->_fieldPrefix . 'id= o.' . $this->_oPrefix . 'exercise_id' .
        ' WHERE o.' . $this->_oPrefix . 'object_id in (' . VSString::implode(',', $itemId) . ') AND ' . $this->_oPrefix . 'object_type=?';

        $data      = $this->query($sqtString, [$object]);
        $exercises = [];
        foreach ($data as $row) {
            $item                      = $this->parseEntity($row);
            $exercise                  = new VSExercise($item, $row);
            $exercises[$item->getId()] = $exercise;
        }

        return $exercises;
    }
}
