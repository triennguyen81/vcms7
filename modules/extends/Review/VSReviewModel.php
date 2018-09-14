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

        $avgSql = 'SELECT AVG('.$this->_fieldPrefix.'rate) AS avg_review FROM '.$this->_tableName.$conditionString;
        $avgResult = VSArray::first($this->query($avgSql));
        $review = new VSReview($avgResult['avg_review']);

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

        if(empty($data['email']) || empty($data['cookie']) || empty($data['rate'])
        || empty($data['object_type']) || empty($data['object_id'])
        || $data['rate'] < 1 || $data['rate'] > 10) {
            throw new VSException('Yêu cầu của bạn không hợp lệ', 'reviews_send_invalid');
        }

        $result = $this->count(
            $this->_fieldPrefix.'object_type = '.$this->doQuote($data['object_type']).'
            AND '.$this->_fieldPrefix.'object_id = '.$data['object_id'].'
            AND ('.$this->_fieldPrefix.'email = '.$this->doQuote($data['email']).'
                OR '.$this->_fieldPrefix.'cookie = '.$this->doQuote($data['cookie']).')'
        );

        if($result > 0) {
            throw new VSException('Bạn đã gửi đánh giá trước đó', 'reviews_send_has_sent');
        }

        return true;
    }

    public function __construct() {
        parent::__construct();

        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
