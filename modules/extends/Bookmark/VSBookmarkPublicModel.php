<?php
/**
 * Class VSBookmarkPublicModel
 * @category Module
 * @package Bookmark
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSBookmarkPublicModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'bookmarks';
    protected $_primaryKey = 'bookmarks_id';
    protected $_fieldPrefix = 'bookmarks_';
    protected $_user = null;

    /**
     * Get default bookmark of current logged in user.
     * @return VSBookmarkEntity
     */
    public function getDefaultOfLoggedInUser() {
        if(!$this->_user instanceof VSUserEntity) {
            throw new VSException(__METHOD__.' - Unauthorized user');
        }

        return $this->getDefaultOfUser($this->_user);
    }

    /**
     * Get default bookmark list of an user.
     * @return VSBookmarkEntity
     */
    public function getDefaultOfUser(VSUserEntity $user)
    {
        $data = $this->get([], [
            $this->_fieldPrefix . 'user_id' => $this->_user->getId(),
        ], 'ORDER BY ' . $this->_primaryKey . ' LIMIT 0,1');

        if (!empty($data)) {
            $bookmark = $this->parseEntity(VSArray::first($data));
            return $bookmark;
        }

        // Generate default bookmark list
        $lang = VSLanguagePublic::getInstance();
        $data = [
            'user_id' => $user->getId(),
            'title' => $lang->t('bookmark_default_name', 'Danh mục yêu thích'),
            'shared' => 0,
        ];

        $bookmarkId = parent::add($data);
        $bookmark = $this->getItem($bookmarkId);

        return $bookmark;
    }

    /**
     * Get bookmark of an user by id.
     * This function is same as get item but item must be belong to a specified user.
     * @param  VSUserEntity $user
     * @param  integer      $bookmarkId
     * @return VSBookmarkEntity
     */
    public function getItemByUser(VSUserEntity $user, $bookmarkId = 0)
    {
        $data = $this->first([], [
            $this->_fieldPrefix . 'user_id' => $user->getId(),
            $this->_primaryKey => $bookmarkId,
        ]);

        if (empty($data)) {
            throw new VSException(
                'Không tìm thấy Bookmark cho tài khoản <b>%s</b>',
                'bookmark_get_by_user_not_found', $user->name()
            );
        }

        return $this->parseEntity($data);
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
        $this->_user = VSModel::load('User')->getLoggedIn();
    }
}
