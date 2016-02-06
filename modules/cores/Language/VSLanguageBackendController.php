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

    public function postSearch() {
        $keyword = $this->request->post('lang_search_value');
        $langType = $this->request->post('lang_search_type');
        $langItems = array();

        try {
            $langItems = $this->model->searchValue($keyword,$langType);
        }
        catch (Exception $e) {
            $this->setErrors($e->getMessage());
            VSRedirect::to('language');
            return;
        }

        $getActive = $langType=='admin'?false:true;

        $languages = $this->model->getAll($getActive);

        $this->view->render('language/search',array(
            'languages' => $languages,
            'langitems' => $langItems,
            'keyword'   => $keyword
        ));
    }

    public function postDeleteItem() {
        $langItemKey = $this->request->post('key');
        $langType = $this->request->post('langtype');
        $languageId = $this->request->post('langid');

        $result = $this->model->deleteItem($langItemKey,$langType,$languageId);

        if(empty($result)) {
            echo 'false';
            return;
        }

        echo $this->lang->t('language_delete_item_success',"Xoá đoạn văn bản thành công: ").$langItemKey;
    }

    public function postSaveItem() {
        $languageId = $this->request->post('langid');
        $langType = $this->request->post('langtype');
        $langItemKey = $this->request->post('key');
        $langItemValue = $this->request->post('value');

        $result = $this->model->saveItem($langItemKey,$langItemValue,$languageId,$langType);

        if(empty($result)) {
            echo $this->lang->t('language_save_item_error',"Có lỗi xảy ra trong quá trình lưu đoạn văn bản");
            return;
        }

        echo $this->lang->t('language_save_item_success',"Đoạn văn bản đã được lưu thành công: ").$langItemKey;
    }

    public function viewGroup() {
        $langGroup = $this->request->get('group');
        $languageId = $this->request->get('languageid');
        $langType = $this->request->get('langtype');

        // Getting default language
        $defaultLangCode = $this->setting->s('global_admin_lang','vi');
        $defaultLanguage = $this->model->getLanguageByCode($defaultLangCode);

        if(empty($defaultLanguage)) {
            $this->setErrors($this->lang->t('language_no_default',"Ngôn ngữ mặc định với mã %s chưa tồn tại, vui lòng thay đổi mã mặc định trong cấu hình hoặc tạo ngôn ngữ với mã này"),$defaultLangCode);
            VSRedirect::to('language');
        }

        // Load language items of default language
        $defaultLangItems = $this->model->getItems($defaultLanguage->getId(),$langType,$langGroup);
        // Load language items of language want to edit
        $langItems = $this->model->getItems($languageId,$langType,$langGroup);
        $langItems = array_merge($defaultLangItems,$langItems);


        $this->view->render('language/item',array(
            'langgroup' => $langGroup,
            'langid' => $languageId,
            'langtype'  => $langType,
            'langitems' => $langItems
        ));
    }

    public function viewAdmin() {
        $languageId = $this->request->vs(2);
        $language = $this->model->getLanguage($languageId);

        // Getting default language
        $defaultLangCode = $this->setting->s('global_admin_lang','vi');
        $defaultLanguage = $this->model->getLanguageByCode($defaultLangCode);

        if(empty($defaultLanguage)) {
            $this->setErrors($this->lang->t('language_no_default',"Ngôn ngữ mặc định với mã %s chưa tồn tại, vui lòng thay đổi mã mặc định trong cấu hình hoặc tạo ngôn ngữ với mã này"),$defaultLangCode);
            VSRedirect::to('language');
        }

        $langGroups = $this->model->getGroups($defaultLanguage->getId(),'admin');
        // Load lang items of first group
        $firstGroup = current($langGroups);
        // Load language items of default language
        $defaultLangItems = $this->model->getItems($defaultLanguage->getId(),'admin',$firstGroup);
        // Load language items of language want to edit
        $langItems = $this->model->getItems($languageId,'admin',$firstGroup);
        $langItems = array_merge($defaultLangItems,$langItems);

        $this->view->render('language/view',array(
            'language' => $language,
            'langtype' => 'admin',
            'groups'   => $langGroups,
            'langitems'=> $langItems,
            'langgroup'=> $firstGroup,
            'langid'   => $languageId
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
