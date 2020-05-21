<?php
/**
 * Class VSBookmarkItemPublicModel
 * @category Module
 * @package Bookmark
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSBookmarkItemPublicModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'bookmark_items';
    protected $_primaryKey = 'bookmark_items_id';
    protected $_fieldPrefix = 'bookmark_items_';
    protected $_user = null;

    /**
     * Check if bookmark item belong to specified user.
     *
     * @param VSUserEntity $user
     * @param VSBookmarkItemEntity $bookmarkItem
     * @return boolean
     */
    public function isOwner($user, $bookmarkItem) {
        $modelBookmark = VSModel::load('Bookmark');
        $bookmark = $modelBookmark->getItem($bookmarkItem->getBookmarkId());
        
        return $bookmark->getUserId() == $user->getId();
    }

    /**
     * Remove a bookmark item.
     * This function overwrite parent to check if item is belong to current logged in user.
     *
     * @param integer $bookmarkItemId
     * @return VSBookmarkItemEntity - Deleted bookmark item.
     */
    public function remove($bookmarkItemId = 0) {
        $item = $this->getItem($bookmarkItemId);

        if(!$this->isOwner($this->_user, $item)) {
            throw new VSException(
                'Bạn đang xóa đối tượng bookmark không thuộc sở hữu của mình',
                'bookmark_item_delete_not_owned'
            );
        }
        
        return parent::remove($bookmarkItemId);
    }

    public function getObjectIdsByUser(VSUserEntity $user, $object = null)
    {
        $moduleName = VSModule::parseName($object);

        $favorTable = TABLE_PREFIX . 'bookmarks';
        $favorPrefix = 'bookmarks_';
        $sql = 'SELECT DISTINCT(fi.' . $this->_fieldPrefix . 'object_id) AS object_id,fi.' . $this->_primaryKey . ' AS id FROM ' . $this->_tableName . ' fi ' .
        'RIGHT JOIN ' . $favorTable . ' f ON f.' . $favorPrefix . 'id=fi.' . $this->_fieldPrefix . 'bookmark_id ' .
        'WHERE f.' . $favorPrefix . 'user_id=' . $user->getId();

        if (!empty($moduleName)) {
            $sql .= ' AND ' . $this->_fieldPrefix . 'object_type=' . $this->doQuote($moduleName);
        }

        $data = $this->query($sql);
        if (empty($data)) {
            return [];
        }

        $objectIds = [];
        foreach ($data as $row) {
            $objectIds[$row['object_id']] = $row['id'];
        }

        return $objectIds;
    }

    public function countByUser(VSUserEntity $user) {
        return $this->count($this->_fieldPrefix.'user_id = '.$user->getId());
    }

    /**
     * Get list of bookmark items by specified user.
     * If there is no filters specified. Default sorting are created time.
     * Default limit is 9.
     * Default paging is FALSE.
     *
     * @param VSUserEntity $user - Specified user to retrieve bookmark items.
     * @param array $filters - List of filters like limit, paging, order.
     * @return array - List of bookmark items.
     */
    public function getByUser(VSUserEntity $user, $filters = [])
    {
        $tableBookmark = TABLE_PREFIX . 'bookmarks';
        $prefixBookmark = 'bookmarks_';

        $sql = 'SELECT fi.* FROM ' . $this->_tableName . ' fi
                RIGHT JOIN ' . $tableBookmark . ' f ON f.' . $prefixBookmark . 'id = fi.' . $this->_fieldPrefix . 'bookmark_id
                WHERE f.' . $prefixBookmark . 'user_id = ' . $user->getId();

        /**
         * For sorting
         */
        $order = '';
        // Default sorting by creating time
        $orderSetting = 'created_at';
        $order = 'ORDER BY fi.' . $this->_fieldPrefix . $orderSetting . ' DESC';
        if (isset($filters['sort'])) {
            $filters['sort'] = VSArray::removeNull($filters['sort']);
        }

        if (!empty($filters['sort'])) {
            $order = $this->_buildSortQuery($filters['sort']);
        }

        $sql .= ' ' . $order;

        $limit = VSSetting::s('bookmark_index_pagesize', 9);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        if (empty($data)) {
            return [];
        }

        // Parse bookmark items from retrieved data
        $objectIds = [];
        $bookmarkItems = [];
        foreach ($data as $row) {
            $bookmarkItem = $this->parseEntity($row);
            $bookmarkItems[$bookmarkItem->getId()] = $bookmarkItem;
            $objectIds[$bookmarkItem->getObjectType()][] = $bookmarkItem->getObjectId();
        }

        // Map object to bookmark items
        // First get list of items
        $objects = [];
        foreach ($objectIds as $moduleName => $ids) {
            if (empty($moduleName)) {
                continue;
            }

            $model = VSModel::load($moduleName);
            $objects[$moduleName] = $model->getByIds($ids);
        }
        
        // Map them
        foreach ($bookmarkItems as $key => $bookmarkItem) {
            if (!isset($objects[$bookmarkItem->getObjectType()][$bookmarkItem->getObjectId()])) {
                unset($bookmarkItems[$key]);
                continue;
            }

            $bookmarkItem->addObject($objects[$bookmarkItem->getObjectType()][$bookmarkItem->getObjectId()]);
        }
        return $bookmarkItems;
    }

    public function addToBookmark(VSBookmarkEntity $bookmark, $data = [])
    {
        if (empty($data['object_type']) || empty($data['object_id'])) {
            throw new VSException(__METHOD__ . ' - Object type and object id is empty');
        }

        if (!$this->_user instanceof VSUserEntity) {
            throw new VSException(__METHOD__ . ' - Unauthorized user');
        }

        $data['bookmark_id'] = $bookmark->getId();
        if (empty($data['bookmark_id'])) {
            throw new VSException(__METHOD__ . ' - Bookmark id is empty');
        }

        $data['user_id'] = $bookmark->getUserId();
        $itemId = parent::add($data);

        return $itemId;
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
        
        $this->_entity = VSEntity::load($this);
        $this->_user = VSUserLoginHandler::getUser();
    }
}
