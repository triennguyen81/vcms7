<?php
/**
 * Class VSElearningStudenModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5
 */

class VSElearningStudentModel extends VSUserModel
{
    private static $__instance  = null;
    protected $_tableUserClass  = TABLE_PREFIX . 'users_classes';
    protected $_prefixUserClass = 'users_classes_';

    public function __createEnrollCode($length, $skuClass = '')
    {
        $characters       = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);

        $enrollCode = '';
        if ($number <= 0 || !is_numeric($number)) {
            $number = 10;
        }

        for ($i = 0; $i < $length; $i++) {
            $enrollCode .= $characters[rand(0, $charactersLength - 1)];
        }

        if (empty($skuClass)) {
            return $enrollCode;
        }

        return $skuClass . '-' . $enrollCode;
    }

    public function addToClass(VSElearningClassEntity $class, $data = [])
    {
        if (empty($data)) {
            return;
        }

        // Start building mass insert query
        $dataUser = [
            $this->_prefixUserClass . 'class_id' => $class->getId(),
        ];

        $arrValues = $arrBind = [];
        foreach ($data as $userId => $inputData) {
            if(empty($inputData['id'])) continue;

            $dataUser[$this->_prefixUserClass . 'user_id']     = $userId;
            $dataUser[$this->_prefixUserClass . 'status']      = 1;
            $dataUser[$this->_prefixUserClass . 'is_enrolled'] = 0;
            $dataUser[$this->_prefixUserClass . 'enroll_code'] = $this->__createEnrollCode(6, $class->getSku());

            $limitTime = $inputData['limit_time'];
            if (empty($limitTime)) {
                $limitTime = VSDateTime::create()->format(VSDateTime::DB_DATETIME);
            } else {
                $limitTime = VSDateTime::createFromFormat('d/m/Y', $limitTime)->format(VSDateTime::DB_DATETIME);
            }

            $dataUser[$this->_prefixUserClass . 'limit_time'] = $limitTime;

            $arrValues = VSArray::merge(VSArray::values($dataUser), $arrValues);
            $arrBind[] = '(?,?,?,?,?,?)';
        }

        if(empty($arrValues)) return true;
        
        $insertSql = 'INSERT INTO ' . $this->_tableUserClass . '
             (' . VSDatabase::getColumnString('', VSArray::keys($dataUser)) . ')
             VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if (false === $result) {
            throw new VSException(__METHOD__ . ' - Add user to class error');
        }

        return true;
    }

    public function getByClassId($classId = 0)
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . ' - Id class is empty');
        }

        $classId = intval($classId);

        $sql = 'SELECT uc.*, u.* FROM ' . $this->_tableUserClass . ' uc
            LEFT JOIN ' . $this->_tableName . ' u
                ON u.' . $this->_fieldPrefix . 'id = uc.' . $this->_prefixUserClass . 'user_id
            WHERE uc.' . $this->_prefixUserClass . 'class_id = ' . $classId . '
            ORDER BY uc.' . $this->_prefixUserClass . 'limit_time';

        $data = $this->query($sql);

        $users = [];
        foreach ($data as $row) {
            $classUser = $this->parseEntity($row);
            $users[$classUser->getId()] = $classUser;
        }

        return $users;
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
        $this->_entity->mapFields($this->getColumns($this->_tableUserClass));

        $this->modelUser = VSModel::load('User');
    }

    public function getAll($active = false)
    {
        // $elements = [];
        // $where    = [$this->_prefixUserClass . '' => ];
        // if ($active) {
        //     $where = VSArray::merge($where, [$this->_prefixUserClass . 'status' => 1]);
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
