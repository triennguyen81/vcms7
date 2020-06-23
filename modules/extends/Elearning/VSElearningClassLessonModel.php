<?php
/**
 * Class VSElearningClassLessonModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSElearningClassLessonModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'classes_lessons';
    protected $_primaryKey     = 'classes_lessons_id';
    protected $_fieldPrefix    = 'classes_lessons_';

    protected $_tableLesson  = TABLE_PREFIX . 'lessons';
    protected $_prefixLesson = 'lessons_';

    public $modelLesson = null;

    public function getItem($classLessonId = 0, $reload = false) {
        $classLesson = parent::getItem($classLessonId, $reload);
        $classLesson->addLesson(
            $this->modelLesson->getItem($classLesson->getLessonId())
        );

        return $classLesson;
    }

    public function addToClass(VSElearningClassEntity $class, $data = []) {
        // If no lesson added, just return
        if (empty($data)) {
            return;
        }

        // Start building mass insert query
        $dataLesson = [$this->_fieldPrefix . 'class_id' => $class->getId()];

        $arrValues = $arrBind = [];
        foreach ($data as $key => $inputData) {
            if(empty($inputData['id'])) continue;

            $dataLesson[$this->_fieldPrefix . 'lesson_id'] = $inputData['id'];

            $inputStartTime = $inputData['start_time'];
            if (empty($inputStartTime)) {
                $startTime = VSDateTime::create()->setTime(0,0,0)->format(VSDateTime::DB_DATETIME);
            } else {
                $startTime = VSDateTime::createFromFormat('d/m/Y', $inputStartTime)->setTime(0,0,0)->format(VSDateTime::DB_DATETIME);
            }

            $dataLesson[$this->_fieldPrefix . 'start_time'] = $startTime;

            $inputEndTime = $inputData['end_time'];;
            if (empty($inputEndTime)) {
                $endTime = VSDateTime::create()->addDay(1)->setTime(0,0,0)->format(VSDateTime::DB_DATETIME);
            } else {
                $endTime = VSDateTime::createFromFormat('d/m/Y', $inputEndTime)->addDay(1)->setTime(0,0,0)->format(VSDateTime::DB_DATETIME);
            }

            $dataLesson[$this->_fieldPrefix . 'end_time'] = $endTime;

            $arrValues = VSArray::merge(VSArray::values($dataLesson), $arrValues);
            $arrBind[] = '(?,?,?,?)';
        }

        if(empty($arrValues)) return;

        $insertSql = 'INSERT INTO ' . $this->_tableName . '
            (' . VSDatabase::getColumnString('', VSArray::keys($dataLesson)) . ')
            VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if (false === $result) {
            throw new VSException(__METHOD__ . ' - Add lessions to class error');
        }

        return true;
    }

    public function getByClassId($classId = 0)
    {
        if (empty($classId)) {
            throw new VSExeption(__METHOD__ . ' - Object or object id is empty');
        }

        $classId = intval($classId);

        $sql = 'SELECT cl.*, l.* FROM ' . $this->_tableName . ' cl
             LEFT JOIN ' . $this->_tableLesson . ' l
                 ON l.' . $this->_prefixLesson . 'id = cl.' . $this->_fieldPrefix . 'lesson_id
             WHERE cl.' . $this->_fieldPrefix . 'class_id = ' . $classId . '
             ORDER BY cl.' . $this->_fieldPrefix . 'start_time, cl.' . $this->_fieldPrefix . 'end_time';

        $data = $this->query($sql);
        if (empty($data)) {
            return [];
        }

        $lessons = [];
        foreach ($data as $row) {
            $lesson = $this->modelLesson->parseEntity($row);
            $classLesson = $this->parseEntity($row);
            $classLesson->addLesson($lesson);

            $lessons[$lesson->getId()] = $classLesson;
        }

        return $lessons;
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

        $this->_entity     = VSEntity::getInstance()->load($this);
        $this->modelLesson = VSModel::load('Elearning');
    }

    public function getAll($active = false)
    {
        // $elements = [];
        // $where    = [$this->_fieldPrefix . '' => ];
        // if ($active) {
        //     $where = VSArray::merge($where, [$this->_fieldPrefix . 'status' => 1]);
        // }
        // $elements['where'] = $where;
        // $elements['pagesize'] = ;
        //
        // $data     = $this->getPaging($elements);
        // $items = [];
        // foreach ($data as $k => $v) {
        //     $item                     = clone $this->_entity->init($v);
        //     $items[$item->getId()] = $item;
        // }
        //
        // $this->_items = VSArray::merge($items, $this->_items);
        //
        // return $items;
    }
}
