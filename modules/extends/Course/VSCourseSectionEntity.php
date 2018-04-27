<?php
class VSCourseSectionEntity extends VSEntity
{
    private $__lectures = null;

    public function addLectures($lectures = [])
    {
        if (VSArray::valid($lectures) && VSArray::current($lectures) instanceof VSEntity) {
            $this->__lectures = $lectures;
        }

    }

    public function getLectures()
    {
        return $this->__lectures;
    }
}
