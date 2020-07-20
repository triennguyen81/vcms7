<?php
/**
 * Class VSNoteBackendController
 * @category Module
 * @package Note
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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
        $this->model = VSModel::load($this);
        $this->modelList = VSModel::load($this->model,'List');
        $this->admin = VSAdmin::getAuthenticated();

        $this->view->addNav($this->lang->t('note_nav','Ghi chú'),'note');
    }

    public function detail() {
        $noteId = $this->request->vs(2);
        
        try {
            $note = $this->model->getItem($noteId);
            if($note->getAdminId() != $this->admin->getId()) {
                throw new VSException('Bạn không thể xem được ghi chú của người khác','note_detail_not_owner');
            }
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->make([
            'note' => $note
        ]);
    }

    public function postSave() {
        $data = $this->request->post();

        try {
            $this->model->add($data);
            VSAlert::setSuccess($this->lang->t('note_add_success', 'Thêm ghi chú mới thành công!'));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('note/index/'.$this->request->vs(2));
    }

    public function postSaveGroup() {
        $name = $this->request->post('name');
        $result = ['status' => true];

        try {
            if(empty($name)) {
                throw new VSException('Tên danh mục không được rỗng','note_add_list_empty');
            }

            $listId = $this->modelList->add(['name' => $name]);
            $list = $this->modelList->getItem($listId);
            $result['html'] = $this->view->render('Note/list', [
                'lists' => [$list->getId() => $list]
            ], false);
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
        $listId = intval($this->request->vs(2));
        if(empty($listId)) {
            $currentList = $this->modelList->getDefault($this->admin->getId());
        }
        else {
            $currentList = $this->modelList->getItem($listId);
            if($currentList->getAdminId() != $this->admin->getId()) {
                VSAlert::setError($this->lang->t('note_view_list_not_owner', 'Bạn không thể xem danh sách ghi chú của người khác'));
                VSRedirect::to('note');
            }
        }

        $notes = $this->model->getAll([
            'paging' => true,
            'list' => $listId
        ]);

        $this->view->make([
            'lists' => $lists,
            'currentList' => $currentList,
            'notes' => $notes
        ]);
    }
}
