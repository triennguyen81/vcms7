<?php
class VSElearningPublicController extends VSControllerPublic
{
    public function __construct()
    {
        parent::__construct();

        $this->model         = VSModel::load($this);
        $this->modelClass    = VSModel::load($this->model, 'ElearningClass');
        $this->modelExercise = VSModel::load($this->model, 'ElearningExercise');
        $this->modelAnswer   = VSModel::load($this->model, 'ElearningAnswer');
        $this->modelUser     = VSModel::load('User');
        $this->modelCategory = VSModel::load('VSCategoryModel');
        $this->modelFile     = VSFile::getInstance();
    }

    /**
     * Function to handler callback process for eleaning.
     * @param  string $callback - Callback function for the process.
     * @param  object $model    - A model to handle transaction.
     */
    private function process($callback)
    {
        try {
            $data = $callback($result);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->error();
        }
    }

    public function category()
    {
        $id       = intval($this->request->vs(2));
        $category = $this->modelCategory->getItem($id);

        $lessons = $this->model->getByCategory($id);

        $categories = $this->modelCategory->getByModule('elearning');
        array_shift($categories);
        $ids = [];
        foreach ($categories as $key => $value) {
            $ids[] = $value->getId();
        }

        VSFileHandler::requestFeatured('Category', $ids);

        $this->view->setTitle($category->getTitle());
        $this->view->setTitleTag($category->getTitleTag());

        $this->view->make(array(
            'category'   => $category,
            'lessons'    => $lessons,
            'categories' => $categories,
        ));
    }

    public function subjects()
    {
        $categories = $this->modelCategory->getByModule('elearning');
        array_shift($categories);
        $ids = [];
        foreach ($categories as $key => $value) {
            $ids[] = $value->getId();
        }

        VSFileHandler::requestFeatured('Category', $ids);

        $this->view->setTitle($this->lang->t($this->request->vs(0) . 'subject_page_title', 'Môn học'));
        $this->view->setTitleTag($this->lang->t($this->request->vs(0) . 'subject_page_title_tag', 'Môn học') . $titleTagSuffix);
        $this->view->setMetaDescription($this->lang->t($this->request->vs(0) . 'subject_meta_description', 'Môn học trực tuyến'));
        $this->view->setMetaKeyword($this->lang->t($this->request->vs(0) . 'subject_meta_keyword', 'Môn học, đào tạo, trực tuyến'));

        $this->view->make(array(
            'categories' => $categories,
        ));
    }

    public function postGetReply()
    {
        $answers = $this->modelAnswer->getByObjects('answer', [intval(VSRequest::post('id'))]);

        if (empty($answers)) {
            echo $this->lang->t('elearning_reply_not_found', 'Không có trả lời mới nào từ giảng viên');
            exit;
        }
        $userIds = [];
        if ($answers) {
            foreach ($answers as $key => $value) {
                $userIds[] = $value->getUserId();
            }
        }
        $users = $this->modelUser->getByIds($userIds);

        $this->view->render('elearning/answer.item', array(
            'answers' => $answers,
            'users'   => $users,
        ));
        exit;
    }

    public function postAnswer()
    {
        $user     = VSUserLoginHandler::check();
        $data     = VSRequest::post();
        $postData = $this->validate->run($data, array(
            'content' => 'required',
        ), false);
        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $postData['user_id']   = $user->getId();
                $postData['object_id'] = intval($postData['object_id']);

                $answerId = $this->modelAnswer->add($postData);
                $msg      = $this->lang->t('elearning_answer-add_success', 'Thêm trả lời thành công');
                VSAlert::setSuccess($msg);

                $exerciseId = $postData['exercise'] ? intval($postData['exercise']) : intval($postData['object_id']);
                $answer     = $this->modelAnswer->getItem($answerId);
                $exercise   = $this->modelExercise->getItem($exerciseId);
                $teacher    = $this->modelUser->getItem($exercise->getTeacherId());
                $answers    = $this->modelAnswer->getByObjects('exercise', [$exercise->getId()]);
                $exercise->addAnswers($answers);

                $userIds = [];
                if ($answers) {
                    foreach ($answers as $key => $value) {
                        $userIds[] = $value->getUserId();
                    }
                }
                $users = $this->modelUser->getByIds($userIds);

                $this->view->setTitle($exercise->getTitle());
                $this->view->setTitleTag($exercise->getTitle() . $titleTagSuffix);
                $this->view->setMetaDescription($exercise->getTitle());
                $this->view->setMetaKeyword($exercise->getTitle());

                $this->view->render('Elearning/exercise.detail', array(
                    'exercise' => $exercise,
                    'teacher'  => $teacher,
                    'users'    => $users,
                ));
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $this->view->render('Elearning/exercise.detail', array(
                // 'answer'     => $this->model->parseEntity($data),
            ));
        }
    }

    public function exerciseDetail()
    {
        $user = VSUserLoginHandler::check();

        try {
            $id       = intval(VSRequest::vs(2));
            $exercise = $this->modelExercise->getItem($id);
            $teacher  = $this->modelUser->getItem($exercise->getTeacherId());

            $this->view->setTitle($exercise->getTitle());
            $this->view->setTitleTag($exercise->getTitle() . $titleTagSuffix);
            $this->view->setMetaDescription($exercise->getTitle());
            $this->view->setMetaKeyword($exercise->getTitle());

            $answers = $this->modelAnswer->getByObjects('exercise', [$exercise->getId()]);
            $exercise->addAnswers($answers);

            $userIds = [];
            if ($answers) {
                foreach ($answers as $key => $value) {
                    $userIds[] = $value->getUserId();
                }
            }
            $users = $this->modelUser->getByIds($userIds);

            $this->view->render('Elearning/exercise.detail', array(
                'exercise' => $exercise,
                'teacher'  => $teacher,
                'users'    => $users,
            ));
        } catch (Exception $e) {
            VSRedirect::to('elearning');
        }

    }

    public function exerciseGroup()
    {

        $user = VSUserLoginHandler::check();

        try {
            $id    = intval(VSRequest::vs(2));
            $class = $this->modelClass->getItem($id);

            if ($class) {
                $exercises = $this->modelExercise->getExerciseObjects('class', [$id]);

                $this->view->setTitle($class->getTitle());
                $this->view->setTitleTag($class->getTitle() . $titleTagSuffix);
                $this->view->setMetaDescription($class->getTitle());
                $this->view->setMetaKeyword($class->getTitle());

                $this->view->render('elearning/exercise.group', ['exercises' => $exercises]);
            } else {

            }
        } catch (Exception $e) {
            VSRedirect::to('elearning');
        }
    }

    public function exercises()
    {

        $user = VSUserLoginHandler::check();

        $classUser = $this->modelClass->getClassOfUser($user);
        $this->view->setTitle($this->lang->t($this->request->vs(0) . 'exercise_groups_page_title', 'Nhóm bài tập'));
        $this->view->setTitleTag($this->lang->t($this->request->vs(0) . 'exercise_groups_page_title_tag', 'Nhóm bài tập') . $titleTagSuffix);
        $this->view->setMetaDescription($this->lang->t($this->request->vs(0) . 'exercise_groups_meta_description', 'Nhóm bài tập'));
        $this->view->setMetaKeyword($this->lang->t($this->request->vs(0) . 'exercise_groups_meta_keyword', 'Nhóm bài tập, trực tuyến'));

        $this->view->render('elearning/exercise', ['classUser' => $classUser]);
    }

    public function error()
    {
        $this->view->make();
        exit();
    }

    public function lesson()
    {
        $this->process(function () {
            // Check if user logged in to view this requested class
            $user = VSUserLoginHandler::check($this->lang->t('elearning_lesson_require_login', 'Bạn cần phải đăng nhập để xem bài giảng này'));

            $classLessonId = $this->request->vs(2);

            $modelClass       = VSModel::load($this->model, 'Class');
            $modelClassLesson = VSModel::load($this->model, 'ClassLesson');

            $classLesson      = $modelClassLesson->getItem($classLessonId);

            // if(!$classLesson->isStarted()) {
            //     throw new VSException('Bài học mà bạn đang xem chưa được mở, vui lòng quay lại vào lúc %s', 'elearning_class_lesson_not_started', $classLesson->startTime()->format('d/m/Y H:i:s'));
            // }

            if($classLesson->isExpired()) {
                throw new VSException('Bài học mà bạn muốn xem đã hết hạn để xem. Vui lòng lên hệ Quản trị viên để được hỗ trợ.', 'elearning_class_lesson_expired');
            }

            $class = $modelClass->getItem($classLesson->getClassId());
            // Check if requested class is existed
            if ($class->isExpiredStudent($user)) {
                throw new VSException('Thời gian học của bạn cho lớp <b>%s</b> đã hết hạn. Có thể bạn chưa đóng học phí hoặc việc đóng học phí của bạn đang chờ xử lý. Vui long liên hệ với quản trị viên để được hỗ trợ.', 'elearning_viewclass_expired_student', $class->getTitle());
            }

            $this->view->render('Elearning/lesson', [
                'class' => $class,
                'classLesson' => $classLesson
            ]);
        });
    }

    public function viewClass()
    {
        $this->process(function () {
            // Check if user logged in to view this requested class
            $user = VSUserLoginHandler::check($this->lang->t('elearning_viewclass_require_login', 'Bạn cần phải đăng nhập để vào lớp này'));

            $classId = $this->request->vs(2);
            $modelClass = VSModel::load($this->model, 'Class');
            $class      = $modelClass->getItem($classId);
            // Check if requested class is existed
            if ($class->isExpiredStudent($user)) {
                throw new VSException('Thời gian học của bạn cho lớp <b>%s</b> đã hết hạn. Có thể bạn chưa đóng học phí hoặc việc đóng học phí của bạn đang chờ xử lý. Vui long liên hệ với quản trị viên để được hỗ trợ.', 'elearning_viewclass_expired_student', $class->getTitle());
            }

            $this->view->render('Elearning/class.view', [
                'hasError' => $hasError,
                'class'    => $class,
            ]);
        });
    }

    public function myClasses()
    {
        $user = VSUserLoginHandler::check($this->lang->t('elearning_myclass_require_login', 'Bạn cần phải đăng nhập để xem danh sách lớp học của bạn'));

        $modelClass = VSModel::load($this->model, 'Class');
        $classes    = $modelClass->getByUser($user);

        $this->view->render('Elearning/class.mine', [
            'classes' => $classes,
        ]);
    }

    public function index()
    {
        $modelClass = VSModel::load($this->model, 'Class');
        $classes    = $modelClass->getAll([
            'limit' => VSSetting::s('elearning_public_index_class_limit', 12),
            'paging' => true
        ]);

        $this->view->make([
            'classes' => $classes,
        ]);

        // $user=VSUserLoginHandler::check();
        //
        // $classUser = $this->modelClass->getClassOfUser($user);
        //
        // $this->view->setTitle($this->lang->t($this->request->vs(0) . '_page_title', 'Lớp học trực tuyến'));
        // $this->view->setTitleTag($this->lang->t($this->request->vs(0) . '_page_title_tag', 'Lớp học trực tuyến') . $titleTagSuffix);
        // $this->view->setMetaDescription($this->lang->t($this->request->vs(0) . '_meta_description', 'Lớp học trực tuyến'));
        // $this->view->setMetaKeyword($this->lang->t($this->request->vs(0) . '_meta_keyword', 'Lớp học, đào tạo, trực tuyến'));
        //
        // $this->view->make(['class'=>$classUser]);
    }

    public function detail()
    {
        $classId = $this->request->vs(2);

        $user = VSUserLoginHandler::check();

        $classUser = $this->modelClass->getClassOfUser($user);
        if (!in_array($classId, array_keys($classUser))) {
            $this->view->render('elearning/detail', [
                'errors' => $this->lang->t('eleaning_not_in_class', 'Bạn chưa đăng ký lớp học này'),
            ]);
        }

        try {
            $class = $this->modelClass->getItem($classId);

            if ($class instanceof VSElearningClassEntity) {
                if (!$this->modelClass->isEnrolled($user, $class)) {
                    $this->view->render('elearning/input.Enroll', ['classid' => $classId]);

                }
                $lesson = $this->request->get('lesson');
                if (isset($lesson) && is_numeric($lesson)) {
                    $lessionDetail = $this->model->getItem($lesson);
                    $videoLesson   = VSFile::getInstance()->getRepresentative('elearning', [$lesson]);
                    $teacherId     = $lessionDetail->getTeacherId();
                    $teacher       = $this->modelUser->getItem($teacherId);
                }

                $this->view->setTitle($class->getTitle());
                $this->view->setTitleTag($class->getTitleTag() ? $class->getTitleTag() : $class->getTitle());
                $this->view->setMetaDescription($class->getMetaDescription());
                $this->view->setMetaKeyword($class->getMetaKeyword());

                $this->view->render('elearning/detail',
                    array('class'   => $class,
                        'teacher'       => $teacher,
                        'lessionDetail' => $lessionDetail,
                        'videoLesson'   => $videoLesson,
                    )
                );
            }

        } catch (Exception $e) {
            VSRedirect::to('elearning');
        }
    }

    public function postEnrollcode()
    {
        $enrollCode = $this->request->post('enroll_code');
        $classId    = $this->request->post('classid');

        $user = VSUserLoginHandler::check();
        try {
            $class = $this->modelClass->getItem($classId);
            if ($this->modelClass->checkInputEnrolled($user, $class, $enrollCode)) {
                VSRedirect::to('elearning/detail/' . $classId);
            } else {
                $errors[] = $this->lang->t('error_wrong_Enroll_Code', 'Mã vào lớp bạn nhập không đúng');

                VSAlert::setError($errors);
                $this->view->render('elearning/input.Enroll', ['classid' => $classId]);
            }

        } catch (Exception $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('elearning');
        }

    }
}
