<?php
class VSElearningPublicController extends VSControllerPublic
{
	public function __construct()
    {
        parent::__construct();

        $this->model         = VSModel::getInstance()->load($this);
        $this->modelClass = VSModel::getInstance()->load($this->model,'ElearningClass');
        $this->modelExercise = VSModel::getInstance()->load($this->model,'ElearningExercise');
        $this->modelUser     = VSModel::getInstance()->load('User');
    }

    public function exerciseDetail(){
        $user=$this->__checkUser();

        try{
            $id=intval(VSRequest::vs(2)); 
            $exercise=$this->modelExercise->getItem($id);
            $teacher=$this->modelUser->getItem($exercise->getTeacherId());

            $this->view->setTitle($exercise->getTitle());
            $this->view->setTitleTag($exercise->getTitle(). $titleTagSuffix);
            $this->view->setMetaDescription($exercise->getTitle());
            $this->view->setMetaKeyword($exercise->getTitle());

            $this->view->render('elearning/exercise.detail',array(
                'exercise'=>$exercise,
                'teacher' =>$teacher
            ));
        }catch(Exception  $e){
            VSRedirect::to('elearning');
        }

    }

    public function exerciseGroup(){
       
        $user=$this->__checkUser();

        try{
            $id=intval(VSRequest::vs(2));
            $class=$this->modelClass->getItem($id);

            if($class){
                $exercises = $this->modelExercise->getExerciseObjects('class',array($id));
                  
                $this->view->setTitle($class->getTitle());
                $this->view->setTitleTag($class->getTitle(). $titleTagSuffix);
                $this->view->setMetaDescription($class->getTitle());
                $this->view->setMetaKeyword($class->getTitle());

                $this->view->render('elearning/exercise.group',array('exercises'=>$exercises));
            }else{

            }
        }catch(Exception  $e){
            VSRedirect::to('elearning');
        }
    }   

    public function exercises(){

        $user=$this->__checkUser();

        $classUser = $this->modelClass->getClassOfUser($user);
        $this->view->setTitle($this->lang->t($this->request->vs(0) . "exercise_groups_page_title", 'Nhóm bài tập'));
        $this->view->setTitleTag($this->lang->t($this->request->vs(0) . "exercise_groups_page_title_tag", 'Nhóm bài tập') . $titleTagSuffix);
        $this->view->setMetaDescription($this->lang->t($this->request->vs(0) . 'exercise_groups_meta_description', 'Nhóm bài tập'));
        $this->view->setMetaKeyword($this->lang->t($this->request->vs(0) . 'exercise_groups_meta_keyword', 'Nhóm bài tập, trực tuyến'));

        
        $this->view->render('elearning/exercise',array('classUser'=>$classUser));
    }

    public function index(){
    	
    	$user=$this->__checkUser();

    	$classUser = $this->modelClass->getClassOfUser($user);

        $this->view->setTitle($this->lang->t($this->request->vs(0) . "_page_title", 'Lớp học trực tuyến'));
        $this->view->setTitleTag($this->lang->t($this->request->vs(0) . "_page_title_tag", 'Lớp học trực tuyến') . $titleTagSuffix);
        $this->view->setMetaDescription($this->lang->t($this->request->vs(0) . '_meta_description', 'Lớp học trực tuyến'));
        $this->view->setMetaKeyword($this->lang->t($this->request->vs(0) . '_meta_keyword', 'Lớp học, đào tạo, trực tuyến'));

        $this->view->make(array('class'=>$classUser));
	}

    public function detail(){
        $classId = $this->request->vs(2);

        $user=$this->__checkUser();

        $classUser = $this->modelClass->getClassOfUser($user);
        if(!in_array($classId, array_keys($classUser))){
            $this->view->render('elearning/detail',array('errors'=>$this->lang->t('eleaning_not_in_class','Bạn chưa đăng ký lớp học này')));
        }

        try{
            $class = $this->modelClass->getItem($classId);

            if($class instanceof VSElearningClassEntity){
               if(!$this->modelClass->isEnrolled($user, $class)){
                 $this->view->render('elearning/input.Enroll', array('classid'=>$classId));

               }
               $lesson = $this->request->get('lesson');
               if(isset($lesson) && is_numeric($lesson)){
                    $lessionDetail = $this->model->getItem($lesson);
                    $videoLesson = VSFile::getInstance()->getRepresentative('elearning', array($lesson));
                    $teacherId = $lessionDetail->getTeacherId();
                    $teacher = $this->modelUser->getItem($teacherId);                   
               }

                $this->view->setTitle($lessionDetail->getTitle());
                $this->view->setTitleTag($lessionDetail->getTitleTag() ? $product->getTitleTag() : $product->getTitle());
                $this->view->setMetaDescription($lessionDetail->getMetaDescription());
                $this->view->setMetaKeyword($lessionDetail->getMetaKeyword());

               $this->view->render('elearning/detail',
                array('class' =>$class,
                    'teacher' => $teacher, 
                    'lessionDetail'=>$lessionDetail,
                    'videoLesson' => $videoLesson
                    )
                );
            }
            
        }catch(Exception  $e){
            VSRedirect::to('elearning');
        }
    }

    public function postEnrollcode(){
        $enrollCode = $this->request->post('enroll_code');
        $classId = $this->request->post('classid');

        $user=$this->__checkUser();
        try{
            $class = $this->modelClass->getItem($classId);
            if($this->modelClass->checkInputEnrolled($user, $class, $enrollCode)){
                VSRedirect::to('elearning/detail/' . $classId);
            } else {
                $errors[] = $this->lang->t('error_wrong_Enroll_Code', "Mã vào lớp bạn nhập không đúng");

                $this->setErrors($errors);
                $this->view->render('elearning/input.Enroll', array('classid'=>$classId));
            }

        } catch(Exception $e){
            $this->setErrors($e->message());
            VSRedirect::to('elearning');
        }
       
    }

    private function __checkUser(){
        $user = $this->modelUser->getLoggedIn();

        if($user === false){
            $controller->setErrors($controller->lang->t('order_require_login', "Bạn cần phải đăng nhập để hoàn tất quá trình mua hàng"));
            VSSession::set('login_return', 'elearning/detail/' . $classId);
            VSRedirect::to('user/login');
        }
        return $user;
    }
}