<?php
/**
 * Class VSCredentialShareModel
 * @category Module
 * @package Credential
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Credential 1.0
 */

class VSCredentialShareModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'credentials_shares';
    protected $_primaryKey     = 'credentials_shares_id';
    protected $_fieldPrefix    = 'credentials_shares_';

    protected $_tableUser  = TABLE_PREFIX . 'admin';
    protected $_prefixUser = 'admin_';

    /**
     * Retrieve list of users that has edit permission of a credential.
     * @param  VSCredentialEntity $credential
     * @return array
     */
    public function filterUsersHasEditPermissionOfCredential(VSCredentialEntity $credential)
    {
        $sql = 'SELECT u.* FROM ' . $this->_tableName . ' cs
            LEFT JOIN ' . $this->_tableUser . ' u
                ON (u.' . $this->_prefixUser . 'id = cs.' . $this->_fieldPrefix . 'object_id
                AND cs.' . $this->_fieldPrefix . 'object_type = ' . $this->doQuote('User') . ')
            WHERE cs.' . $this->_fieldPrefix . 'permission = ' . VSCredentialShareType::EDIT . '
                AND cs.' . $this->_fieldPrefix . 'credential_id = ' . $credential->getId();
        $data = $this->query($sql);

        $users     = [];
        $modelUser = VSModel::load('Admin');
        foreach ($data as $row) {
            $user                  = $modelUser->parseEntity($row);
            $users[$user->getId()] = $user;
        }

        // Make sure owner is in sharer as well
        $users[$credential->owner()->getId()] = $credential->owner();

        return $users;
    }

    /**
     * Load sharing privilege of user for specified credential.
     * @param  VSAdminEntity      $user
     * @param  VSCredentialEntity $credential
     * @return VSCredentialShareEntity - The sharing privilege entity.
     */
    public function loadPrevilege(VSAdminEntity $user, VSCredentialEntity $credential)
    {
        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'credential_id = ' . $credential->getId() . '
            AND ' . $this->_fieldPrefix . 'object_type = ' . $this->doQuote('User') . '
            AND ' . $this->_fieldPrefix . 'object_id = ' . $user->getId();
        $data = $this->query($sql);

        if (empty($data)) {
            return;
        }

        $share = $this->parseEntity(VSArray::first($data));
        $credential->setSharingMe($share);

        return $share;
    }

    /**
     * Add a user previllege to credential.
     * @param  VSCredentialEntity $credential
     * @param  VSAdminEntity      $user
     */
    public function addUserToCredential(VSCredentialEntity $credential, VSAdminEntity $user, $permission = VSCredentialShareType::VIEW)
    {
        $dataShare = array(
            'credential_id' => $credential->getId(),
            'object_type'   => 'User',
            'object_id'     => $user->getId(),
            'permission'    => $permission,
        );

        return parent::add($dataShare);
    }

    public function addUsersToCredential(VSCredentialEntity $credential, $data = [])
    {
        if (empty($data)) {
            throw new VSException(__METHOD__ . ' - Data is empty to share');
        }

        foreach ($data['user_id'] as $key => $userId) {
            if (empty($userId)) {
                continue;
            }

            $permission = $data['permission'][$key];
            if (empty($permission)) {
                continue;
            }

            $dataShare = array(
                'credential_id' => $credential->getId(),
                'object_type'   => 'User',
                'object_id'     => $userId,
                'permission'    => $permission,
            );
            
            parent::add($dataShare);
        }
    }

    /**
     * Get list of users by a credential.
     * @param  VSCredentialEntity $credential
     * @return array
     */
    public function getUsersByCredential(VSCredentialEntity $credential)
    {
        $sql = 'SELECT * FROM ' . $this->_tableName . ' cs
            LEFT JOIN ' . $this->_tableUser . ' u
                ON u.' . $this->_prefixUser . 'id = cs.' . $this->_fieldPrefix . 'object_id
            WHERE cs.' . $this->_fieldPrefix . 'credential_id = ' . $credential->getId() . '
            AND cs.' . $this->_fieldPrefix . 'object_type = ' . $this->doQuote('User') . '
            ORDER BY u.' . $this->_prefixUser . 'first_name, u.' . $this->_prefixUser . 'last_name';
        $data = $this->query($sql);

        if (empty($data)) {
            return [];
        }

        $modelUser = VSModel::load('Admin');
        $shares    = [];
        foreach ($data as $row) {
            $share = $this->parseEntity($row);
            $user  = $modelUser->parseEntity($row);
            $share->setUser($user);

            $shares[$share->getId()] = $share;
        }

        return $shares;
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

    public function getAll()
    {
        //  $elements = [];
        //  $where    = [$this->_fieldPrefix . '' => ];
        //  if ($active) {
        //      $where = array_merge($where, [$this->_fieldPrefix . 'status' => 1]);
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
        //
        //  $data     = $this->getPagingData($elements);
        //  $items = [];
        //  foreach ($data as $k => $v) {
        //      $item                     = clone $this->_entity->init($v);
        //      $items[$item->getId()] = $item;
        //  }
        //
        //  $this->_items = array_merge($items, $this->_items);
        //
        //  return $items;
    }
}
