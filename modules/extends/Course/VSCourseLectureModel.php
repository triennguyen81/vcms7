<?php
/**
 * Class VSCourseSectionModel
 * @category Module
 * @package CourseSection
 * @author Tài Nguyễn <tai.nn@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.4.1
 * @since VCMS 7.0, Banner 1.0
 */

require_once __DIR__ . DS . 'VSCourseLectureType' . PHP_EXT;

class VSCourseLectureModel extends VSModelBackend
{

    protected $_tableName   = TABLE_PREFIX . 'course_lectures';
    protected $_fieldPrefix = 'course_lectures_';
    protected $_primaryKey  = 'course_lectures_id';

    protected $_tableArticle   = TABLE_PREFIX . 'course_articles';
    protected $_prefixArticle  = 'course_articles_';
    protected $_fieldArticleId = 'course_articles_lecture_id';

    // private $__modelImage   = null;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
        // $this->__modelImage = VSModel::load($this, "Image");
        // $this->modelSection = VSModel::load('Section');
    }

    public function getAll($id, $getDisabled = true)
    {

        $sql  = 'SELECT * FROM ' . $this->_tableName . ' WHERE course_lectures_section_id = ' . $id;
        $data = $this->query($sql);

        $lectures = $this->parseEntities($data);

        return $lectures;

    }

    public function getItem($itemId = 0, $reload = false)
    {

        $item = parent::getItem($itemId, $reload);

        $sql1 = 'SELECT * FROM ' . $this->_tableArticle .
        ' WHERE ' . $this->_fieldArticleId . ' =' . $itemId;

        $article = $this->query($sql1);

        $item->addContent($article[0][$this->_prefixArticle . 'content']);
        // ddd($item);
        return $item;

    }

    public function editlecture($itemId = 0, $data = array())
    {
        // ddd($data);
        // ddd($data);
        if (isset($data['content'])) {
            $update = $this->update([$this->_prefixArticle . 'content' => $data['content']], [$this->_fieldArticleId => $itemId], '', $this->_tableArticle);
        }
        $item = parent::edit($itemId, $data);
        return $item;

    }
    // public function getSectionById($lectureId)
    // {
    //     // $section = VSModel::load('Section');
    //     ddd($section);
    // }
    public function addlecture($data = array())
    {

        $itemId = parent::add($data);
        if (isset($data['content'])) {
            $entity = $this->getItem($itemId);

            $item = $entity->getId();

            $insert = $this->insert([$this->_prefixArticle . 'content' => $data['content'], $this->_fieldArticleId => $item], $this->_tableArticle);
        }
        return $itemId;
    }
}
