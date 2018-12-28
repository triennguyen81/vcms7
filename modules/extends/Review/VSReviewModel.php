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

    public function loadByObject(VSEntity $object) {
        $moduleName = VSModule::parseName($object);

        $conditionString = ' WHERE '.$this->_fieldPrefix.'object_type = '.$this->doQuote($moduleName).'
            AND '.$this->_fieldPrefix.'object_id = '.$object->getId().'
            AND '.$this->_fieldPrefix.'status = 1';

<<<<<<< HEAD
        $sumSql = 'SELECT sum('.$this->_fieldPrefix.'rate) AS sum_review, COUNT(*) as sum_total
=======
        $sumSql = 'SELECT AVG('.$this->_fieldPrefix.'rate) AS sum_review,
                COUNT(*) as sum_total
>>>>>>> cf2d337a1ca6a73a61274b4505213dded9b6ec07
            FROM '.$this->_tableName.$conditionString;
        $sumResult = VSArray::first($this->query($sumSql));
        $review = new VSReview($sumResult['sum_review'], $sumResult['sum_total']);

        if(VSSetting::s($moduleName.'_review_load_items', 0)) {
            $sql = 'SELECT * FROM '.$this->_tableName.$conditionString;
            $data = $this->query($sql);

            $reviewItems = $this->parseEntities($data);

            $review->addItems($reviewItems);
        }

        $object->setReview($review);

        return $review;
    }

    public function add($data = []) {
        $data['cookie'] = VSCookie::system();
        $data['rate'] = intval($data['rate']);
        $data['object_id'] = abs(intval($data['object_id']));

        $this->__validate($data);

        return parent::add($data);
    }

    public function __validate($data = []) {

        if(empty($data['cookie']) || empty($data['rate'])
        || empty($data['object_type']) || empty($data['object_id'])
        || $data['rate'] < 1 || $data['rate'] > 10) {
            throw new VSException('Yêu cầu của bạn không hợp lệ', 'review_send_invalid');
        }

        $result = $this->count(
            $this->_fieldPrefix.'object_type = '.$this->doQuote($data['object_type']).'
            AND '.$this->_fieldPrefix.'object_id = '.$data['object_id'].'
            AND '.$this->_fieldPrefix.'cookie = '.$this->doQuote($data['cookie'])
        );

        if($result > 0) {
            throw new VSException('Bạn đã gửi đánh giá trước đó', 'review_send_has_sent');
        }

        return true;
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
                $order = 'ORDER BY ' . $this->_buildSortQuery($filters['sort']);
            }
        }

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        if(!empty($conditions)) $sql .= 'WHERE ' . VSString::implode(' AND ', $conditions);
        $sql .= ' '.$order;

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $bookings = $this->parseEntities($data);

        return $bookings;
    }

    public function __construct() {
        parent::__construct();

        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
