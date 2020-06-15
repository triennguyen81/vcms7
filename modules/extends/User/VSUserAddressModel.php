<?php
/**
 * Class VSUserModel
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Binh Dang Quang
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSUserAddressModel extends VSModelBackend
{
    private $__instance = null;
    protected $_tableName   = TABLE_PREFIX . 'user_address';
    protected $_primaryKey  = 'user_address_id';
    protected $_fieldPrefix = 'user_address_';

    public function setDefaultField(VSUserEntity $user, $field = '', $addressId = 0) {
        if(empty($addressId) || empty($field)) {
            throw new VSException(__METHOD__.' - Field or Address id is empty');
        }

        if(!in_array($field,['default','default_billing','default_shipping'])) {
            throw new VSException(__METHOD__.' - The updating field does not existed');
        }

        $this->checkOwner($user->getId(), $addressId);

        // First update all other address to not default
        $sqlUpdate = 'UPDATE '.$this->_tableName.' SET '.$this->_fieldPrefix.$field.' = ?
            WHERE '.$this->_fieldPrefix.'user_id = ?';

        $result = $this->query($sqlUpdate, [0, $user->getId()]);
        if(false === $result) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình thiết lập mặc định',
                'user_set_default_address_error'
            );
        }
        // Set specified address to default
        $this->updateField($addressId, $field, 1);

        return $this->getItem($addressId);
    }

    public function checkOwner($userId = 0, $addressId = 0) {
        if(!$this->isBelongTo($userId, $addressId)) {
            throw new VSException(
                'Bạn đang sửa địa chỉ không thuộc quyền sở hữu của bạn',
                'user_edit_address_not_owned'
            );
        }
    }

    /**
     * Check if an address is belong to a user with specified address id.
     *
     * @param integer $userId
     * @param integer $addressId
     * @return boolean
     */
    public function isBelongTo($userId = 0, $addressId = 0):bool {
        return $this->count(
            $this->_primaryKey.' = '.intval($addressId).' AND '.
            $this->_fieldPrefix.'user_id = '.intval($userId)
        ) > 0;
    }

    public function edit($addressId = 0, $data = [], $options = []) {
        if(empty($data['user_id']) || empty($addressId)) {
            throw new VSException(__METHOD__.' - Address id or user id is empty');
        }

        $this->checkOwner($data['user_id'], $addressId);

        return parent::edit($addressId, $data, $options);
    }

    /**
     * Check if a user has any address yet.
     *
     * @param integer $userId
     * @return boolean
     */
    public function hasAny($userId = 0):bool  {
        return $this->count($this->_fieldPrefix.'user_id = '.intval($userId)) > 0;
    }

    public function add($data = [], $options = []) {
        // There must be user id to add address
        if(empty($data['user_id'])) {
            throw new VSException(__METHOD__.' - User id is empty');
        }

        // If user don't have any address yet. Set first one as default
        if(!$this->hasAny($data['user_id'])) {
            $data['default'] = 1;
        }

        return parent::add($data);
    }

    public function getByUser(VSUserEntity $user, $filters = []) {
        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'user_id = '.$user->getId();
        
        $limit = !empty($filters['limit'])?intval($filters['limit']):intval(VSSetting::s('user_public_address_pagesize', 20));
        $paging = !empty($filters['paging'])?boolval($filters['paging']):true;

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        return $this->parseEntities($data);
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
    }
}
