<?php
/**
 * Class VSEventModel
 */

class VSEventModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'events';
    protected $_primaryKey = 'events_id';
    protected $_fieldPrefix    = 'events_';
    protected $_events = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSEventEntity');
    }

    public function getAll() {
        $eventsData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($eventsData as $k => $v) {
            $eventItem = clone $this->_entity->init($v);
            $this->_events[$eventItem->getId()] = $eventItem;
        }

        return $this->_events;
    }
    /**
     * Overwrite add method of parent.
     * @param  array $data - Data to add.
     * @author BabyWolf (Tony Nguyen)
     */
    public function add($data = array())
    {
        // Proccess start time
        if (empty($data[$this->_fieldPrefix . 'start_date'])) {
            $datetime = date("Y-m-d H:i:s", time());
        } else {
            $inputDatetime = $data[$this->_fieldPrefix . 'start_date'] . " " . $data[$this->_fieldPrefix.'start_time'] . ":00";
            $datetime      = VSDatetime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $inputDatetime);
        }
        $data[$this->_fieldPrefix . 'start_day'] = $datetime;

        // Proccess end time
        if (empty($data[$this->_fieldPrefix . 'end_date'])) {
            $datetime = date("Y-m-d H:i:s", time());
        } else {
            $inputDatetime = $data[$this->_fieldPrefix . 'end_date'] . " " . $data[$this->_fieldPrefix.'end_time'] . ":00";
            $datetime      = VSDatetime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $inputDatetime);
        }
        $data[$this->_fieldPrefix . 'end_day'] = $datetime;

        $itemId = parent::add($data);

        return $itemId;
    }
}
