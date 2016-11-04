<?php
/**
 * Class VSCommentModel
 * @category Module
 * @package Comment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSCommentModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'comments';
    protected $_primaryKey     = 'comments_id';
    protected $_fieldPrefix    = 'comments_';

    public function hasComments($objectType = "", $itemId = 0) {
        if(!empty($objectType) || empty($itemId)) return false;

        $this->count($this->_fieldPrefix.'object_type');
    }

    public function getComments($objectType = "", $itemId = 0)
    {
        if (empty($objectType) || empty($itemId)) {
            return array();
        }

        $result = $this->get(array(), array(
            $this->_fieldPrefix . 'object_type' => $objectType,
            $this->_fieldPrefix . 'item_id'     => $itemId,
        ), ' ORDER BY ' . $this->_fieldPrefix . 'created_at DESC');

        $comments = array();
        $userIds  = array();
        foreach ($result as $data) {
            $item                         = $this->parseEntity($data);
            $comments[$item->getId()]     = $item;
            $this->_items[$item->getId()] = $item;
            $userIds[]                    = $item->getAuthorId();
        }

        $users = VSModel::getInstance()->load('Admin')->getAdmins($userIds);
        foreach ($comments as $item) {
            $item->setAuthor($users[$item->getAuthorId()]);
        }

        return $comments;
    }

    public function getItem($itemId = 0, $reload = false)
    {
        $item       = parent::getItem($itemId);
        $adminModel = VSModel::getInstance()->load("Admin");
        $userIds    = array($item->getAuthorId());
        $users      = $adminModel->getAdmins($userIds);
        $item->setAuthor($users[$item->getAuthorId()]);

        return $item;
    }

    /**
     * Overwrite method of parent
     * @param  array $data - Comment data
     * @return int - id of inserted comment.
     */
    public function add($data = array())
    {
        if (!isset($data[$this->_fieldPrefix . 'author_id'])) {
            $data[$this->_fieldPrefix . 'author_id'] = VSAdmin::getInstance()->getAuthenticatedAdmin()->getId();
        }

        $id = parent::add($data);
        return $id;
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
        $data  = $this->getPaging();
        $items = array();
        foreach ($data as $k => $v) {
            $item                         = $this->parseEntity($v);
            $items[$item->getId()]        = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $items;
    }
}
