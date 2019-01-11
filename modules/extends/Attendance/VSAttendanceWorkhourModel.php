<?php
/**
 * Class VSAttendanceWorkhourModel
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @since VCMS 7.5, Attendance 1.0.1
 */

class VSAttendanceWorkhourModel extends VSModelERP
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'work_hours';
    protected $_primaryKey     = 'work_hours_id';
    protected $_fieldPrefix    = 'work_hours_';

    public function getCurrent() {
        $data = $this->get([],[
            $this->_fieldPrefix.'status' => 1
        ],
        'ORDER BY '.$this->_fieldPrefix.'weekday, '.$this->_fieldPrefix.'start_time');

        return $this->parseEntities($data);
    }

    private function __addSession($data = []) {
        if(empty($data)) {
            throw new VSException(__METHOD__.' - Session data is empty');
        }

        $this->add($data);
    }

    public function save($data = [])
    {
        if (empty($data) || empty($data['weekday'])) {
            VSAlert::setInfo($this->lang->t('attendance_workhour_save_empty', 'Không có dữ liệu nào được cập nhật'));
            return;
        }

        foreach($data['weekday'] as $key => $weekdayNumber) {
            if(empty(intval($weekdayNumber))) continue;

            $dataSession = [
                'title' => $data['title'][$key],
                'weekday' => $data['weekday'][$key],
                'start_time' => $data['start_time'][$key].':00',
                'end_time' => $data['end_time'][$key].':00',
                'status' => 1
            ];

            $this->__addSession($dataSession);
        }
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
    }

    // public function getAll($active = false)
    // {
    //     $elements = array();
    //     $where    = array($this->_fieldPrefix . '' => );
    //     if ($active) {
    //         $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
    //     }
    //     $elements['where'] = $where;
    //     $elements['pagesize'] = ;
    //
    //     $data     = $this->getPagingData($elements);
    //     $items = array();
    //     foreach ($data as $k => $v) {
    //         $item                     = clone $this->_entity->init($v);
    //         $items[$item->getId()] = $item;
    //     }
    //
    //     $this->_items = array_merge($items, $this->_items);
    //
    //     return $items;
    // }
}
