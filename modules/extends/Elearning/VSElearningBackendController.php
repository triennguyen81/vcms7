<?php
/**
 * Class VSElearningBackendController
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSElearningBackendController extends VSControllerBackend
{
    private static $__instance = null;

    /**
     * GetInstance
     * @return $__instance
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
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Đào tạo trực tuyến'), $link);
    }

    // public function postMultiUpdateClasses() {
    //     $this->postMultiUpdate('/classes', $this->modelClass);
    // }

    // public function postMultiUpdateExcercises() {
    //     $this->postMultiUpdate('/exercises', $modelExercise);
    // }

    public function postUpdateStudentLimitTime()
    {
        VSJson::process(function () {
            $id   = $this->request->post('id');
            $time = VSDateTime::createFromFormat('d/m/Y', $this->request->post('time'));

            $modelClass = VSModel::load($this->model, 'Class');
            $modelClass->updateStudentLimit($id, $time);

            $result['isExpired'] = false;
            if ($time->isEarlier(VSDateTime::create())) {
                $result['isExpired'] = true;
            }

            return $result;
        });
    }

    public function postSearchClass()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), ['vs', 'page']));
        VSRedirect::to(VSRequest::vs(0) . '/searchclass&' . $paramsString);
    }

    public function searchClass()
    {
        $title = $this->request->get('title');
        // Other filters
        $extra = array(
            'from' => $this->request->get('from'),
            'to'   => $this->request->get('to'),
        );
        try {

            $classes = $this->modelClass->search($title, [], $extra);

            $this->view->render('elearning/classes', array(
                'classes' => $classes,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('elearning/classes');
        }
    }

    public function postUpdateObjectExcerciseDeadline()
    {
        VSJson::process(function () {
            $id   = $this->request->post('id');
            $time = VSDateTime::createFromFormat('d/m/Y', $this->request->post('time'));

            $modelObjectExercise = VSModel::load($this->model, 'ObjectExercise');
            $modelObjectExercise->updateField($id, 'deadline', $time->format(VSDateTime::DB_DATETIME));
        });
    }

    public function postDeleteObjectExercise()
    {
        VSJson::process(function () {
            $id = $this->request->post('id');

            $modelObjectExercise = VSModel::load($this->model, 'ObjectExercise');
            $modelObjectExercise->remove($id);
        });
    }

    /**
     * Action called when select product to add to a bundle option.
     */
    public function postSelectExercise()
    {
        VSJson::process(function () {
            $modelExercise = VSModel::load($this->model, 'Exercise');
            $itemIds       = $this->request->post('chkId');
            $items         = $modelExercise->getByIds($itemIds);

            $customTemplate = $this->request->post('template');
            if (empty($customTemplate)) {
                $template = 'Elearning/exercise.list';
            } else {
                $template = $customTemplate;
            }

            VSFileHandler::requestFeatured('elearning_exercise', VSArray::keys($items));

            $result['html'] = $this->view->render($template, array(
                'listExercises' => $items,
                'ajax'          => true,
            ), false);

            return $result;
        });
    }

    /**
     * Listing Exercise action to add to somewhere (an HTML container).
     */
    public function selectExercise()
    {
        $containerId = $this->request->get('containerId');

        $filters               = $this->request->get();
        $filters['ignore_ids'] = $this->request->get('ignore_exercise_ids');

        try {
            $modelExercise = VSModel::load($this->model, 'Exercise');
            $exercises     = $modelExercise->getAll($filters);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSFileHandler::requestFeatured('elearning_exercise', VSArray::keys($exercises));

        $this->view->render('Elearning/exercise.select', [
            'exercises'   => $exercises,
            'containerId' => $containerId,
            'filters'     => $filters,
        ]);
    }

    public function editExercise()
    {
        $modelExercise = VSModel::load($this->model, 'Exercise');
        $exercise      = $this->_checkRequestId($modelExercise);

        try {
            // Get teachers
            $modelTeacher = VSModel::load($this->model, 'Teacher');
            $teachers     = $modelTeacher->getAll();
            // Get subjects
            $modelSubject = VSModel::load($this->model, 'Subject');
            $subjects     = $modelSubject->getAll();

            $this->view->render('Elearning/exercise.form', [
                'teachers' => $teachers,
                'subjects' => $subjects,
                'exercise' => $exercise,
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0) . '/exercises');
        }
    }

    public function postMultiUpdateExercise()
    {
        parent::postMultiUpdate('/exercises', $modelExercise);
    }

    public function deleteExercise()
    {

        $itemId = $this->request->vs(2);

        try {
            $title = $this->lang->t('global_object', 'Đối tượng');
            $modelExercise->remove($itemId);
            $msg = sprintf($this->lang->t('elearning_class_delete_success', '%s (#%d) đã được xoá thành công'), $title, $itemId);
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }
        VSRedirect::to(VSRequest::referrer());
    }

    public function deleteExerciseObjects()
    {

        $classId        = $this->request->vs(2);
        $exerciseId     = $this->request->get('item_id');
        $exerciseObject = $this->request->get('item_type');

        $response = ['result' => true, 'message' => 'Xoá bài tập liên quan thành công!'];
        if (!isset($classId) || is_null($classId)) {
            VSJson::response($response);
        }

        try {
            $modelExercise->removeFromItem($exerciseObject, $classId, $exerciseId);
            $response['message'] = $this->lang->t('elearning_delete_exercise_success', 'Xoá bài tập liên quan thành công!');
        } catch (VSException $e) {
            $response['result']  = false;
            $response['message'] = $e->message();
        }

        VSJson::response($response);
    }
    public function statusExercise()
    {
        $itemId = $this->request->get('item_id');
        $status = $this->request->get('status');
        $value  = 0;
        if ($status == 'enable') {
            $value = 1;
        }

        $result = array(
            'status'  => true,
            'message' => $this->lang->t('global_disable_success', 'Chuyển sang trạng thái vô hiệu hóa thành công'),
        );

        try {
            $modelExercise->setStatus($itemId, $value);
            if ($value == 1) {
                $result['message'] = $this->lang->t('global_enable_success', 'Chuyển sang trạng thái kích hoạt thành công');
            }
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postSaveExercise()
    {
        $modelExercise = VSModel::load($this->model, 'Exercise');
        $exercise      = $this->_checkRequestId($modelExercise);

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);
        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                if ($exercise instanceof VSEntity) {
                    $modelExercise->edit($exercise->getId(), $data);
                    $exerciseId = $exercise->getId();
                    $msg        = sprintf($this->lang->t('elearning_edit_exercise_success', 'Bài tập %s (#%d) được cập nhật thành công!'), $title, $id);
                } else {
                    $exerciseId = $modelExercise->add($data);
                    $msg        = $this->lang->t('elearning_add_exercise_success', 'Thêm Bài tập mới thành công!');
                }

                if ($exerciseId) {
                    if ($fileIds = $this->request->post('hd_file_elearning_ids')) {
                        VSFile::getInstance()->addData($fileIds, 'exercise', $exerciseId);
                    }
                }

                VSAlert::setSuccess($msg);
                VSRedirect::to('elearning/exercises' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $this->view->render('Elearning/exercises.form', array(
                'exercise' => $this->model->parseEntity($data),
            ));
        }
    }
    public function createExercise()
    {
        // Get teachers
        $modelTeacher = VSModel::load($this->model, 'Teacher');
        $teachers     = $modelTeacher->getAll();
        // Get subjects
        $modelSubject = VSModel::load($this->model, 'Subject');
        $subjects     = $modelSubject->getAll();

        $this->view->render('Elearning/exercise.form', [
            'teachers' => $teachers,
            'subjects' => $subjects,
        ]);
    }

    public function exercises()
    {
        $modelExercise = VSModel::load($this->model, 'Exercise');
        $exercises     = $modelExercise->getAll([
            'load_subjects' => true,
        ]);

        $teacherIds = [];
        foreach ($exercises as $lesson) {
            $teacherIds[] = intval($lesson->getTeacherId());
        }
        $teacherIds = VSArray::unique($teacherIds);
        $modelUser  = VSModel::load('User');
        $teachers   = $modelUser->getByIds($teacherIds);

        VSFileHandler::requestFeatured('elearning_exercise', VSArray::keys($exercises));

        $this->view->make(array(
            'exercises' => $exercises,
            'teachers'  => $teachers,
        ));
    }

    /**
     * Action called when select product to add to a bundle option.
     */
    public function postSelectLesson()
    {

        VSJson::process(function () {
            $itemIds = $this->request->post('chkId');
            $items   = $this->model->getByIds($itemIds);

            $customTemplate = $this->request->post('template');
            if (empty($customTemplate)) {
                $template = 'Elearning/lesson.list';
            } else {
                $template = $customTemplate;
            }

            VSFileHandler::requestFeatured('Elearning', VSArray::keys($items));

            $result['html'] = $this->view->render($template, [
                'listLessons' => $items,
                'ajax'        => true,
            ], false);

            return $result;
        });
    }

    /**
     * Listing products action to add to somewhere (an HTML container).
     */
    public function selectLesson()
    {
        $containerId = $this->request->get('containerId');

        $filters                  = $this->request->get();
        $filters['ignore_ids']    = $this->request->get('ignore_lesson_ids');
        $filters['load_subjects'] = true;
        $filters['load_teachers'] = true;

        try {
            $lessons = $this->model->getAll($filters);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSFileHandler::requestFeatured('Elearning', VSArray::keys($lessons));

        $this->view->render('Elearning/lesson.select', [
            'lessons'     => $lessons,
            'containerId' => $containerId,
            'filters'     => $filters,
        ]);
    }

    public function postMultiUpdateClass()
    {
        parent::postMultiUpdate('/classes', $this->modelClass);
    }

    public function postSaveClass()
    {
        $modelClass = VSModel::load($this->model, 'Class');
        $class      = $this->_checkRequestId($modelClass);

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
            'sku'   => 'required',
            // 'teacher_ids' => 'required',
            // 'lesson_ids' => 'required'
        ), false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                // Date & time parsing
                // If register date is empty, set it ten days after current day
                if (empty($data['register_date'])) {
                    $data['register_date'] = date('Y-m-d', time() + 10 * 86400);
                }

                $data['register_date'] = $this->__formatDate($data['register_date']);
                $data['register_time'] = $data['register_date'] . ' ' . $data['register_time'] . ':00';

                // If start date is empty, set it fifteen days after current day
                if (empty($data['start_date'])) {
                    $data['start_date'] = date('Y-m-d', time() + 15 * 86400);
                }

                $data['start_date'] = $this->__formatDate($data['start_date']);
                $data['start_time'] = $data['start_date'] . ' ' . $data['start_time'] . ':00';

                // If end date is zero, make end time zero, mean no closed time
                if (empty($data['end_date'])) {
                    $data['end_date'] = date('Y-m-d', 0) . ' 00:00:00';
                } else {
                    $data['end_date'] = $this->__formatDate($data['end_date']);
                    $data['end_time'] = $data['end_date'] . ' ' . $data['end_time'] . ':00';
                }

                $modelClass->start();

                if ($class === false) {
                    $data['status'] = 1;
                    $modelClass->add($data);
                    $msg = $this->lang->t('elearning_add_class_success', 'Lớp học được thêm thành công');
                } else {
                    $modelClass->edit($class->getId(), $data);
                    $msg = sprintf($this->lang->t('elearning_edit_class_success', 'Lớp học %s (#%d) được cập nhật thành công!'), $class->getTitle(), $class->getId());
                }

                $modelClass->end();

                VSAlert::setSuccess($msg);
                VSRedirect::to('elearning/classes' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $modelClass->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $modelUser = VSModel::load('User');
            $users     = $modelUser->getByGroupId(VSSetting::s('elearning_teacher_group_id', 1));

            $this->view->render('Elearning/class.form', array(
                'teachers' => $users,
            ));

        }
    }
    private function __formatDate($date)
    {
        $dt = VSDateTime::createFromFormat('d/m/Y', $date);
        return $dt->format('Y-m-d');
    }
    public function createClass()
    {
        // Get teachers
        $modelTeacher = VSModel::load($this->model, 'Teacher');
        $teachers     = $modelTeacher->getAll();

        $this->view->render('Elearning/class.form', [
            'teachers' => $teachers,
        ]);
    }

    public function classes()
    {
        $modelClass = VSModel::load($this->model, 'Class');

        $classes = $modelClass->getAll();
        $this->view->make(array(
            'classes' => $classes,
        ));
    }

    public function postUpdateFieldCategory()
    {
        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $this->modelCategory->updateField($id, $name, $value);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    /**
     * Creating lesson form.
     */
    public function create()
    {
        // Get subjects
        $modelSubject = VSModel::load($this->model, 'Subject');
        $subjects     = $modelSubject->getAll();
        // Get teachers
        $modelTeacher = VSModel::load($this->model, 'Teacher');
        $teachers     = $modelTeacher->getAll();

        $this->view->render('Elearning/lesson.form', [
            'teachers' => $teachers,
            'subjects' => $subjects,
        ]);
    }

    public function suggestSubjects()
    {
        $keyword = $this->request->get('keyword');

        if (strlen($keyword) < 3) {
            return [];
        }

        $modelSubject = VSModel::load($this->model, 'Subject');
        $subjects     = $modelSubject->suggest($keyword, '', VSSetting::s('elearning_suggest_categories_limit', 10));

        foreach ($subjects as $subject) {
            $result[] = [
                'id'   => $subject->getId(),
                'text' => $subject->getTitle(),
            ];
        }

        VSJson::response($result);
    }

    public function postIndex()
    {
        $filters = VSArray::removeKeys($this->request->post());
        VSRedirect::to('elearning&' . VSURL::serialize($filters));
    }

    public function index()
    {
        $filters = VSArray::removeKeys($this->request->get(), ['page', 'vs']);

        $filters['load_subjects'] = true;
        $filters['load_teachers'] = true;
        $filters['paging']        = true;
        $lessons                  = $this->model->getAll($filters);

        unset($filters['load_subjects'], $filters['load_teachers']);
        VSFileHandler::requestFeatured('elearning', VSArray::keys($lessons));

        // Loading subjects
        $modelSubject = VSModel::load($this->model, 'Subject');
        $subjects     = $modelSubject->getAll();

        $modelAdmin = VSModel::load('Admin');
        if (!empty($list)) {
            // Get authors
            $authorIds = [];
            foreach ($list as $elearning) {
                $authorIds[] = intval($elearning->getAuthorId());
            }
            $authorIds = array_unique($authorIds);
            $authors   = $modelAdmin->getAdmins($authorIds);
        }

        $users = $modelAdmin->getAll(['paging' => false]);

        $this->view->make([
            'lessons'  => $lessons,
            'filters'  => $filters,
            'teachers' => $teachers,
            'subjects' => $subjects,
            'users'    => $users,
        ]);
    }

    public function postSave()
    {
        $lesson = $this->_checkRequestId();

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->model->start();

                if (false === $lesson) {
                    $lessonId = $this->model->add($data);
                    $lesson   = $this->model->getItem($lessonId);

                    $msg = VSString::format(
                        $this->lang->t('elearning_add_success', 'Thêm Bài giảng <b>%s (#%d)</b> thành công!'),
                        $lesson->getTitle(), $lesson->getId()
                    );
                } else {
                    $this->model->edit($lesson->getId(), $data);

                    $msg = VSString::format(
                        $this->lang->t('elearning_edit_success', 'Bài giảng <b>%s (#%d)</b> được cập nhật thành công!'),
                        $lesson->getTitle(), $lesson->getId()
                    );
                }

                $this->model->end();

                VSAlert::setSuccess($msg);
                VSRedirect::to('elearning' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            // Get subjects
            $modelSubject = VSModel::load($this->model, 'Subject');
            $subjects     = $modelSubject->getAll();

            // Get teachers
            $modelTeacher = VSModel::load($this->model, 'Teacher');
            $teachers     = $modelTeacher->getAll();

            $this->view->render('Elearning/lesson.form', [
                'lesson'   => $this->model->parseEntity($data),
                'subjects' => $subjects,
                'teachers' => $teachers,
            ]);
        }
    }

    public function postSearch()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), ['vs', 'page']));
        VSRedirect::to(VSRequest::vs(0) . '/search&' . $paramsString);
    }

    public function search()
    {
        $title = $this->request->get('title');
        // Other filters
        $extra = array(
            'author' => $this->request->get('author'),
            'from'   => $this->request->get('from'),
            'to'     => $this->request->get('to'),
        );

        try {
            if (VSSetting::s('elearning_separated_virtual_search', 1)) {
                $extra['virtual'] = $this->request->vs(0);
            }

            $list = $this->model->search($title, [], $extra);

            $modelAdmin = VSModel::load('Admin');
            if (!empty($list)) {
                // Get authors
                $authorIds = [];
                foreach ($list as $elearning) {
                    $authorIds[] = intval($elearning->getAuthorId());
                }
                $authorIds = array_unique($authorIds);
                $authors   = $modelAdmin->getAdmins($authorIds);
            }

            $users = $modelAdmin->getAll(true);

            VSFileHandler::requestFeatured('elearning', VSArray::keys($list));

            $this->view->render('elearning/index', array(
                'list'    => $list,
                'authors' => $authors,
                'users'   => $users,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('elearning');
        }
    }

    public function edit()
    {
        $lesson = $this->_checkRequestId();

        try {
            $modelSubject = VSModel::load($this->model, 'Subject');
            $subjects     = $modelSubject->getAll();

            // Get teachers
            $modelTeacher = VSModel::load($this->model, 'Teacher');
            $teachers     = $modelTeacher->getAll();

            VSFileHandler::request('elearning', $lesson->getId())
                ->requestFeatured('elearning_exercise', VSArray::keys($lesson->exercises()));

            $this->view->render('Elearning/lesson.form', [
                'subjects' => $subjects,
                'lesson'   => $lesson,
                'teachers' => $teachers,
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postClassUpdateTeacher()
    {
        VSJson::process(function () {
            $id      = $this->request->post('id');
            $classId = $this->request->post('class_id');
            $type    = $this->request->post('type');

            $modelClass = VSModel::load($this->model, 'Class');
            $class      = $modelClass->getItem($classId);

            $modelTeacher = VSModel::load($this->model, 'Teacher');
            if ($type == 'assign') {
                $modelTeacher->assignClass($class, [$id]);
            } else {
                $modelTeacher->unassignClass($class, $id);
            }

        });
    }

    public function postUpdateClassLessonTime()
    {
        VSJson::process(function () {
            $time          = VSDateTime::createFromFormat('d/m/Y', $this->request->post('time'));
            $type          = $this->request->post('type');
            $classLessonId = $this->request->post('id');

            $modelClassLesson = VSModel::load($this->model, 'ClassLesson');
            $classLesson      = $modelClassLesson->getItem($classLessonId);

            $data = [];
            if ($type == 'start') {
                $data['start_time'] = $time->format(VSDateTime::DB_DATETIME);
                if ($time->isLater($classLesson->endtime())) {
                    $data['end_time'] = $time->format(VSDateTime::DB_DATETIME);
                }
            } else {
                $data['end_time'] = $time->format(VSDateTime::DB_DATETIME);
                if ($time->isEarlier($classLesson->startTime())) {
                    $data['start_time'] = $time->format(VSDateTime::DB_DATETIME);
                }
            }

            if (!empty($data['start_time'])) {
                $modelClassLesson->updateField($classLessonId, 'start_time', $data['start_time']);
            }

            if (!empty($data['end_time'])) {
                $modelClassLesson->updateField($classLessonId, 'end_time', $data['end_time']);
            }

        });
    }

    public function postDeleteClassLesson()
    {
        VSJson::process(function () {
            $modelClassLesson = VSModel::load($this->model, 'ClassLesson');
            $modelClassLesson->remove(intval($this->request->post('id')));
        });
    }

    public function editClass()
    {
        $modelClass = VSModel::load($this->model, 'Class');
        $class      = $this->_checkRequestId($modelClass);

        try {
            // Get teachers
            $modelTeacher = VSModel::load($this->model, 'Teacher');
            $teachers     = $modelTeacher->getAll();
            // ddd($class);
            // $enRolls = $this->modelClass->getEnrollUsers($class->getId(), $userIds);
            // $limits  = $this->modelClass->getLimitUsers($class->getId(), $userIds);
            // // Get teachers
            // $modelUser = VSModel::load('User');
            // $users     = $modelUser->getByGroupId(VSSetting::s('elearning_teacher_group_id', 1));

            VSFileHandler::requestFeatured('Elearning', VSArray::keys($class->lessons()))
                ->requestFeatured('elearning_exercise', VSArray::keys($class->exercises()));

            $arrData = array(
                'teachers' => $teachers,
                'class'    => $class,
                'enRolls'  => $enRolls,
                'limits'   => $limits,
            );

            $this->view->render('Elearning/class.form', $arrData, $class->getId());
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0) . '/classes');
        }
    }

    public function deleteLesson()
    {
        $classId  = $this->request->vs(2);
        $lessonId = $this->request->get('item_id');

        $response = ['result' => true, 'message' => ''];

        try {
            $this->modelClass->deleteLesson($classId, $lessonId);
            $response['message'] = $this->lang->t('elearning_delete_lesson_success', 'Xoá bài giảng liên quan thành công!');
        } catch (VSException $e) {
            $response['result']  = false;
            $response['message'] = $e->message();
        }

        VSJson::response($response);
    }
    public function statusClass()
    {
        $itemId = $this->request->get('item_id');
        $status = $this->request->get('status');
        $value  = 0;
        if ($status == 'enable') {
            $value = 1;
        }

        $result = array(
            'status'  => true,
            'message' => $this->lang->t('global_disable_success', 'Chuyển sang trạng thái vô hiệu hóa thành công'),
        );

        try {
            $this->modelClass->setStatus($itemId, $value);
            if ($value == 1) {
                $result['message'] = $this->lang->t('global_enable_success', 'Chuyển sang trạng thái kích hoạt thành công');
            }
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postDeleteClassStudent()
    {
        VSJson::process(function () {
            $classStudentId = $this->request->post('id');

            $modelClass = VSModel::load($this->model, 'Class');
            $modelClass->removeStudent($classStudentId);
        });
    }

    public function sendEmail()
    {
        $classId  = $this->request->vs(2);
        $response = ['result' => true, 'message' => 'Send email cho học viên thành công'];
        $class    = $this->modelClass->getItem($classId);

        if ($class) {
            $arr_user_class = $this->modelClass->getUserById($classId);
            if (is_array($arr_user_class) && count($arr_user_class)) {
                $modelUser   = VSModel::load('User');
                $users       = $modelUser->getByIds($arr_user_class);
                $enroll_code = $this->modelClass->getEnrollUsers($classId, $arr_user_class);

                foreach ($users as $key => $val) {
                    try {
                        $data = array(
                            'enroll_code' => $enroll_code[$val->getId()],
                            'user'        => $val,
                            'class'       => $class,
                        );
                        $mail = VSMail::getInstance();
                        $mail->addTo($val->getEmail(), VSSetting::s('contact_admin_name', 'BQT Website'));
                        $mail->setSubject('Send mã vào lớp');
                        $mail->setMessage($this->view->render('Elearning/send.email', $data, false));
                        $mail->send();
                    } catch (VSException $e) {
                        $response = ['result' => false, 'message' => 'Send email không thành công'];
                    }
                }
            } else {
                $response = ['result' => false, 'message' => 'Chưa có học viên trong lớp học'];
            }
        } else {
            $response = ['result' => false, 'message' => 'Lớp học này không tồn tại'];
        }

        VSJson::response($response);
    }
}
