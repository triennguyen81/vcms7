<?php
/**
 * Class VSContactInformationFieldModel
 * @category Module
 * @package Contact
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Contact 1.2
 */

class VSContactInformationFieldModel extends VSModelBackend
{
    private static $__instance = null;

    protected $_primaryKey = 0;
    protected $_tableName = '';
    protected $_fieldPrefix = '';

    protected $_tableString  = TABLE_PREFIX . 'contact_information_strings';
    protected $_prefixString = 'contact_information_strings_';

    protected $_tableLocation  = TABLE_PREFIX . 'contact_information_locations';
    protected $_prefixLocation = 'contact_information_locations_';

    public function updateStringField($id = 0, $value = '') {
        $this->_tableName = $this->_tableString;
        $this->_fieldPrefix = $this->_prefixString;
        $this->_primaryKey = $this->_prefixString.'id';

        $this->updateField($id, 'value', $value);
    }

    public function updateLocationField($id = 0, $field = '', $value = '') {
        $this->_tableName = $this->_tableLocation;
        $this->_fieldPrefix = $this->_prefixLocation;
        $this->_primaryKey = $this->_prefixLocation.'id';

        $this->updateField($id, $field, $value);
    }

    public function loadValues($informations = []) {
        if(empty($informations)) return;

        $informationIds = VSString::implode(VSArray::keys($informations), ',');
        // Load string fields
        $sqlString = 'SELECT * FROM '.$this->_tableString.'
            WHERE '.$this->_prefixString.'information_id IN ('.$informationIds.')';
        $dataString = $this->query($sqlString);

        foreach ($dataString as $row) {
            $fieldString = VSContactInformationString::create($row);
            if(empty($informations[$fieldString->getInformationId()])) continue;

            $information = $informations[$fieldString->getInformationId()];
            $information->addField($fieldString);
        }

        // Load location fields
        $sqlLocation = 'SELECT * FROM '.$this->_tableLocation.'
            WHERE '.$this->_prefixLocation.'information_id IN ('.$informationIds.')';
        $dataLocation = $this->query($sqlLocation);

        foreach ($dataLocation as $row) {
            $fieldLocation = VSContactInformationLocation::create($row);
            if(empty($informations[$fieldLocation->getInformationId()])) continue;

            $information = $informations[$fieldLocation->getInformationId()];
            $information->addField($fieldLocation);
        }
    }

    public function addValues(VSContactInformationEntity $information, $data = []) {
        if(empty($information->getId())) {
            throw new VSException(__METHOD__.' - Information id not valid');
        }

        /**
         * These processes should build mass insert string but might be later update.
         */
        // For string type field
        $stringFieldData[$this->_prefixString.'information_id'] = $information->getId();
        foreach($data['string'] as $key => $values) {
            $stringFieldData[$this->_prefixString.'key'] = $key;
            foreach($values as $value) {
                if(empty($value)) continue;

                $stringFieldData[$this->_prefixString.'value'] = $value;
                $this->insert($stringFieldData, $this->_tableString);
            }
        }

        // For location type field
        $locationFieldData[$this->_prefixLocation.'information_id'] = $information->getId();
        foreach($data['location'] as $location) {
            if(empty($location['address'])) continue;

            $locationFieldData[$this->_prefixLocation.'address'] = $location['address'];
            $locationFieldData[$this->_prefixLocation.'latitude'] = intval($location['latitude']);
            $locationFieldData[$this->_prefixLocation.'longitude'] = intval($location['longitude']);

            $this->insert($locationFieldData, $this->_tableLocation);
        }
    }

    /**
     * This just for locking parent processes
     */
    public function add($data = [], $options = [])
    {}
    public function edit($id = 0, $data = [], $options = [])
    {}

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
    //     $elements = [];
    //     $where    = [$this->_fieldPrefix . '' => ];
    //     if ($active) {
    //         $where = array_merge($where, [$this->_fieldPrefix . 'status' => 1]);
    //     }
    //     $elements['where']    = $where;
    //     $elements['pagesize'] = ;
    //
    //     $data  = $this->getPagingData($elements);
    //     $items = [];
    //     foreach ($data as $k => $v) {
    //         $item                  = clone $this->_entity->init($v);
    //         $items[$item->getId()] = $item;
    //     }
    //
    //     $this->_items = array_merge($items, $this->_items);
    //
    //     return $items;
    // }
}
