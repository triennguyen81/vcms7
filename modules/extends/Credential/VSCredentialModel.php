<?php
/**
 * Class VSCredentialModel
 * @category Module
 * @package Credential
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Credential 1.0
 */

require_once __DIR__ . DS . 'Type' . DS . 'VSCredential' . PHP_EXT;

class VSCredentialModel extends VSModelERP
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'credentials';
    protected $_primaryKey     = 'credentials_id';
    protected $_fieldPrefix    = 'credentials_';

    public static function decodePassword($password = '')
    {
        if (empty($password)) {
            return $password;
        }

        $result = $password;
        for ($i = 0; $i < VSCredentialType::ENCODE_TIME; $i++) {
            $result = base64_decode($result);
        }

        return $result;
    }

    public static function encodePassword($password = '')
    {
        if (empty($password)) {
            return $password;
        }

        $result = $password;
        for ($i = 0; $i < VSCredentialType::ENCODE_TIME; $i++) {
            $result = base64_encode($result);
        }

        return $result;
    }

    /**
     * Overwrite method of VSModelBackend::add().
     * @param  array $data
     * @return integer - Id of added credential.
     */
    public function add($data = array())
    {
        // The initial owner will be the creator
        $data['creator_id'] = $data['owner_id'] = $this->_getCreatorId();
        $data['password']   = $this->encodePassword($data['password']);

        $credentialId = parent::add($data);

        return $credentialId;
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

    public function getAll($filters = array())
    {
        $sql = 'SELECT * FROM ' . $this->_tableName;

        $conditions = [];
        $conditions[] = $this->_fieldPrefix.'owner_id = '.$this->_getCreatorId();
        if (!empty($filters['search'])) {
            $cleanKeyword = VSString::unicodeAlphaNumeric($filters['search']);
            $noSpace      = str_replace(' ', '', $cleanKeyword);
            if (strlen($noSpace) < 3) {
                throw new VSException(
                    'Từ khoá tìm kiếm phải có ít nhất 3 ký tự không bao gồm khoảng trắng và các ký tự đặc biệt',
                    'search_keyword_length_error'
                );
            }

            $conditions[] = '(MATCH(' . $this->_fieldPrefix . 'name,' . $this->_fieldPrefix . 'description)
                 AGAINST(' . $this->doQuote($cleanKeyword) . ' IN NATURAL LANGUAGE MODE)
                 OR ' . $this->_fieldPrefix . 'username LIKE ' . $this->doQuote('%' . $cleanKeyword . '%') . '
                 OR ' . $this->_fieldPrefix . 'alternative LIKE ' . $this->doQuote('%' . $cleanKeyword . '%') . '
                 OR ' . $this->_fieldPrefix . 'location LIKE ' . $this->doQuote('%' . $cleanKeyword . '%');
        }

        $limit = null;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $paging = true;

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }

        $order = ' ORDER BY ' . $this->_fieldPrefix . 'name';
        $sql .= $order;
        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        return $this->parseEntities($data);
    }
}
