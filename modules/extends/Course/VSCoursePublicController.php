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
        $categories = [];
        $courses    = [];

        $moduleName = $this->request->vs(0);
        if (empty($moduleName)) {
            $moduleName = 'course';
        }

        $limit = VSSetting::s($moduleName . '_public_index_limit', 2);

        if (VSSetting::s($moduleName . '_public_index_load_categories', 0)) {
            $categories = $this->modelCategory->getByModule($moduleName);

            // Remove root category
            VSArray::shift($categories);
            VSFileHandler::requestFeatured('Category', VSArray::keys($categories));
        }

        if (VSSetting::s($moduleName . '_public_view_index_by', 'category') == 'category') {
            $courses = $this->model->loadByCategories($categories, array('limit' => $limit));

        }

        if (VSSetting::s($moduleName . '_public_view_index_by', 'category') == 'recent') {
            // Getting recent courses
            $loadCategory = VSSetting::s($moduleName . '_public_view_index_recent_load_category', 0);

            $courses = $this->model->virtualFilters(array($moduleName))->getAll($limit, $loadCategory, array(), true);
        }
        // ddd($courses);
        VSFileHandler::requestFeatured('Course', VSArray::keys($courses));

        $this->view->render('Course/home', [
            'courses' => $courses,
        ]);

    }

    /**
     * Render category page.
     */
    public function category()
    {
        // link: course/category/id
        $categoryId = intval($this->request->vs(2));
        $category   = $this->modelCategory->getItem($categoryId);
        $moduleName = $this->request->vs(0);

        if ($category->getStatus() == 0) {
            $this->error404();
        }

        VSFileHandler::requestFeatured('Category', $category->getId());

        $vars             = [];
        $vars['category'] = $category;
        $limit            = VSSetting::s($moduleName . '_public_category_limit', 8);

        // Load module categories
        if (VSSetting::s($moduleName . '_public_category_load_categories', 0)) {
            $vars['categories'] = $this->modelCategory->getByModule($moduleName);
            VSArray::shift($vars['categories']);
        }

        if (VSSetting::s($moduleName . '_public_category_file_image', 0)) {
            VSFileHandler::request('Category', $category->getId());
        }

        // Load attribute for this category
        if (VSModule::checkInstall('Attribute')) {
            $modelAttribute = VSModel::load('Attribute');

            if (VSSetting::s($moduleName . '_category_allow_select_attribute', 0)) {
                $modelAttribute->loadByObjects(array($category->getId() => $category));

                // if category has attribute pagesize then reset limit show list articles
                if ($category->attribute('pagesize') instanceof VSAttribute) {
                    if (!empty($category->attribute('pagesize')->value())) {
                        $limit = intval($category->attribute('pagesize')->value());
                    }
                }
            }
        }

        $filters = [];
        $cateIds = [$categoryId];

        // Load descendants categories
        if (VSSetting::s($moduleName . '_public_category_load_descendants', 0)) {
            $descendants = $this->modelCategory->getDescendants($categoryId);
            if (!empty($descendants)) {
                $cateIds = VSArray::merge($cateIds, VSArray::keys($descendants));
            }
        }

        if (VSSetting::s($moduleName . '_status_highlight', 0) && VSSetting::s($moduleName . '_public_category_show_highlight', 1)) {
            $filters['limit']  = VSSetting::s($moduleName . '_public_category_highlight_limit', 1);
            $filters['status'] = VSArticleStatus::HIGHLIGHT;

            $highlightArticles = $this->model->getByCategories($cateIds, $filters);

            VSFileHandler::requestFeatured('Course', VSArray::keys($highlightArticles));

            $vars['highlightArticles'] = $highlightArticles;
            $filters['ignore_ids']     = VSArray::keys($highlightArticles);

            unset($filters['status']);
        }

        $filters['paging'] = true;
        $filters['limit']  = $limit;
        $courses           = $this->model->getByCategories($cateIds, $filters);
        $vars['courses']   = $courses;

        // Load attribute for articles of this category
        if (VSModule::checkInstall('Attribute')) {
            $modelAttribute = VSModel::load('Attribute');

            if (VSSetting::s($moduleName . '_allow_select_attribute', 0)) {
                $modelAttribute->loadByObjects($courses);
            }
        }

        if (VSSetting::s(VSRequest::vs(0) . '_category_load_first_article_data', 0) && !empty($courses)) {
            $course = VSArray::first($courses);
            VSFileHandler::request('Course', $course->getId());
        }

        if (VSSetting::s($moduleName . '_public_view_category_load_tags', 0)) {
            $this->modelTag->loadByObjects($courses);
        }

        // Set category nav
        if (VSSetting::s($moduleName . '_public_category_show_category_breadcrumb', 1)) {
            $categoryPath = $this->modelCategory->getPath($category->getId());
            if (VSSetting::s($moduleName . '_public_category_load_categories', 0) == 0) {
                // Remove root category
                VSArray::shift($categoryPath);
            }

            foreach ($categoryPath as $c) {
                $this->view->addNav($c->getTitle(), $c->getItemSlug());
            }
        }

        // set page title
        $this->view->setTitle($category->getTitle());
        $this->view->setTitleTag($category->getTitleTag());
        $this->view->setMetaDescription($category->getDescription());
        $this->view->setMetaKeyword($category->getKeyword());
        // Set canonical URL
        $this->view->setCanonical(VSURL::base() . $category->getItemSlug());

        VSFileHandler::requestFeatured('Course', VSArray::keys($courses));
        $this->view->make($vars);
    }
    public function detail()
    {

        $courses    = array();
        $idcourse   = $this->request->vs(2);
        $moduleName = $this->request->vs(0);

        if (empty($moduleName)) {
            $moduleName = 'course';
        }
        $courses = $this->model->getItem($idcourse);

        $sections = $this->modelSection->getAll($idcourse);
        // ddd($courses, $sections);
        VSFileHandler::requestFeatured('Course', VSArray::keys($courses));
        // ddd($courses);
        //load course goal and requirement
        $this->view->render('Course/detail', [
            'courses'  => $courses,
            'sections' => $sections,
        ]);
    }
}
