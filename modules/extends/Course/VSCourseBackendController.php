<?php
/**
 * Class VSCourseBackendController
 * @category Module
 * @package Banner
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.4
 * @since VCMS 7.0, Banner 1.0
 */
require_once 'Trait/VSSectionBackendController.php';
require_once 'Trait/VSLectureBackendController.php';
require_once 'Trait/VSQuizBackendController.php';
require_once 'Trait/VSQaBackendController.php';
require_once 'Trait/VSAnnouncementBackendController.php';

class VSCourseBackendController extends VSControllerBackend
{
    use VSSectionBackendControllerTrait;
    use VSLectureBackendControllerTrait;
    use VSQuizBackendControllerTrait;
    use VSQaBackendControllerTrait;
    use VSAnnouncementBackendControllerTrait;

    private static $__instance = null;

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

        $this->model = VSModel::load($this);

        $this->modelAnnouncement = VSModel::load($this->model, 'Announcement');
        $this->modelComment      = VSModel::load($this->model, 'Comment');
        $this->modelSection      = VSModel::load($this->model, 'Section');
        $this->modelLecture      = VSModel::load($this->model, 'Lecture');
        $this->modelQuestion     = VSModel::load($this->model, 'Question');
        $this->modelAnswer       = VSModel::load($this->model, 'Answer');
        $this->modelQuizQuestion = VSModel::load($this->model, 'QuizQuestion');
        $this->modelQuizAnswer   = VSModel::load($this->model, 'QuizAnswer');
        $this->modelAdmin        = VSModel::load('Admin');

        $this->modelCategory = VSModel::load('Category');

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t('course_header', 'Quản lý khóa học'), $link);

    }

    public function index()
    {
        $courses = $this->model->getAll();

        VSFileHandler::requestFeatured('Course', VSArray::keys($courses));

        $this->view->render('Course/index', [
            'courses' => $courses,
        ]);
    }

    public function create()
    {
        $categories = $this->modelCategory->getByModule($this->request->vs(0));
        $adminModel = VSModel::load('Admin');
        $admins     = $adminModel->getAll(['paging' => false]);

        $this->view->render('Course/form', [
            'categories' => $categories,
            'admins'     => $admins,
        ]);
    }

    public function edit()
    {
        $categories = $this->modelCategory->getByModule($this->request->vs(0));
        $adminModel = VSModel::load('Admin');
        $admins     = $adminModel->getAll(['paging' => false]);
        $id         = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);

            VSFileHandler::request('Course', $data->getId());

            $this->view->render('Course/form', array(
                'categories' => $categories,
                'course'     => $data,
                'admins'     => $admins,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('Course');
        }
    }

    public function postSave()
    {
        $course = $this->_checkRequestId();

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Course/form', array(
                'course' => $this->model->parseEntity($this->request->post()),
            ));

            return;
        }

        try {
            $this->model->start();
            if (false === $course) {
                $courseId = $this->model->add($data);
                $msg      = $this->lang->t('course_add_success', "Thêm Courses mới thành công!");
            } else {
                $this->model->edit($course->getId(), $data);
                $courseId = $course->getId();
                $msg      = sprintf($this->lang->t('course_edit_success', "Course %s (#%d) được cập nhật thành công!"), $title, $id);

            }
            $this->model->end();

            VSFileHandler::request('Course', $courseId);

            VSAlert::setSuccess($msg);
            VSRedirect::to('Course');
        } catch (VSException $e) {
            $this->model->back();

            VSAlert::setError($e->message());

            $this->view->render('Course/form', array(
                'course' => $this->model->parseEntity($data),
            ));
        }
    }

    public function postSearch()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/search&' . $paramsString);
    }

    public function search()
    {
        $keyword = VSRequest::get('keyword');

        try {
            $list = $this->model->search($keyword);

            $this->view->render('Course/index', array(
                'list' => $list,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postChangeStatus()
    {

        VSJson::process(function () {
            $id     = $this->request->post('id');
            $status = $this->request->post('status');

            $this->model->start();
            $this->model->updateField($id, 'status', $status);
            $this->model->end();

            return ['message' => $this->lang->t('course_change_status_success', 'Thay đổi trạng thái khoá học thành công !!!')];
        });

    }

    public function postChangeType()
    {
        VSJson::process(function () {
            $id   = $this->request->post('id');
            $type = $this->request->post('type');

            $this->model->start();
            $this->model->updateField($id, 'type', $type);
            $this->model->end();

            return ['message' => $this->lang->t('course_change_type_success', 'Thay đổi loại khoá học thành công !!!')];
        });
    }

    public function postChangeQuizResult()
    {

        VSJson::process(function () {
            $answerId = $this->request->post('id');

            $this->modelQuizAnswer->start();
            $this->modelQuizAnswer->setResult($answerId);
            $this->modelQuizAnswer->end();

            return ['message' => $this->lang->t('course_change_result_success', 'Thay đổi kết quả thành công !!!')];
        });
    }

    public function content($course)
    {
        $sections = $this->modelSection->getAll($course->getId());

        $this->view->addNav($this->lang->t('course_content_index_header', 'Quản lý nội dung khóa học'));
        $this->view->render('Course/content', [
            'sections' => $sections,
            'course'   => $course,
        ]);
    }

    public function manage()
    {
        $course = $this->_checkRequestId();

        if ($course === false) {
            VSAlert::setError($this->lang->t('course_manage_course_not_exist', 'Khóa học cần quản lý không tồn tại'));
            VSRedirect::to(VSRequest::vs(0));
        }

        $manage = VSRequest::vs(3);

        if (method_exists($this, $manage)) {
            $this->view->addGlobal('MANAGE_URL', VSURL::base() . VSRequest::vs(0) . '/manage/' . $course->getId() . '/');

            $this->$manage($course);
        } else {
            VSAlert::setError($this->lang->t('course_manage_not_exist', 'Chức năng quản lý này không tồn tại'));
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postManage()
    {
        $this->manage();
    }
}
