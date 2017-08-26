<?php
/**
 * Class VSNoteBackendController
 * @category Module
 * @package Note
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSNoteBackendController extends VSControllerBackend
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
        $this->modelList = VSModel::getInstance()->load($this->model,"List");
        $this->admin = VSAdmin::getInstance()->getAuthenticatedAdmin();

        $this->view->addNav($this->lang->t('project_nav',"Ghi chú"),'note');
    }

    public function postSave() {
        $data = $this->request->post();

        try {
            $this->model->add($data);
            VSAlert::setSuccess($this->lang->t('note_add_success', "Thêm ghi chú mới thành công!"));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('note');
    }

    public function postSaveGroup() {
        $name = $this->request->post('name');
        $result = array('status' => true);

        try {
            if(empty($name)) {
                throw new VSException("Tên danh mục không được rỗng",'note_add_list_empty');
            }

            $listId = $this->modelList->add(array('name' => $name));
            $list = $this->modelList->getItem($listId);
            $result['html'] = $this->view->render('Note/list', array(
                'lists' => array($list->getId() => $list)
            ), false);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function index()
    {
        $lists = $this->modelList->getAll();
        $currentList = $this->modelList->getDefault($this->admin->getId());
        $notes = $this->model->getAll();

        $this->view->make(array(
            'lists' => $lists,
            'currentList' => $currentList,
            'notes' => $notes
        ));
    }
}
