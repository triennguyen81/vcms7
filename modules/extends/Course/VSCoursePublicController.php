<?php
/**
 * Class VSCoursePublicController
 * @category Module
 * @package Course
 * @author (Thịnh Ngô) <thinh.nlh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCoursePublicController extends VSControllerPublic
{

    private static $__instance = null;
    public $model;
    /**
     * getInstance
     * @return $instance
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

        $this->model             = VSModel::load($this);
        $this->modelAnnouncement = VSModel::load($this->model, 'Announcement');
        $this->modelComment      = VSModel::load($this->model, 'Comment');
        $this->modelSection      = VSModel::load($this->model, 'Section');
        $this->modelLecture      = VSModel::load($this->model, 'Lecture');
        $this->modelQuestion     = VSModel::load($this->model, 'Question');
        $this->modelAnswer       = VSModel::load($this->model, 'Answer');
        $this->modelQuizQuestion = VSModel::load($this->model, 'QuizQuestion');
        $this->modelQuizAnswer   = VSModel::load($this->model, 'QuizAnswer');
        $this->modelAdmin        = VSModel::load('Admin');
        $this->modelFile         = VSFile::getInstance();
        $this->modelCategory     = VSModel::load('Category');

        $moduleName = VSRequest::vs(0);
        if (empty($moduleName)) {
            $moduleName = VSString::toLower(VSSetting::s('global_public_default_module', 'Course'));
        }

        $this->view->addNav($this->lang->t($moduleName . '_nav', ucfirst($moduleName)), $moduleName);
    }

    public function index()
    {
        $categories = array();
        $courses    = array();

        $moduleName = $this->request->vs(0);
        if (empty($moduleName)) {
            $moduleName = 'course';
        }

        if (VSSetting::s($moduleName . '_public_index_load_categories', 0)) {
            $categories = $this->modelCategory->getByModule($moduleName);
            // Remove root category
            VSArray::shift($categories);
            VSFileHandler::requestFeatured('Category', VSArray::keys($categories));
        }

        $courses = $this->model->getAll();
        VSFileHandler::requestFeatured('Course', VSArray::keys($courses));

        $this->view->render('Course/home', [
            'courses' => $courses,
        ]);

    }

}
