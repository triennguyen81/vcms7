<?php
/**
 * Class VSCredentialModel
 * @category Module
 * @package Credential
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Credential 1.0
 */

require_once __DIR__ . DS . 'Type' . DS . 'VSCredential' . PHP_EXT;
require_once __DIR__ . DS . 'Type' . DS . 'VSShare' . PHP_EXT;

class VSCredentialModel extends VSModelERP
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'credentials';
    protected $_primaryKey     = 'credentials_id';
    protected $_fieldPrefix    = 'credentials_';

    protected $_tableUser  = TABLE_PREFIX . 'admin';
    protected $_prefixUser = 'admin_';

    protected $_tableShare  = TABLE_PREFIX . 'credentials_shares';
    protected $_prefixShare = 'credentials_shares_';

    protected $_tableRequest      = TABLE_PREFIX . 'credential_request_shares';
    protected $_prefixRequest    = 'credential_request_shares_';

    public $modelShare = null;
    public $modelUser  = null;
    public $user       = null;

    /**
     * Check if a user can edit credential.
     * @param  VSCredentialEntity $credential
     * @return boolean
     */
    public function checkEditPermission(VSAdminEntity $user, VSCredentialEntity $credential)
    {
        // Owner of course can edit
        if ($credential->isOwner($user)) {
            return true;
        }

        // If not owner and not shared, cannot edit
        if (!$credential->isShared()) {
            return false;
        }

        return $credential->sharingMe()->canEdit();
    }

    public function getItem($credentialId = 0, $reload = false)
    {
        $credential = parent::getItem($credentialId);

        // Get owner
        $owner = $this->modelUser->getItem($credential->getOwnerId());
        $credential->setOwner($owner);
        // Load sharing me

        $this->modelShare->loadCredentialSharingMe($this->user, $credential);

        return $credential;
    }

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
     * Overwrite method of VSModelBackend::edit().
     * @param  integer $credentialId
     * @param  array   $data
     * @return VSCredentialEntity
     */
    public function edit($credentialId = 0, $data = array())
    {
        $data['password'] = $this->encodePassword($data['password']);

        $credential = parent::edit($credentialId, $data);

        return $credential;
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
        $this->_entity    = VSEntity::getInstance()->load($this);
        $this->modelShare = VSModel::load($this, 'Share');
        $this->modelUser  = VSModel::load('Admin');
        $this->user       = VSAdmin::getAuthenticated();
    }

    public function getAll($filters = array())
    {
        $sql = 'SELECT * FROM ' . $this->_tableName . ' c
            LEFT JOIN ' . $this->_tableUser . ' u
                ON u.' . $this->_prefixUser . 'id = c.' . $this->_fieldPrefix . 'owner_id
            LEFT JOIN ' . $this->_tableShare . ' cs
                ON cs.' . $this->_prefixShare . 'credential_id = c.' . $this->_primaryKey;

        $conditions    = [];
        $currentUserId = $this->_getCreatorId();
        if (!empty($filters['search'])) {
            $cleanKeyword = VSString::unicodeAlphaNumeric($filters['search']);
            $noSpace      = str_replace(' ', '', $cleanKeyword);
            if (strlen($noSpace) < 3) {
                throw new VSException(
                    'Từ khoá tìm kiếm phải có ít nhất 3 ký tự không bao gồm khoảng trắng và các ký tự đặc biệt',
                    'search_keyword_length_error'
                );
            }

            $sql .= ' LEFT JOIN '.$this->_tableRequest.' cr
                    ON cr.'.$this->_prefixRequest.'credential_id = c.'.$this->_primaryKey;

            $conditions[] = '(MATCH(c.' . $this->_fieldPrefix . 'name, c.' . $this->_fieldPrefix . 'description)
                 AGAINST(' . $this->doQuote($cleanKeyword) . ' IN NATURAL LANGUAGE MODE)
                 OR c.' . $this->_fieldPrefix . 'username LIKE ' . $this->doQuote('%' . $cleanKeyword . '%') . '
                 OR c.' . $this->_fieldPrefix . 'alternative LIKE ' . $this->doQuote('%' . $cleanKeyword . '%') . '
                 OR c.' . $this->_fieldPrefix . 'location LIKE ' . $this->doQuote('%' . $cleanKeyword . '%') . ')';
        } else {
            $conditions[] = '(c.' . $this->_fieldPrefix . 'owner_id = ' . $currentUserId . '
                OR (cs.' . $this->_prefixShare . 'object_type = ' . $this->doQuote('User') . '
                    AND cs.' . $this->_prefixShare . 'object_id = ' . $currentUserId . '))';
        }

        $limit = null;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $paging = true;

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }

        $order = ' ORDER BY c.' . $this->_fieldPrefix . 'name';
        $sql .= $order;
        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $credentials = [];
        foreach ($data as $row) {
            $credential                        = $this->parseEntity($row);
            $credentials[$credential->getId()] = $credential;

            $owner = $this->modelUser->parseEntity($row);
            $credential->setOwner($owner);

            if(!empty($row[$this->_prefixRequest.'id'])) {
                $credential->setRequested();
            }

            if (empty($row[$this->_prefixShare . 'id'])
                || $credential->getOwnerId() == $currentUserId
                || $row[$this->_prefixShare.'object_id'] != $currentUserId) {
                continue;
            }

            $share = $this->modelShare->parseEntity($row);
            $credential->setSharingMe($share);
        }

        return $credentials;
    }
}
