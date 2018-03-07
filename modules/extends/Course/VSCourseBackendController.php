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

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t('course_header', 'Quản lý khóa học'), $link);
    }

    public function create()
    {
        $this->view->render('Course/form');
    }

    public function index()
    {
        $list = $this->model->getAll();

        VSFileHandler::requestFeatured('Course', VSArray::keys($list));

        $this->view->make([
            'list' => $list,
        ]);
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
                $msg      = $this->lang->t('course_add_success', "Thêm khóa học mới thành công!");
            } else {
                $this->model->edit($course->getId(), $data);

                $courseId = $course->getId();
                $msg      = VSString::format(
                    $this->lang->t('course_edit_success', "Khóa học %s (#%d) được cập nhật thành công!"),
                    $title, $id
                );
            }

            $this->model->end();

            VSAlert::setSuccess($msg);
            VSRedirect::to(VSRequest::vs(0));
        } catch (VSException $e) {
            $this->model->back();

            VSAlert::setError($e->message());

            $this->view->render('Course/form', array(
                'course' => $this->model->parseEntity($data),
            ));
        }
    }

    public function edit()
    {
        $id = $this->request->vs(2);

        try {
            $course = $this->model->getItem($id);

            VSFileHandler::request('Course', $course->getId());

            $this->view->render('Course/form', [
                'course' => $course,
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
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

            $this->view->render('Banner/index', array(
                'list' => $list,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }
}
