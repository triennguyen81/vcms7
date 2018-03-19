<?php
/**
 * Class VSCourseEntity
 * @category Module
 * @package Course
 * @author Tai.pham
 * @copyright 2018
 * @version 1.0
 * @since VCMS 7.4, Course 1.0
 */

class VSCourseAnnouncementEntity extends VSEntity
{
    private $__author = null;

    public function addAuthor(VSAdminEntity $author){
        $this->__author = $author;
    }

    public function getAuthor(){
        return $this->__author;
    }
}
