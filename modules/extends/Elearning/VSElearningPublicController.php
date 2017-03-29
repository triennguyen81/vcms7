<?php
class VSElearningPublicController extends VSControllerPublic
{
	public function __construct()
    {
        parent::__construct();

        $this->model         = VSModel::getInstance()->load($this);
        $this->modelClass = VSModel::getInstance()->load($this->model,'ElearningClass');
        $this->modelUser     = VSModel::getInstance()->load('User');
    }

    public function index(){
    	
    	$user=$this->modelUser->getLoggedIn();
        if ($user === false) {
            $controller->setErrors($controller->lang->t('order_require_login', "Bạn cần phải đăng nhập để hoàn tất quá trình mua hàng"));
            VSSession::set('login_return', 'elearning');
            VSRedirect::to('user/login');
        }

    	$classUser = $this->modelClass->getClassOfUser($user);

        $this->view->make(array('class'=>$classUser));
	}

    public function detail(){
        $classId = $this->request->vs(2);
        $user = $this->modelUser->getLoggedIn();

        if($user === false){
            $controller->setErrors($controller->lang->t('order_require_login', "Bạn cần phải đăng nhập để hoàn tất quá trình mua hàng"));
            VSSession::set('login_return', 'elearning/detail/' . $classId);
            VSRedirect::to('user/login');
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

        $user = $this->modelUser->getLoggedIn();

        if($user === false){
            $controller->setErrors($controller->lang->t('order_require_login', "Bạn cần phải đăng nhập để hoàn tất quá trình mua hàng"));
            VSSession::set('login_return', 'elearning/detail/' . $classId);
            VSRedirect::to('user/login');
        }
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
}