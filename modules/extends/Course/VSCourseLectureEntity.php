<?php
class VSCourseLectureEntity extends VSEntity
{
    private $__articles = null;
    protected $_id      = null;
    public function addContent($article)
    {
        $this->__articles = $article;
    }

    public function getContent()
    {
        return $this->__articles;
    }
    public function getId()
    {
        return $this->_id;
    }
}
