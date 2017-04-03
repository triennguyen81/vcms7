<?php
/**
 * Class VSCommentForumPublicModel
 */
class VSForumCommentPublicModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'comment_topics';
    protected $_primaryKey     = 'comment_topics_id';
    protected $_fieldPrefix    = 'comment_topics_';
    private $__db;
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
    
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getCommentTopic($topicId){
        
        $sql = "SELECT * FROM " . $this->_tableName . " WHERE " . $this->_fieldPrefix."topics_id = $topicId ORDER BY " . $this->_fieldPrefix . 'created_at desc';
        $limit = VSSetting::s('forum_category_limit', 24);
        $data     = $this->getPagingByCustomSQL($sql, $limit);
        $comment = $this->parseEntities($data);
        return $comment;
    }
}
