<?php
/**
 * Class VSEventModel
 */

class VSEventModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'events';
    protected $_primaryKey = 'events_id';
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
}
