<?php
/**
 * Class VSReviewModel
 * @category Module
 * @package Review
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5
 */

require_once __DIR__.DS.'VSReview'.PHP_EXT;

class VSReviewModel extends VSModelBackend {
    protected $_tableName = TABLE_PREFIX.'reviews';
    protected $_primaryKey = 'reviews_id';
    protected $_fieldPrefix = 'reviews_';

    public function loadByObjects($objects = []) {
        $moduleName = VSModule::parseName(VSArray::first($objects));
        $objectIds = VSArray::removeEmpty(VSArray::parseInt(VSArray::keys($objects)));

        $conditionString = ' WHERE '.$this->_fieldPrefix.'object_type = '.$this->doQuote($moduleName).'
            AND '.$this->_fieldPrefix.'object_id IN ('.VSString::implode(',',$objectIds).')
            AND '.$this->_fieldPrefix.'status = 1';

        $sumSql = 'SELECT AVG('.$this->_fieldPrefix.'rate) AS avg_rate, COUNT(*) as sum_total,'.
            $this->_fieldPrefix.'object_id
            FROM '.$this->_tableName.$conditionString.'
            GROUP BY '.$this->_fieldPrefix.'object_id';
        $data = $this->query($sumSql);
        
        if(empty($data)) return;

        foreach($data as $row) {
            if(!isset($objects[$row[$this->_fieldPrefix.'object_id']])) continue;
            $object = $objects[$row[$this->_fieldPrefix.'object_id']];
            $review = new VSReview($row);
            $object->setReview($review);
        }
    }

    public function loadByObject(VSEntity $object) {
        $moduleName = VSModule::parseName($object);

        $conditionString = ' WHERE '.$this->_fieldPrefix.'object_type = '.$this->doQuote($moduleName).'
            AND '.$this->_fieldPrefix.'object_id = '.$object->getId().'
            AND '.$this->_fieldPrefix.'status = 1';

        $sumSql = 'SELECT AVG('.$this->_fieldPrefix.'rate) AS avg_rate, COUNT(*) as sum_total,
            SUM(IF('.$this->_fieldPrefix.'rate = 5,1,0)) as sum_rate5,
            SUM(IF('.$this->_fieldPrefix.'rate = 4,1,0)) as sum_rate4,
            SUM(IF('.$this->_fieldPrefix.'rate = 3,1,0)) as sum_rate3,
            SUM(IF('.$this->_fieldPrefix.'rate = 2,1,0)) as sum_rate2,
            SUM(IF('.$this->_fieldPrefix.'rate = 1,1,0)) as sum_rate1
            FROM '.$this->_tableName.$conditionString;
        $sumResult = VSArray::first($this->query($sumSql));
        $review = new VSReview($sumResult);

        if(VSSetting::s($moduleName.'_review_load_items', 0)) {
            $sql = 'SELECT * FROM '.$this->_tableName.$conditionString;
            $data = $this->query($sql);

            $reviewItems = $this->parseEntities($data);

            $review->addItems($reviewItems);
        }

        $object->setReview($review);

        return $review;
    }

    public function add($data = [], $options = []) {
        $data['cookie'] = VSCookie::system();
        $data['rate'] = intval($data['rate']);
        $data['object_id'] = abs(intval($data['object_id']));
        $data['status'] = VSSetting::s('review_moderate', 1)?0:1;

        $data = $this->__validate($data);

        return parent::add($data, $options);
    }

    /**
     * Validate a review
     *
     * @param array $data
     * @return array
     * @throws VSException
     */
    public function __validate($data = []):array {

        if(empty($data['cookie']) || empty($data['rate'])
        || empty($data['object_type']) || empty($data['object_id'])
        || $data['rate'] < 1 || $data['rate'] > 10) {
            throw new VSException('Yêu cầu của bạn không hợp lệ', 'review_send_invalid');
        }
        
        try {
            $modelObject = VSModel::load($data['object_type']);
            $object = $modelObject->getItem($data['object_id']);
            $data['object_title'] = $object->getTitle();
        }
        catch(VSException $e) {
            throw new VSException('Không xác định được đối tượng gửi đánh giá', 'review_no_object');
        }

        $result = $this->count(
            $this->_fieldPrefix.'object_type = '.$this->doQuote($data['object_type']).'
            AND '.$this->_fieldPrefix.'object_id = '.$data['object_id'].'
            AND ('.$this->_fieldPrefix.'cookie = '.$this->doQuote($data['cookie']).'
            OR '.$this->_fieldPrefix.'email = '.$this->doQuote($data['email']).')'
        );

        if($result > 0) {
            throw new VSException('Bạn đã gửi đánh giá trước đó', 'review_send_has_sent');
        }

        return $data;
    }

    public function getAll($filters = [])
    {
        $limit = VSSetting::s(VSRequest::vs(0) . '_admin_limit', 15);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $isSearch = false;
        $sql      = 'SELECT r.* FROM ' . $this->_tableName . ' r ';
        /**
         * Determine condition
         */
        $conditions   = [];

        /**
         * For sorting
         */
        $order = '';
        if ($isSearch === false) {
            // Default sorting
            $orderSetting = 'created_at';
            $order = 'ORDER BY r.' . $this->_fieldPrefix . $orderSetting . ' DESC';
            if (isset($filters['sort'])) {
                $filters['sort'] = VSArray::removeNull($filters['sort']);
            }

            if (!empty($filters['sort'])) {
                $order = $this->_buildSortQuery($filters['sort']);
            }
        }

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        if(!empty($conditions)) $sql .= 'WHERE ' . VSString::implode(' AND ', $conditions);
        $sql .= ' '.$order;

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);
                
        $reviews = $this->parseEntities($data);
       
        return $reviews;
    }

    public function __construct() {
        parent::__construct();

        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
