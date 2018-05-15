<?php
/**
 * Class VSCoursePublicModel
 * @category Module
 * @package Course
 * @author (Thịnh Ngô) <thinh.nlh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCoursePublicModel extends VSModelPublic
{
    protected $_tableName   = TABLE_PREFIX . 'courses';
    protected $_primaryKey  = 'courses_id';
    protected $_fieldPrefix = 'courses_';
    protected $_useCategory = true;

    protected $_tableCategory  = TABLE_PREFIX . 'categories_objects';
    protected $_prefixCategory = 'categories_objects_';

    protected $_tableAttributeObject       = TABLE_PREFIX . 'attributes_objects';
    protected $_attributeObjectPrefix      = 'attributes_objects_';
    protected $_tableAttributeGroupObject  = TABLE_PREFIX . 'attribute_groups_objects';
    protected $_attributeGroupObjectPrefix = 'attribute_groups_objects_';

    protected $_tableCourseGoal = TABLE_PREFIX . 'course_goals';
    protected $_prefixGoal      = 'course_goals_';

    private $__virtualFilters = [];

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);

    }

    /**
     * get all courses in table
     * @param  boolean $getDisabled just get any courses with status=1 if false, otherwise get all
     * @return array array object course entity
     */

    public function getRecent($limit)
    {
        $where = [$this->_fieldPrefix . 'status' => 1, $this->_fieldPrefix . 'type' => 1];

        $data = $this->get([], $where, 'ORDER BY ' . $this->_primaryKey . ' DESC LIMIT ' . $limit);

        $courses = $this->parseEntities($data);

        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $categories          = $modelCategory->getByModule('Course');

        $modelCategoryObject->mapItems($courses, $categories);

        return $courses;
    }

    public function getAll($limit = 0, $loadCategory = false, $ignoreIds = [], $paging = false)
    {

        $elements = [
            'paging'        => $paging,
            'limit'         => $limit,
            'load_category' => $loadCategory,
            'ignore_ids'    => $ignoreIds,
            // có cùng lúc trạng thái 'Hiện' và loại 'Công khai';
            'where'         => [$this->_fieldPrefix . 'status' => 1, $this->_fieldPrefix . 'type' => 1],
        ];

        $courses = $this->getIndex($elements);

        return $courses;
    }

    public function getIndex($filters = [])
    {
        $isSearch = false;
        $sql      = 'SELECT * FROM ' . $this->_tableName .
        ' WHERE (' . $this->_fieldPrefix . 'status' . ' = 1 ' .
        ' AND ' . $this->_fieldPrefix . 'type' . ' = 1 )' .
        ' ORDER BY ' . $this->_primaryKey . ' DESC ';
        /**
         * Determine condition
         */
        $conditions = [];

        // Virtual filter
        // Custom filter

        // Get request module
        $requestModule = VSRequest::vs(0);

        if (!empty($filters['ignore_ids'])) {
            $conditions[] = 'a.' . $this->_primaryKey . ' NOT IN (' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }

        if (!empty($filters['other'])) {
            foreach ($filters['other'] as $field => $value) {
                $conditions[] = 'a.' . $this->_fieldPrefix . $field . $value;
            }
        }

        $needCategoryJoin = false;
        if (!empty($filters['category_ids'])) {
            $conditions[]     = 'co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', $filters['category_ids']) . ')';
            $needCategoryJoin = true;
        }

        /**
         * For sorting
         */
        $order = '';
        if ($isSearch === false) {
            // Default sorting
            $order = 'ORDER BY a.' . $this->_fieldPrefix . 'order DESC, a.' . $this->_fieldPrefix . 'published_at DESC';
            if (!empty($filters['sort'])) {
                $order = 'ORDER BY ' . $this->_buildSortQuery($filters['sort']);
            }
        }

        if ($needCategoryJoin) {
            $sql .= 'LEFT JOIN ' . $this->_tableCategory . ' co
                ON co.' . $this->_prefixCategory . 'object_id = a.' . $this->_primaryKey . '
                AND co.' . $this->_prefixCategory . 'object_type = ' . $this->doQuote('Article');
        }

        // Paging flag
        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        // Limited
        $limit = null;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $data     = $this->getPagingByCustomSQL($sql, $limit, $paging);
        $articles = $this->parseEntities($data);

        if (!empty($filters['load_category'])) {
            $categories = [];
            // Get categories
            $modelCategory       = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');

            if (!empty($requestModule)) {
                $categories = $modelCategory->getByModule($requestModule);
            } elseif (VSString::valid($filters['load_category'])) {
                $categories = $modelCategory->getByModule($filters['load_category']);
            }

            $modelCategoryObject->mapItems($articles, $categories);
        }

        return $articles;
    }

    public function getByCategories($ids = [], $filters = [])
    {
        if (empty($ids)) {
            throw new VSException(__METHOD__ . ' - No specified categories to get articles');
        }

        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a ' .
        'LEFT JOIN ' . $this->_tableCategory . ' co ' .
        'ON co.' . $this->_prefixCategory . 'object_id = a.' . $this->_primaryKey . ' ' .
        'AND co.' . $this->_prefixCategory . 'object_type = ' . $this->doQuote('Course') . ' ' .
        'WHERE co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', $ids) . ') ' .
        'AND ' . $this->doQuote(date('Y-m-d H:i:s')) . ' ' .
        'AND ' . $this->_fieldPrefix . 'status = 1 ' . ' ' .
        'AND ' . $this->_fieldPrefix . 'type = 1 ';

        if (!empty($filters['ignore_id'])) {
            $sql .= ' AND a.' . $this->_primaryKey . ' != ' . intval($filters['ignore_id']);
        }

        if (!empty($filters['ignore_ids']) && VSArray::valid($filters['ignore_ids'])) {
            $sql .= ' AND a.' . $this->_primaryKey . ' NOT IN (' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }

        if (!empty($filters['status'])) {
            $sql .= ' AND a.' . $this->_fieldPrefix . 'status = ' . intval($filters['status']);
        }

        $sql .= ' GROUP BY a.' . $this->_primaryKey;

        if (empty($filters['limit'])) {
            $filters['limit'] = 12;
        }

        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $data     = $this->getPagingByCustomSQL($sql, $filters['limit'], $paging);
        $articles = [];

        foreach ($data as $row) {
            $item                     = $this->parseEntity($row);
            $articles[$item->getId()] = $item;
        }

        if (isset($filters['load_category']) && !empty($articles)) {
            $modelCategory = VSModel::load('Category');
            // Identify module name
            $firstArticle = VSArray::first($articles);
            if ($this->_entity->hasField('virtual')) {
                $moduleName = $firstArticle->getVirtual();
            } else {
                $moduleName = $firstArticle->getModuleName();
            }

            // Get categories and map them
            $categories          = $modelCategory->getByModule($moduleName);
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');
            $modelCategoryObject->mapItems($articles, $categories);
        }

        return $articles;
    }

    public function virtualFilters($values = [])
    {
        // No filter if no virtual module using this module
        if (!$this->_entity->hasField('virtual')) {
            return $this;
        }

        $vValues = [];
        if (!is_array($values)) {
            $vValues[] = $values;
        } else {
            $vValues = $values;
        }

        $this->__virtualFilters = VSArray::unique(VSArray::merge($vValues, $this->__virtualFilters));

        return $this;
    }
    public function getItem($itemId = 0, $reload = false)
    {
        $item = parent::getItem($itemId, $reload);

        $Id         = $item->getID();
        $data       = $this->get([$this->_prefixGoal . 'title', $this->_prefixGoal . 'type'], [$this->_prefixGoal . 'course_id' => $Id], '', $this->_tableCourseGoal);
        $coursegoal = array();
        foreach ($data as $value) {
            $coursegoal[$value[$this->_prefixGoal . 'type']] = $value[$this->_prefixGoal . 'title'];
            $item->addGoal($coursegoal);
        }
        $adminModel = VSModel::load('Admin');
        $adminId    = $item->getTeacherId();
        $teachers   = $adminModel->getItem($adminId);
        $item->addTeacher($teachers);
        return $item;
    }
}
