<?php
/**
 * Class VSBookingModel
 * @category Module
 * @package Booking
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Booking 1.0
 */

class VSBookingModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'bookings';
    protected $_primaryKey  = 'bookings_id';
    protected $_fieldPrefix = 'bookings_';
    const NOT_VIEW          = 0;
    const VIEWED            = 1;
    const REPLIED           = 2;

    public function getByDateRange(VSDateTimeRange $dateRange, VSBusinessEntity $business = null) {
        $sql    = 'SELECT * FROM ' . $this->_tableName;
        $conditions = [];
        if(null !== $business) {
            $conditions[] = $this->_fieldPrefix.'business_id = '.$business->getId();
        }

        $conditions[] = $this->_fieldPrefix . 'time
                BETWEEN '.$this->doQuote($dateRange->getStartDate()->format(VSDateTime::DB_DATETIME)).'
                AND '.$this->doQuote($dateRange->getEndDate()->format(VSDateTime::DB_DATETIME));

        $sql .= ' WHERE '.VSString::implode(' AND ', $conditions);

        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll()
    {
        $elements = array(
            'pagesize' => VSSetting::s('booking_admin_pagesize', 20),
            'order'    => $this->_primaryKey . ' DESC',
        );

        $data = $this->getPagingData($elements);
        $bookings = $this->parseEntities($data);

        return $bookings;
    }

    public function countByStatus($status = self::NOT_VIEW)
    {
        $status = intval($status);
        $select = 'COUNT(' . $this->_primaryKey . ') as total';
        $groupBy = '';
        $hasVirtual = false;
        if($this->_entity->hasField('virtual')) {
            $select .= ', '.$this->_fieldPrefix.'virtual';
            $groupBy = ' GROUP BY '.$this->_fieldPrefix.'virtual';
            $hasVirtual = true;
        }

        $sql    = 'SELECT '.$select.' FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'view = '.$status.$groupBy;

        $data = $this->query($sql);

        $result = [];
        foreach($data as $row) {
            $virtualModule = 'booking';
            if($hasVirtual) $virtualModule = $row[$this->_fieldPrefix.'virtual'];

            $result[$virtualModule] = $row['total'];
        }

        return $result;
    }
}
