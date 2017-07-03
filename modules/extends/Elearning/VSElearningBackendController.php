<?php
/**
 * Class VSElearningBackendController
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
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
        $this->model                      = VSModel::getInstance()->load($this);
        $this->modelCategory              = VSModel::getInstance()->load("VSCategoryModel");
        $this->modelClass              = VSModel::getInstance()->load($this->model,"Class");
        $this->modelExercise              = VSModel::getInstance()->load($this->model,"Exercise");
        $this->modelCategory->dataSetting = VSSetting::s('elearning_category_data', 0);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Đào tạo trực tuyến'), $link);
    }

    // public function postMultiUpdateClasses() {
    //     $this->postMultiUpdate('/classes', $this->modelClass);
    // }

    // public function postMultiUpdateExcercises() {
    //     $this->postMultiUpdate('/exercises', $this->modelExercise);
    // }
    public function postUpdateLimit(){
        $userId=$this->request->post('id');
        $classId=$this->request->post('classId');
        $date=$this->request->post('date');

        $result=$this->modelClass->updateLimit($classId,$userId,$date);
        $response = array('result' => $result);
        VSJson::response($response);
    }


    public function postSearchClass() {
        $paramsString = VSUrl::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/searchclass&' . $paramsString);
    }

    public function searchClass()
    {
        $title = $this->request->get('title');
        // Other filters
        $extra = array(
            'from'   => $this->request->get('from'),
            'to'     => $this->request->get('to')
        );
        try {
            
            $classes = $this->modelClass->search($title, array(), $extra);
            

            $this->view->renderWithFile('elearning/classes', array(
                'classes'      => $classes,                
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('elearning/classes');
        }
    }
    /**
     * Action called when select product to add to a bundle option.
     */
    public function postSelectListExercise()
    {

        $itemIds = $this->request->post('chkId');
        $items   = $this->modelExercise->getByIds($itemIds);

        $customTemplate = $this->request->post('template');
        if (empty($customTemplate)) {
            $template = 'Elearning/list.exercise';
        } else {
            $template = $customTemplate;
        }

        $articleImgs = VSFile::getInstance()->getRepresentative('exercise', VSArray::keys($items));

        $this->view->render($template, array(
            'items'       => $items,
            'articleImgs' => $articleImgs,
            'ajax'        => true,
        ));
    }

    /**
     * Listing Exercise action to add to somewhere (an HTML container).
     */
    public function selectListExercise()
    {
        $containerId = $this->request->get('containerExerciseId');

        $filters               = $this->request->get();
        $filters['ignore_ids'] = $this->request->get('ignore_exercise_ids');

        try {
            $exercise   = $this->modelExercise->getAll($filters);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $exerciseImgs = VSFile::getInstance()->getRepresentative('exercise', array_keys($exercise));

        $this->view->render('Elearning/list.select', array(
            'exercise'    => $exercise,
            'exerciseImgs' => $exerciseImgs,
            'containerId' => $containerId,
            'filters'     => $filters,
        ));
    }

    public function editExercises(){
        $id = intval($this->request->vs(2));


        try {
            $exercise=$this->modelExercise->getItem($id);
            
            // Get teachers
            $modelUser = VSModel::getInstance()->load("User");
            $users     = $modelUser->getByGroupId(VSSetting::s('elearning_teacher_group_id', 1));

            $arrData = array(
                'teachers'     => $users,
                'exercise'        => $exercise,
                'edit'         => true
            );

            $this->view->renderWithFile('Elearning/exercises.form', $arrData, $exercise->getId());
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postMultiUpdateExercise()
    {
        parent::postMultiUpdate('/exercises',$this->modelExercise);
    }

    public function deleteExercise(){

        $itemId      = $this->request->vs(2);

         try{
            $title = $this->lang->t('global_object', "Đối tượng");
            $this->modelExercise->remove($itemId);
            $msg = sprintf($this->lang->t('elearning_class_delete_success', "%s (#%d) đã được xoá thành công"),$title, $itemId);
            $this->setMessage($msg);
         } catch (VSException $e) {
            $this->setErrors($e->message());
        }
         VSRedirect::to(VSRequest::referrer());
    }

    public function deleteExerciseObjects(){

        $classId   = $this->request->vs(2);
        $exerciseId  = $this->request->get('item_id');
        $exerciseObject  = $this->request->get('item_type');

        $response = array('result' => true, 'message' => 'Xoá bài tập liên quan thành công!');
        if(!isset($classId) || is_null($classId))
        {
           VSJson::response($response);
        }

        try {
            $this->modelExercise->removeFromItem($exerciseObject, $classId, $exerciseId);
            $response['message'] = $this->lang->t('elearning_delete_exercise_success', "Xoá bài tập liên quan thành công!");
        } catch (VSException $e) {
            $response['result']  = false;
            $response['message'] = $e->message();
        }

        VSJson::response($response);
    }
    public function statusExercise(){
        $itemId = $this->request->get('item_id');
        $status = $this->request->get('status');
        $value=0;
        if($status=='enable')
            $value=1;
        $result = array(
            'status' => true,
            'message' => $this->lang->t('global_disable_success',"Chuyển sang trạng thái vô hiệu hóa thành công")
        );


        try {
            $this->modelExercise->setStatus($itemId, $value);
            if($value == 1) {
                $result['message'] = $this->lang->t('global_enable_success',"Chuyển sang trạng thái kích hoạt thành công");
            }
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postSaveExercise()
    {
        $exercise = $this->_checkRequestId($this->modelExercise);

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);
        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                if ($exercise instanceof VSEntity) {
                    $this->modelExercise->edit($exercise->getId(), $data);
                    $exerciseId = $exercise->getId();
                    $msg         = sprintf($this->lang->t('elearning_edit_exercise_success', "Bài tập %s (#%d) được cập nhật thành công!"), $title, $id);
                } else {
                    $exerciseId = $this->modelExercise->add($data);
                    $msg         = $this->lang->t('elearning_add_exercise_success', "Thêm Bài tập mới thành công!");
                }

                if ($exerciseId) {
                    if ($fileIds = $this->request->post('hd_file_elearning_ids')) {
                        VSFile::getInstance()->addData($fileIds, 'exercise', $exerciseId);
                    }
                }

                $this->setMessage($msg);
                VSRedirect::to('elearning/exercises' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $this->setErrors($errors);
            $this->view->renderWithFile('Elearning/exercises.form', array(
                'exercise'     => $this->model->parseEntity($data),
            ));
        }
    }
    public function createExercise() {
        // Get teachers
        $modelUser = VSModel::getInstance()->load("User");
        $users     = $modelUser->getByGroupId(VSSetting::s('elearning_teacher_group_id', 1));

        $this->view->renderWithFile('Elearning/exercises.form',array(
            'teachers' => $users
        ));
    }

    public function exercises(){
        $exercises=$this->modelExercise->getAll();

        $teacherIds = array();
        foreach ($exercises as $lesson) {
            $teacherIds[] = intval($lesson->getTeacherId());
        }
        $teacherIds  = VSArray::unique($teacherIds);
        $userModel = VSModel::getInstance()->load('User');
        $teachers    = $userModel->getByIds($teacherIds);

        $articleImgs = VSFile::getInstance()->getRepresentative('exercise', VSArray::keys($exercises));
        $this->view->make(array(
            'exercises' => $exercises,
            'listFiles' => $articleImgs,
            'teachers' => $teachers,
        ));
    }

    /**
     * Action called when select product to add to a bundle option.
     */
    public function postSelectList()
    {

        $itemIds = $this->request->post('chkId');
        $items   = $this->model->getByIds($itemIds);

        $customTemplate = $this->request->post('template');
        if (empty($customTemplate)) {
            $template = 'Elearning/list.lessons';
        } else {
            $template = $customTemplate;
        }

        $articleImgs = VSFile::getInstance()->getRepresentative('Elearning', VSArray::keys($items));

        $this->view->render($template, array(
            'items'       => $items,
            'articleImgs' => $articleImgs,
            'ajax'        => true,
        ));
    }

    /**
     * Listing products action to add to somewhere (an HTML container).
     */
    public function selectList()
    {
        $containerId = $this->request->get('containerId');

        $filters               = $this->request->get();
        $filters['ignore_ids'] = $this->request->get('ignore_lesson_ids');

        try {
            $lessons   = $this->model->getAll($filters);
            // $categories = $this->modelCategory->getModuleCategories('Article');

            $teacherIds = array();
            foreach ($lessons as $lesson) {
                $teacherIds[] = intval($lesson->getTeacherId());
            }
            $teacherIds  = VSArray::unique($teacherIds);
            $userModel = VSModel::getInstance()->load('User');
            $teachers    = $userModel->getByIds($teacherIds);

            $categories = $this->modelCategory->getModuleCategories('Elearning');
            $modelCategoryObject = VSModel::getInstance()->load($this->modelCategory,"Object");
            $modelCategoryObject->loadCategoriesForItems($lessons,$categories);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $lessonImgs = VSFile::getInstance()->getRepresentative('Elearning', array_keys($lessons));

        $this->view->render('Elearning/list.select', array(
            'lessons'    => $lessons,
            'lessonImgs' => $lessonImgs,
            'teachers' => $teachers,
            'containerId' => $containerId,
            // 'categories'  => $categories,
            'filters'     => $filters,
        ));
    }

    public function postMultiUpdateClass()
    {
        parent::postMultiUpdate('/classes',$this->modelClass);
    }

    public function postSaveClass() {
        $modelClass = VSModel::getInstance()->load($this->model,"Class");
        $class = $this->_checkRequestId($modelClass);

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
            // 'teacher_ids' => 'required',
            // 'lesson_ids' => 'required'
        ), false);

        $errors = array();

        if($data === false) $errors = $this->validate->getErrors($this);

        if(empty($errors)) {
            try {
                // Date & time parsing
                // If register date is empty, set it ten days after current day
                if(empty($data['register_date'])) $data['register_date'] = date('Y-m-d',time()+10*86400);
                $data['register_date']=$this->__formatDate($data['register_date']);
                $data['register_time'] = $data['register_date']." ".$data['register_time'].":00";

                // If start date is empty, set it fifteen days after current day
                if(empty($data['start_date'])) $data['start_date'] = date('Y-m-d',time()+15*86400);
                $data['start_date']=$this->__formatDate($data['start_date']);
                $data['start_time'] = $data['start_date']." ".$data['start_time'].":00";

                // If end date is zero, make end time zero, mean no closed time
                if(empty($data['end_date'])) {
                    $data['end_date'] = date('Y-m-d',0)." 00:00:00";
                }
                else {
                    $data['end_date']=$this->__formatDate($data['end_date']);
                    $data['end_time'] = $data['end_date']." ".$data['end_time'].":00";
                }

                if($class === false) {
                    $data['status']=1;
                    $modelClass->add($data);
                    $msg = $this->lang->t('elearning_add_class_success', "Lớp học được thêm thành công");
                }
                else {
                    $modelClass->edit($class->getId(), $data);
                    $msg = sprintf($this->lang->t('elearning_edit_class_success', "Lớp học %s (#%d) được cập nhật thành công!"), $class->getTitle(), $class->getId());
                }

                $this->setMessage($msg);
                VSRedirect::to('elearning/classes' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            }
            catch(VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            $this->setErrors($errors);
            $modelUser = VSModel::getInstance()->load("User");
            $users     = $modelUser->getByGroupId(VSSetting::s('elearning_teacher_group_id', 1));

            $this->view->render('Elearning/class.form',array(
                'teachers' => $users
            ));

        }
    }
    private function __formatDate($date){
        $dt = VSDatetime::createFromFormat('d/m/Y',$date); 
        return $dt->format('Y-m-d');
    }
    public function createClass() {
        // Get teachers
        $modelUser = VSModel::getInstance()->load("User");
        $users     = $modelUser->getByGroupId(VSSetting::s('elearning_teacher_group_id', 1));

        $this->view->render('Elearning/class.form',array(
            'teachers' => $users
        ));
    }

    public function classes() {
        $modelClass = VSModel::getInstance()->load($this->model,"Class");

        $classes = $modelClass->getAll();
        $this->view->make(array(
            'classes' => $classes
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
        $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));
        // Get teachers
        $modelUser = VSModel::getInstance()->load("User");
        $users     = $modelUser->getByGroupId(VSSetting::s('elearning_teacher_group_id', 1));

        $this->view->renderWithFile('Elearning/form', array(
            'teachers'   => $users,
            'categories' => $categories,
        ));
    }

    public function index()
    {
        $filters = VSArray::removeKeys($this->request->get(),array('page','vs'));

        $lessons = $this->model->getAll($filters);

        $teacherIds = array();
        foreach ($lessons as $lesson) {
            $teacherIds[] = intval($lesson->getTeacherId());
        }
        $teacherIds  = VSArray::unique($teacherIds);
        $userModel = VSModel::getInstance()->load('User');
        $teachers    = $userModel->getByIds($teacherIds);

        $categories = $this->modelCategory->getModuleCategories('Elearning');
        $modelCategoryObject = VSModel::getInstance()->load($this->modelCategory,"Object");
        $modelCategoryObject->loadCategoriesForItems($lessons,$categories);

        $this->view->make(array(
            'lessons'      => $lessons,
            'filters' => $filters,
            'teachers'   => $teachers,
            'listFiles' => VSFile::getInstance()->getRepresentative('elearning', VSArray::keys($lessons)),
        ));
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
                if ($lesson instanceof VSEntity) {
                    $this->model->edit($lesson->getId(), $data);
                    $elearningId = $lesson->getId();
                    $msg         = sprintf($this->lang->t('elearning_edit_success', "Bài giảng %s (#%d) được cập nhật thành công!"), $title, $id);
                } else {
                    $elearningId = $this->model->add($data);
                    $msg         = $this->lang->t('elearning_add_success', "Thêm Bài giảng mới thành công!");
                }
                if ($elearningId) {
                    if($data['exercise_ids'] && $data['end_times_exercise']){
                        $data_exercise = array_combine($data['exercise_ids'], $data['end_times_exercise']);
                        $this->modelExercise->removeFromItem('lesson',$elearningId);
                        $this->modelExercise->addToItems('lesson',$elearningId, $data_exercise);
                    }
                    if ($fileIds = $this->request->post('hd_file_elearning_ids')) {
                        VSFile::getInstance()->addData($fileIds, 'elearning', $elearningId);
                    }
                }

                $this->setMessage($msg);
                VSRedirect::to('elearning' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));
            $this->setErrors($errors);
            $this->view->renderWithFile('Elearning/form', array(
                'lesson'     => $this->model->parseEntity($data),
                'categories' => $categories,
            ));
        }
    }

     public function postSearch() {
        $paramsString = VSUrl::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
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

            $list = $this->model->search($title, array(), $extra);

            $adminModel = VSModel::getInstance()->load('Admin');
            if (!empty($list)) {
                // Get authors
                $authorIds = array();
                foreach ($list as $elearning) {
                    $authorIds[] = intval($elearning->getAuthorId());
                }
                $authorIds = array_unique($authorIds);
                $authors   = $adminModel->getAdmins($authorIds);
            }

            $users = $adminModel->getAll(true);

            $this->view->renderWithFile('elearning/index', array(
                'list'      => $list,
                'authors'   => $authors,
                'users'     => $users,
                'listFiles' => VSFile::getInstance()->getRepresentative('elearning', array_keys($list)),
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('elearning');
        }
    }

    public function edit()
    {
        $lesson = $this->_checkRequestId();

        try {
            $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));
            // Get teachers
            $modelUser = VSModel::getInstance()->load("User");
            $users     = $modelUser->getByGroupId(VSSetting::s('elearning_teacher_group_id', 1));

            $arrData = array(
                'categories' => $categories,
                'lesson'     => $lesson,
                'teachers'   => $users,
                'listFiles'  => VSFile::getInstance()->getDataByListIds('elearning', $lesson->getId()),
                'edit'       => true
            );

            $this->view->renderWithFile('Elearning/form', $arrData, $lesson->getId());
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function editClass()
    {
        $id = intval($this->request->vs(2));
        try {
            $class=$this->modelClass->getItem($id);
            $userIds=$this->modelClass->getUserById($id);
            $enRolls=$this->modelClass->getEnrollUsers($class->getId(),$userIds);
            $limits=$this->modelClass->getLimitUsers($class->getId(),$userIds);
            // Get teachers
            $modelUser = VSModel::getInstance()->load("User");
            $users     = $modelUser->getByGroupId(VSSetting::s('elearning_teacher_group_id', 1));
            $articleImgs = VSFile::getInstance()->getRepresentative('Elearning', VSArray::keys($class->lessons()));

            $arrData = array(
                'teachers'     => $users,
                'class'        => $class,
                'articleImgs'  => $articleImgs,
                'enRolls'    => $enRolls,
                'limits'    => $limits
            );

            $this->view->renderWithFile('Elearning/class.form', $arrData, $class->getId());
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }
    public function deleteClass(){

        $itemId      = $this->request->vs(2);

         try{
            $title = $this->lang->t('global_object', "Đối tượng");
            $this->modelClass->remove($itemId);
            $msg = sprintf($this->lang->t('elearning_class_delete_success', "%s (#%d) đã được xoá thành công"),$title, $itemId);
            $this->setMessage($msg);
         } catch (VSException $e) {
            $this->setErrors($e->message());
        }
         VSRedirect::to(VSRequest::referrer());
    }
    public function deleteLesson()
    {
        $classId   = $this->request->vs(2);
        $lessonId  = $this->request->get('item_id');

        $response = array('result' => true, 'message' => '');

        try {
            $this->modelClass->deleteLesson($classId, $lessonId);
            $response['message'] = $this->lang->t('elearning_delete_lesson_success', "Xoá bài giảng liên quan thành công!");
        } catch (VSException $e) {
            $response['result']  = false;
            $response['message'] = $e->message();
        }

        VSJson::response($response);
    }
    public function statusClass(){
        $itemId = $this->request->get('item_id');
        $status = $this->request->get('status');
        $value=0;
        if($status=='enable')
            $value=1;

        $result = array(
            'status' => true,
            'message' => $this->lang->t('global_disable_success',"Chuyển sang trạng thái vô hiệu hóa thành công")
        );


        try {
            $this->modelClass->setStatus($itemId, $value);
            if($value == 1) {
                $result['message'] = $this->lang->t('global_enable_success',"Chuyển sang trạng thái kích hoạt thành công");
            }
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    /**
     * Listing user for admin add to class (an HTML container).
     */
    public function listUser()
    {
        $containerId = $this->request->get('containerUserId');

        // $filters               = $this->request->get();
        $filters['ignore_ids'] = $this->request->get('ignore_user_ids');
        try {
            // Get student
            $modelUser = VSModel::getInstance()->load("User");
            $users     = $modelUser->getAll($filters);

        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->render('Elearning/list.user', array(
            'users' => $users,
            'containerId' => $containerId
        ));
    }

    public function postListUser()
    {
        $itemIds = $this->request->post('chkId');
        $modelUser = VSModel::getInstance()->load("User");
        $items   = $modelUser->getByIds($itemIds);

        $this->view->render('Elearning/list.users', array(
            'items'       => $items,
            'ajax'        => true,
        ));
    }

    public function deleteUser()
    {
        $classId   = $this->request->vs(2);
        $userId  = $this->request->get('item_id');

        $response = array('result' => true, 'message' => '');

        try {
            $this->modelClass->deleteUser($classId, $userId);
            $response['message'] = $this->lang->t('elearning_delete_user_success', "Xoá user liên quan thành công!");
        } catch (VSException $e) {
            $response['result']  = false;
            $response['message'] = $e->message();
        }

        VSJson::response($response);
    }

    public function sendEmail(){
        $classId = $this->request->vs(2);
        $response = array('result' => true, 'message'=>'Send email cho học viên thành công');
        $class = $this->modelClass->getItem($classId);

        if($class) {
            $arr_user_class = $this->modelClass->getUserById($classId);
            if(is_array($arr_user_class) && count($arr_user_class)){
                $modelUser = VSModel::getInstance()->load('User');
                $users=$modelUser->getByIds( $arr_user_class);
                $enroll_code = $this->modelClass->getEnrollUsers($classId,$arr_user_class);

                foreach($users as $key=>$val ){
                    try{
                        $data = array(
                            'enroll_code' => $enroll_code[$val->getId()],
                            'user'        => $val,
                            'class'       => $class
                        );
                        $mail = VSMail::getInstance();
                        $mail->setTo($val->getEmail(), VSSetting::s('contact_admin_name', 'BQT Website'));
                        $mail->setSubject('Send mã vào lớp');
                        $mail->setMessage($this->view->render('Elearning/send.email', $data, false));
                        $mail->send();
                   } catch (VSException $e){
                        $response = array('result' => false, 'message'=>'Send email không thành công');
                   }
                }
            } else {
                $response = array('result' => false, 'message'=>'Chưa có học viên trong lớp học');
            }
        } else {
            $response = array('result' => false, 'message'=>'Lớp học này không tồn tại');
        }

        VSJson::response($response);
    }
}
