<?php
/**
 * Class VSProjectBackendControler
 * @author BabyWolf (Tony Nguyen)
 */

class VSProjectBackendController extends VSControllerBackend
{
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
        $this->model = VSModel::getInstance()->load($this);
        $this->view->addNav($this->lang->t('project_nav',"Dự án"),'project');
    }

    public function postEdit()
    {
        if ($this->request->post('cancel')) {
            VSRedirect::to('helper');
            return;
        }

        $list = $this->model->getAll();
        $this->validate->filterRules(array(
            'list_content' => 'basic_tags',
        ));

        $data = $this->validate->run($this->request->post(), array(
            'list_title' => 'required',
            'list_path'  => 'required',
        ), false);

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('helper/index', array(
                'data' => $this->model->getEntity($this->request->post()),
                'list'    => $list,
                'edit'       => true,
                'paging'     => $paging,
            ));
            return;
        }

        $helperId = $this->request->post('list_id');

        try {
            $helper = $this->model->getItem($helperId);
            $this->model->edit($helperId, $data);
            $msg = sprintf($this->lang->t('project_edit_success', "Nội dung hướng dẫn %s (#%d) được cập nhật thành công"),
                $helper->getTitle(), $helperId);
            $this->setMessage($msg);
            VSRedirect::to('helper');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('helper/index', array(
                'data' => $data,
                'list'    => $list,
                'edit'       => true,
                'paging'     => $paging,
            ));
        }
    }

    public function edit()
    {
        $this->view->addNav($this->lang->t('project_nav_edit',"Chỉnh sửa"));
        $helperId = $this->request->vs(2);

        try {
            $helper  = $this->model->getItem($helperId);
            $list = $this->model->getAll();
            $paging  = $this->model->getPagingElements();
            $this->view->render('helper/index', array(
                'list'    => $list,
                'data' => $helper,
                'edit'       => true,
                'paging'     => $paging,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('helper');
        }
    }

    private function __getCircumstance() {
        return $status = array(
            'good' => $this->lang->t('project_circumstance_good',"Tốt"),
            'waccount' => $this->lang->t('project_circumstance_waccount',"Chờ Account"),
            'wrenew' => $this->lang->t('project_circumstance_wrenew',"Chờ yêu cầu duy trì"),
            'wmarketing' => $this->lang->t('project_circumstance_wmarketing',"Chờ Digital"),
            'deadline' => $this->lang->t('project_circumstance_deadline',"Cảnh báo deadline"),
            'late' => $this->lang->t('project_circumstance_late',"Trễ deadline"),
            'cancel' => $this->lang->t('project_circumstance_cancel',"Báo động rớt")
        );
    }

    private function __getStatus() {
        return $status = array(
            'plan' => $this->lang->t('project_status_plan',"Lên kế hoạch/Đề xuất"),
            'active' => $this->lang->t('project_status_active',"Đang triển khai"),
            'complete' => $this->lang->t('project_status_complete',"Đã hoàn thành"),
            'onhold' => $this->lang->t('project_status_onhold',"Đang tạm ngưng"),
            'cancel' => $this->lang->t('project_status_cancel',"Huỷ hợp đồng")
        );
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('project_nav_index',"Danh sách dự án"));

        $list = $this->model->getAll();
        $paging  = $this->model->getPagingElements();

        $this->view->make(array(
            'list' => $list,
            'paging' => $paging,
            'status' => $this->__getStatus(),
            'circumstance' => $this->__getCircumstance()
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'projects_name' => 'required',
            'projects_name' => 'required',
        ));

        $list = $this->model->getAll();
        $paging  = $this->model->getPagingElements();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data' => $this->model->getEntity($this->request->post()),
                'list'    => $list,
                'paging'     => $paging,
                'status' => $this->__getStatus(),
                'circumstance' => $this->__getCircumstance()
            ));
            return;
        }

        try {
            $data['projects_start_date'] = VSDatetime::getDateString(
                VSSetting::s('datetime_date_format','d/m/Y'),$data['projects_start_date']);
            $data['projects_end_date'] = VSDatetime::getDateString(
                VSSetting::s('datetime_date_format','d/m/Y'),$data['projects_end_date']);

            $this->model->add($data);
            $msg = $this->lang->t('project_add_success', "Thêm dự án mới thành công");
            $this->setMessage($msg);
            VSRedirect::to('project');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data' => $data,
                'list'    => $list,
                'paging'     => $paging,
                'status' => $this->__getStatus(),
                'circumstance' => $this->__getCircumstance()
            ));
        }
    }
}
