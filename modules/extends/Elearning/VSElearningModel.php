<?php
/**
 * Class VSElearningModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSElearningModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'lessons';
    protected $_primaryKey     = 'lessons_id';
    protected $_fieldPrefix    = 'lessons_';
    protected $_useCategory    = true;

    protected $_tableCategoryObject  = TABLE_PREFIX . 'categories_objects';
    protected $_prefixCategoryObject = 'categories_objects_';

    protected $_tableClassLesson  = TABLE_PREFIX . 'classes_lessons';
    protected $_prefixClassLesson = 'classes_lessons_';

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

    public function edit($lessonId = 0, $data = [], $options = [])
    {
        $lesson = parent::edit($lessonId, $data, $options);

        $modelExercise = VSModel::load($this, 'Exercise');
        $modelExercise->addToObject($lesson, $data['exercises']);

        return $lesson;
    }

    public function add($data = [], $options = [])
    {
        $lessonId = parent::add($data, $options);
        $lesson   = parent::getItem($lessonId);

        // Add exercise to lessons
        $modelExercise = VSModel::load($this, 'Exercise');
        $modelExercise->addToObject($lesson, $data['exercises']);

        return $lessonId;
    }

    public function search($title = '', $columns = [], $extra = [])
    {
        $result = [];
        // Adding language filter to extra conditions
        // $languageCode = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        // Converting datetime input value
        if (isset($extra['from'])) {
            $from = VSDateTime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $extra['from'] . ' 00:00:00');
        }

        if (isset($extra['to'])) {
            $to = VSDateTime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $extra['to'] . ' 24:00:00');
        }

        // If title is not empty, using fulltext search for title
        if (!empty($title)) {
            // $conditions['lang'] = $languageCode;

            // if (isset($extra['author'])) {
            //     $conditions['author_id'] = $extra['author'];
            // }

            if (isset($extra['from'])) {
                $conditions['created_at >='] = $from;
            }

            if (isset($extra['to'])) {
                $conditions['created_at <='] = $to;
            }

            // Just for expanding search and ignore virtual module filter
            // if (isset($extra['virtual'])) {
            //     $conditions['virtual'] = $extra['virtual'];
            // }

            $result = parent::search($title, $columns, $conditions);
        } else {
            if (empty($extra['author']) && empty($extra['from']) && empty($extra['to'])) {
                throw new VSException(
                    'Bạn không có lựa chọn nào, hệ thống hiển thị tất cả bài viết',
                    'article_filter_empty'
                );
            }

            $sql = 'SELECT * FROM ' . $this->_tableName . ' WHERE 1=1 ';
            // $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) . ' ';

            // if ($this->_entity->hasField('virtual')) {
            //     $sql .= 'AND ' . $this->_fieldPrefix . 'virtual=' . $this->doQuote(VSRequest::vs(0)) . ' ';
            // }

            if (!empty($extra['from'])) {
                $sql .= 'AND ' . $this->_fieldPrefix . 'created_at>=' . $this->doQuote($from) . ' ';
            }

            if (!empty($extra['to'])) {
                $sql .= 'AND ' . $this->_fieldPrefix . 'created_at<=' . $this->doQuote($to) . ' ';
            }

            $result = $this->getPagingByCustomSQL($sql);
        }

        $items = [];
        if (!empty($result)) {
            if (empty($title)) {
                foreach ($result as $data) {
                    $item                         = clone $this->_entity->init($data);
                    $this->_items[$item->getId()] = $items[$item->getId()] = $item;
                }
            } else {
                $items = $result;
            }

            // Get categories
            $categoryModel       = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($categoryModel, 'Object');
            $requestModule       = VSRequest::vs(0);
            $categories          = [];
            if (!empty($requestModule)) {
                $categories = $categoryModel->getByModule($requestModule);
            }
            $modelCategoryObject->mapItems($items, $categories);
        }
        return $items;
    }

    public function getByCategory($id = 0)
    {
        $categoryModel       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($categoryModel, 'Object');

        $categories = $categoryModel->getByModule('Elearning');
        if (empty($categories)) {
            return [];
        }

        $sql = 'SELECT l.* FROM ' . $this->_tableName . ' l ' .
        'LEFT JOIN ' . $this->_categoryObjectTable . ' co ' .
        'ON co.' . $this->_prefixCategoryObject . 'object_id = l.' . $this->_primaryKey .
        ' AND co.' . $this->_prefixCategoryObject . 'object_type = ' . $this->doQuote('Elearning') .
        ' WHERE co.' . $this->_prefixCategoryObject . 'category_id = ' . intval($id) .
        ' ORDER BY l.' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';

        $data    = $this->getPagingByCustomSQL($sql);
        $lessons = $this->parseEntities($data);

        $modelCategoryObject->mapItems($lessons, $categories);

        return $lessons;
    }

    public function getAll($filters = [])
    {
        if (isset($filters['category'])) {
            if (is_numeric($filters['category'])) {
                return $this->getByCategory($filters['category']);
            }
        }

        $sql = 'SELECT l.* FROM ' . $this->_tableName . ' l ';

        /**
         * Determine condition
         */
        $conditions = [];

        $isSearch = false;
        if (!empty($filters['search'])) {
            $conditions[] = $this->buildSearchString(['title'], $filters['search']);
            $isSearch = true;
        }

        // Category filter
        $joinSql = '';
        if (!empty($filters['categories'])) {
            $categoryIds = VSArray::parseInt($filters['categories']);
            if (!empty($categoryIds)) {
                $joinSql .= 'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
                'ON co.' . $this->_prefixCategoryObject . 'object_id = l.' . $this->_primaryKey;
                $conditions[] = 'co.' . $this->_prefixCategoryObject . 'category_id IN (' . VSString::implode(',', $categoryIds) . ')';
            }
        }

        if(!empty($filters['teacher_id'])) {
            $conditions[] = 'l.'.$this->_fieldPrefix.'teacher_id = '.intval($filters['teacher_id']);
        }

        if (!empty($filters['ignore_ids'])) {
            $conditions[] = 'l.' . $this->_primaryKey . ' NOT IN (' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }

        if(isset($filters['status'])) {
            $conditions[] = 'l.'.$this->_fieldPrefix.'status = '.intval($filters['status']);
        }

        $order = '';
        if(false === $isSearch) {
            // Default sorting
            $order = 'ORDER BY l.' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
            if (VSRequest::get('sort')) {
                $order = 'ORDER BY l.' . $this->_fieldPrefix . VSRequest::get('sort') . ' ' . VSRequest::get('order');
            }
        }


        $limit = VSSetting::s('elearning_lession_admin_limit', 15);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $sql .= $joinSql;

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }

        $sql .= ' ' . $order;

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $lessons    = [];
        $teacherIds = [];
        foreach ($data as $row) {
            $lesson                    = $this->parseEntity($row);
            $teacherIds[]              = $lesson->getTeacherId();
            $lessons[$lesson->getId()] = $lesson;
        }

        if (!empty($filters['load_subjects'])) {
            $modelSubject = VSModel::load($this, 'Subject');
            $modelSubject->loadByLessons($lessons);
        }

        if (!empty($filters['load_teachers'])) {
            $modelTeacher = VSModel::load('User');
            $teachers     = $modelTeacher->getByIds($teacherIds);
            foreach ($lessons as $lesson) {
                if(!isset($teachers[$lesson->getTeacherId()])) continue;

                $lesson->addTeacher($teachers[$lesson->getTeacherId()]);
            }
        }

        return $lessons;
    }

    public function getItem($itemId = 0, $reload = false)
    {
        $lesson        = parent::getItem($itemId, $reload);
        $modelExercise = VSModel::load($this, 'Exercise');
        $lesson->addExercises($modelExercise->getByObject($lesson));

        return $lesson;
    }
}
