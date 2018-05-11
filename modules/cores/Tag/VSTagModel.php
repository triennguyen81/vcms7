<?php
/**
 * Class VSTagModel
 * @category Module
 * @package Tag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS GroupGroup
 * @version 1.0
 */
class VSTagModel extends VSTag
{
    private static $__instance = null;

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

    /**
     * Get suggest tags.
     * @param  string $keyword
     * @return array - List of VSTagEntity
     */
    public function suggest($keyword = '')
    {
        $tags = $this->search($keyword, array(), array('pagesize' => VSSetting::s('tag_suggest_pagesize', 30)));

        return $tags;
    }

    private function __has($name = '')
    {
        if (empty($name)) {
            return null;
        }

        $result = $this->count(
            $this->_fieldPrefix . 'name=' . $this->doQuote($name)
        );
        if ($result > 0) {
            return true;
        }

        return false;
    }

    /**
     * Get keyword entity from database by keyword.
     * @param strin $name keyword to get keyword entity.
     * @return object instance of VSEntity.
     */
    public function getByName($name = '')
    {
        if (empty($name)) {
            return false;
        }

        $data = $this->get(array(), array($this->_fieldPrefix . 'name' => $name));
        if (empty($data)) {
            return false;
        }

        $item = clone $this->_entity->init(current($data));

        $this->_items[$item->getId()] = $item;

        return $item;
    }

    /**
     * Adding tags to an object.
     * @param mixed $object object or string of class object
     * @param integer $itemId id of object item
     * @param string $tagsString - Tag list separated by comma.
     * @return boolean return true if add tags success, throw 1 object VSException if failed
     */
    public function save($object, $itemId = 0, $tags = array())
    {
        if (empty($itemId)) {
            throw new VSException(__METHOD__ . ' - Item id cannot be empty to add categories');
        }

        $moduleName = VSModule::parseName($object);
        $itemId     = intval($itemId);

        // First deleting current relationship
        $deleteString = 'DELETE FROM ' . $this->_tableObject . ' WHERE ' .
        '`' . $this->_prefixObject . 'object_type`= ? AND `' . $this->_prefixObject . 'item_id`= ?';

        $result = $this->query($deleteString, array($moduleName, $itemId));

        if ($result === false) {
            throw new VSException('Có lỗi xảy ra trong quá trình xóa tag cũ', 'tag_add_object_error_delete_current_relationship');
        }

        if (!empty($tags)) {
            // Make array of tags unique
            $tags = array_unique($tags);

            $path = VSPath::getInstance();

            $data = array(
                $this->_prefixObject . 'object_type' => $moduleName,
                $this->_prefixObject . 'item_id'     => $itemId,
            );

            $vlString = array();
            $values   = array();
            foreach ($tags as $tag) {
                // Ignore tag process if it is empty
                if (empty($tag)) {
                    continue;
                }

                $tag = trim($tag);
                // Get tag id, first check if tag existed
                if ($this->__has($tag)) {
                    // Just getting entity and return id
                    $tagId = $this->getByName($tag)->getId();
                } else {
                    // Insert new tag
                    $tagData = array(
                        'name' => $tag,
                        'slug' => $path->doSlug($tag),
                    );

                    $tagId = $this->add($tagData);
                }

                $data[$this->_prefixObject . $this->_primaryKey] = $tagId;
                $values                                          = array_merge(array_values($data), $values);
                $vlString[]                                      = '(?,?,?)';
            }

            $sqlString = 'INSERT INTO ' . $this->_tableObject . ' (' . VSDatabase::getColumnString('', array_keys($data)) . ')';
            $sqlString .= ' VALUES ' . implode(',', $vlString);

            $result = $this->query($sqlString, $values);
        }

        return true;
    }

    /**
     * Overwrite edit method of parent.
     * @param  integer $tagId - Tag id to edit.
     * @param  array   $data  - Tag data to edit.
     * @return boolean         - True if success.
     * @author BabyWolf (Tony Nguyen)
     */
    public function edit($tagId = 0, $data = array())
    {
        $tagId = intval($tagId);
        if (empty($tagId) || empty($data)) {
            throw new VSException(
                'Không thể xác định đường dẫn hoặc dữ liệu cần update rỗng',
                'tag_update_null'
            );
        }

        // First checking if tag is duplicated
        if ($this->__isExisted($data[$this->_fieldPrefix . 'name'], $tagId)) {
            throw new VSException('Tag này đã tồn tại', 'tag_add_existed');
        }

        // Parsing slug in case user input slug directly
        $data[$this->_fieldPrefix . 'slug'] = VSString::slugify($data[$this->_fieldPrefix . 'slug']);
        if ($this->__isSlugExisted($data[$this->_fieldPrefix . 'slug'], $tagId)) {
            $tag = $this->getBySlug($data['slug']);

            VSAlert::setInfo(VSString::format(
                $this->lang->t('tag_slug_duplicate_hint', 'Vui lòng nhập hoặc chọn tag <b>%s</b> thay cho tag bạn đã nhập <b>%s</b>'),
                $tag->getName(), $data['name']
            ));

            throw new VSException(
                'Slug bị trùng lặp với tag <b>%s</b>',
                'tag_slug_duplicated', $tag->getName()
            );
        }

        parent::edit($tagId, $data);
    }

    /**
     * Check if tag is existed.
     * @param  string  $name     - Name to check. Tag name must be unique.
     * @param  integer $ignoreId - Id to ignore checking. Usually used for edit item.
     * @return boolean
     */
    private function __isExisted($name = '', $ignoreId = 0)
    {
        if (empty($name)) {
            return false;
        }

        $result = $this->count(
            $this->_fieldPrefix . 'name=' . $this->doQuote($name) .
            (empty($ignoreId) ? '' : ' AND ' . $this->_primaryKey . '=' . intval($ignoreId))
        );

        if ($result > 0) {
            return true;
        }

        return false;
    }

    /**
     * Check if slug is existed.
     * @param  string  $slug     - Slug to check. Slug must be unique.
     * @param  integer $ignoreId - Id to ignore checking. Usually used for edit item.
     * @return boolean
     */
    private function __isSlugExisted($slug = '', $ignoreId = 0)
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
    /**
     * Overwrite method of parent.
     * @param  array $data [description]
     * @author BabyWolf (Tony Nguyen)
     */
    public function add($data = array())
    {
        // First checking if tag is duplicated
        if ($this->__isExisted($data['name'])) {
            throw new VSException('Tag này đã tồn tại', 'tag_add_existed');
        }

        // Parsing slug in case user input slug directly
        $data['slug'] = VSString::slugify($data['slug']);
        if ($this->__isSlugExisted($data['slug'])) {
            $tag = $this->getBySlug($data['slug']);

            VSAlert::setInfo(VSString::format(
                $this->lang->t('tag_slug_duplicate_hint', 'Vui lòng nhập hoặc chọn tag <b>%s</b> thay cho tag bạn đã nhập <b>%s</b>'),
                $tag->getName(), $data['name']
            ));

            throw new VSException(
                'Slug bị trùng lặp với tag <b>%s</b>',
                'tag_slug_duplicated', $tag->getName()
            );
        }

        return parent::add($data);
    }

    /**
     * This function for quick update slug in the list.
     * @param  integer $itemId - Item id to edit.
     * @param  string  $value  - new slug to edit.
     * @return string          - New slug after edit.
     * @author BabyWolf (Tony Nguyen)
     */
    public function editSlug($itemId = 0, $value = '')
    {
        $data = array($this->_fieldPrefix . 'slug' => $value);
        $this->edit($itemId, $data);

        return $value;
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

    /**
     * Get all tags
     * @param  boolean $hasPaging get list tags with paging or not
     * @return array return list tags
     */
    public function getAll($filters = array())
    {
        $sql = 'SELECT * FROM '.$this->_tableName;

        $conditions = [];
        if(!empty($filters['search'])) {
            $cleanKeyword = VSString::unicodeAlphaNumeric($filters['search']);
            $noSpace      = str_replace(' ', '', $cleanKeyword);
            if (strlen($noSpace) < 3) {
                throw new VSException(
                    'Từ khoá tìm kiếm phải có ít nhất 3 ký tự không bao gồm khoảng trắng và các ký tự đặc biệt',
                    'search_keyword_length_error'
                );
            }

            $conditions[] = 'MATCH('.$this->_fieldPrefix.'name,'.$this->_fieldPrefix.'description,'.$this->_fieldPrefix.'title_tag,'.$this->_fieldPrefix.'meta_description)
                AGAINST('.$this->doQuote($cleanKeyword).' IN NATURAL LANGUAGE MODE)';
        }

        $paging = false;
        if(!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        // Default order
        $order = $this->_fieldPrefix.'name';
        if(!empty($filters['sort'])) {
            $order = $this->_buildSortQuery($filters['sort']);
        }

        $limit = null;
        if(!empty($filters['limit'])) {
            $limit = intval($filters['limit']);
        }

        if(!empty($conditions)) $sql .= ' WHERE '.VSString::implode(' AND ', $conditions);
        // Currently no condition yet
        $sql .= ' ORDER BY '.$order;
        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $tags = [];
        $tagIds = [];
        foreach ($data as $row) {
            $tag = $this->parseEntity($row);
            $tags[$tag->getId()] = $tag;
            $tagIds[] = $tag->getId();
        }

        if(!empty($filters['count']) && true === $filters['count'] && !empty($tagIds)) {
            $sqlCount = 'SELECT '.$this->_prefixObject.'tags_id AS tag_id,
                COUNT('.$this->_prefixObject.'tags_id) AS quantity
                FROM '.$this->_tableObject.'
                WHERE '.$this->_prefixObject.'tags_id IN ('.VSString::implode(',', $tagIds).')
                GROUP BY '.$this->_prefixObject.'tags_id';
            $data = $this->query($sqlCount);

            foreach($data as $row) {
                $tags[$row['tag_id']]->setQuantity($row['quantity']);
            }
        }

        return $tags;
    }
}
