<?php
/**
 * Class VSLanguageBackendController
 */

class VSLanguageBackendController extends VSControllerBackend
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
    }

    public function viewAdmin() {
        $languageId = $this->request->vs(2);
        $language = $this->model->getLanguage($languageId);
        $langGroups = $this->model->getLangGroups($languageId,0);

        $this->view->render('language/view',array(
            'language' => $language,
            'groups' => $langGroups
        ));
    }

    public function delete() {
        $languageId = $this->request->vs(2);
        $languageItem = $this->model->getLanguage($languageId);
        $languages = $this->model->getAll();

        $errorMsg = "";
        if(!$languageItem) {
            $errorMsg = $this->lang->t('language_not_exist',"Ngôn ngữ mà bạn muốn thao tác không tồn tại");
            $this->setErrors($errorMsg);
            $this->view->render('language/index',array('languages' => $languages));
            return;
        }

        $menuTitle = $languageItem->getTitle();
        if(!$this->model->deleteMenu($languageId)) {
            $errorMsg = sprintf($this->lang->t('language_delete_error',"Có lỗi xảy ra trong quá trình xoá Ngôn ngữ %s (#%d)"),
                        $menuTitle,$languageItem->getId());
            $this->setErrors($errorMsg);
            $this->view->render('language/index',array('languages' => $languages));
            return;
        }

        $msg = sprintf($this->lang->t('language_delete_success',"Ngôn ngữ %s (#%d) đã được xoá thành công"),
                $menuTitle,$languageItem->getId());
        $this->setMessage($msg);
        VSRedirect::to('language');
    }

    public function postEdit() {
        if($this->request->post('cancel')) {
            VSRedirect::to('language');
            return;
        }

        $languageId = $this->request->post('languages_id');
        $languages = $this->model->getAll();
        $languageItem = $this->model->getLanguage($languageId);

        if(!$languageItem) {
            $errorMsg = $this->lang->t('language_not_exist',"Ngôn ngữ mà bạn thao tác không tồn tại");
            $this->setErrors($errorMsg);
            $this->view->render('language/index',array(
                            'languages'     => $languages
                        ));
            return;
        }

        $languageData = $this->validate->run($this->request->post(), array(
            'languages_name' => 'required',
            'languages_code' => 'required',
            'languages_native' => 'required'
		));
        if($languageData === false) {
            $this->setErrors($this->validate->getErrors($this));
			$this->view->render('language/index',array(
                'languagedata'  => $this->request->post(),
                'languages'     => $languages,
                'edit'      => true
            ));
            return;
        }

        if(!$this->model->edit($languageItem->getId(),$languageData)) {
            $errorMsg = $this->lang->t('language_update_error',"Có lỗi xảy ra trong quá trình cập nhật dữ liệu ngôn ngữ");
            $this->setErrors($errorMsg);
            $this->view->render('language/index',array(
                'languagedata'  => $languageData,
                'languages'     => $languages,
                'edit'      => true
            ));
            return;
        }

        $msg = sprintf($this->lang->t('language_edit_success',"Ngôn ngữ %s (#%d) được cập nhật thành công"),
                $languageItem->getName(),$languageItem->getId());
        $this->setMessage($msg);
        VSRedirect::to('language');
    }

    public function edit() {
        $languageId = $this->request->vs(2);
        $languages = $this->model->getAll();
        $languageItem = $this->model->getLanguage($languageId);

        if(!$languageItem) {
            $errorMsg = $this->lang->t('language_not_exist',"Language mà bạn thao tác không tồn tại");
            $this->setErrors($errorMsg);
            $this->view->render('language/index',array('languages' => $languges));
            return;
        }

        $this->view->render('language/index',array(
            'languages'     => $languages,
            'languagedata'  => $languageItem,
            'edit'      => true
        ));
    }

    public function index()
    {
        $languages = $this->model->getAll();

        $this->view->make(array('languages' => $languages));
    }

    public function postIndex() {
        $languageData = $this->validate->run($this->request->post(), array(
			'languages_name' => 'required',
            'languages_code' => 'required',
            'languages_native' => 'required'
		));

        $languages = $this->model->getAll();

        if ($languageData === false) {
            $this->setErrors($this->validate->getErrors($this));
			$this->view->make(array(
                'languagedata'  => $this->model->getEntity($this->request->post()),
                'languages'     => $languages
            ));
            return;
        }

        if(!$languageId = $this->model->add($languageData)) {
            $errorMsg = $this->lang->t('language_insert_error',"Có lỗi xảy ra trong quá trình thêm dữ liệu ngôn ngữ");
            $this->setErrors($errorMsg);
            $this->view->make(array(
                'languagedata'  => $this->model->getEntity($languageData),
                'languages'     => $languages
            ));
            return;
        }

        $msg = sprintf($this->lang->t('language_add_success',"Thêm ngôn ngữ %s thành công"),$this->model->getLanguage($languageId)->getName());
        $this->setMessage($msg);
        VSRedirect::to('language');
    }
}
