<?php
/**
 * Class VSTagPublicModel
 * @category Module
 * @package Tag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS GroupGroup
 * @version 1.0
 */
class VSTagPublicModel extends VSTag
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'tags';
    protected $_primaryKey     = 'tags_id';
    protected $_fieldPrefix    = 'tags_';

    protected $_tableObject = TABLE_PREFIX.'tags_objects';
    protected $_prefixObject = 'tags_objects_';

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

    public function getForSitemap()
    {
        $moduleName = VSString::removeLast(VSString::removeFirst(VSRequest::vs(2)));
        if(empty($moduleName)) return [];

        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_primaryKey.' IN(
                SELECT '.$this->_prefixObject.'tags_id FROM '.$this->_tableObject.'
                WHERE '.$this->_prefixObject.'object_type = '.$this->doQuote($moduleName).'
            )';

        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * Get tags with filters.
     * @param  array  $filters
     * @return array - List of VSTagEntity
     */
    public function getAll($filters = array())
    {
        $sql = 'SELECT * FROM ' . $this->_tableName;

        // Assign sort
        $sort = array();
        if (!empty($filters['sort'])) {
            $sort = $filters['sort'];
            unset($filters['sort']);
        }

        $limit = VSSetting::s('tag_public_default_limit', 20);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
            unset($filters['limit']);
        }

        // Ordering
        if (empty($sort)) {
            $sql .= ' ORDER BY ' . $this->_fieldPrefix . 'name';
        } else {
            $sql .= ' ORDER BY ' . $this->__buildSortQuery($sort);
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, true);
        $tags = $this->parseEntities($data);

        return $tags;
    }

    /**
     * Check if slug is existed.
     * @param  string  $slug     - Slug to check. Slug must be unique.
     * @param  integer $ignoreId - Id to ignore checking. Usually used for edit item.
     * @return boolean
     */
    private function __isSlugExisted($slug = '')
    {
        if (empty($slug)) {
            return false;
        }

        $result = $this->count(
            $this->_fieldPrefix . 'slug=' . $this->doQuote($slug) .
            (empty($ignoreId) ? '' : ' AND ' . $this->_primaryKey . '=' . intval($ignoreId))
        );

        if ($result > 0) {
            return true;
        }

        return false;
    }

    public function getBySlug($slug = '')
    {
        if (isset($this->_items[$slug])) {
            return $this->_items[$slug];
        }

        if (!$this->__isSlugExisted($slug)) {
            throw new VSException(
                'Không tồn tại nội dung cho tag: %s',
                'tag_slug_not_exist', str_replace('-', ' ', $slug)
            );
        }

        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'slug' => $slug,
        ));

        $item = $this->parseEntity(current($data));

        $this->_items[$slug] = $item;

        return $item;
    }

    public function getContents($moduleName = '', $slug = '', $filters = [])
    {
        $tag = $this->getBySlug($slug);

        $modelObject   = VSModel::load($moduleName);
        $tblName    = $modelObject->getTableName();
        $primaryKey = $modelObject->getPrimaryKey();
        $fieldPrefix = $modelObject->getFieldPrefix();

        $sortBy = $modelObject->hasField('published_at')?'published_at':'created_at';
        $sql = 'SELECT c.* FROM ' . $this->_tableObject . ' tobj
            RIGHT JOIN ' . $tblName . ' c ON c.' . $primaryKey . ' = tobj.' . $this->_prefixObject . 'item_id
            WHERE c.'.$fieldPrefix.'status = 1 AND tobj.' . $this->_prefixObject . 'tags_id = ' . $tag->getId() . '
            AND tobj.' . $this->_prefixObject . 'object_type = ' . $this->doQuote($moduleName) .' ORDER BY '.$fieldPrefix. $sortBy.' DESC';

        if(empty($filters['limit'])) $pageSize = VSSetting::s('tag_public_default_limit', 12);
        else $pageSize = $filters['limit'];

        $data     = $this->getPagingByCustomSQL($sql, $pageSize, true);
        $contents = $modelObject->parseEntities($data);

        return $contents;
    }
}
