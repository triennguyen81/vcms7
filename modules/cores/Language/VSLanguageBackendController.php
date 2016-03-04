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

    public function change() {
        $url = $this->request->get('url');
        $languageId = $this->request->vs(2);

        try {
            $language = $this->model->getItem($languageId);
            VSSession::set('content_language_code',$language->getCode());
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to($url);
    }

    public function postSearch() {
        $keyword = $this->request->post('lang_search_value');
        $langType = $this->request->post('lang_search_type');
        $langItems = array();

        try {
            $langItems = $this->model->searchValue($keyword,$langType);
            $getActive = $langType=='admin'?false:true;

            $languages = $this->model->getAll($getActive);

            $this->view->render('language/search',array(
                'langtype'  => $langType,
                'languages' => $languages,
                'langitems' => $langItems,
                'keyword'   => $keyword
            ));
        }
        catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('language');
        }
    }

    public function postDeleteItem() {
        $langItemKey = $this->request->post('key');
        $langType = $this->request->post('langtype');
        $languageId = $this->request->post('langid');

        try {
            $this->model->deleteItem($langItemKey,$langType,$languageId);
            echo 'true';
        }
        catch (VSException $e) {
            echo $e->message();
        }
    }

    public function postSaveItem() {
        $languageId = $this->request->post('langid');
        $langType = $this->request->post('langtype');
        $langItemKey = $this->request->post('key');
        $langItemValue = $this->request->post('value');

        try {
            $this->model->saveItem($langItemKey,$langItemValue,$languageId,$langType);
            echo 'true';
        }
        catch (VSException $e) {
            echo $e->message();
        }
    }

    public function viewGroup() {
        $langGroup = $this->request->get('group');
        $languageId = $this->request->get('languageid');
        $langType = $this->request->get('langtype');

        try {
            // Getting default language
            $defaultLangCode = $this->setting->s('global_admin_lang','vi');
            $defaultLanguage = $this->model->getLanguageByCode($defaultLangCode);

            if(empty($defaultLanguage)) {
                $msg = sprintf($this->lang->t('language_no_default',"Ngôn ngữ mặc định với mã %s chưa tồn tại, vui lòng thay đổi mã mặc định trong cấu hình hoặc tạo ngôn ngữ với mã này"),$defaultLangCode);
                $this->view->render('language/error',array('error' => $msg));
                return;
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
        catch (VSException $e) {
            $this->view->render('language/error',array('error' => $e->message()));
        }
    }

    private function __viewLanguage($langType='admin') {
        $languageId = $this->request->vs(2);

        try {
            $language = $this->model->getItem($languageId);

            // Getting default language
            $defaultLangCode = $this->setting->s('global_admin_lang','vi');
            $defaultLanguage = $this->model->getLanguageByCode($defaultLangCode);

            if(empty($defaultLanguage)) {
                $this->setErrors($this->lang->t('language_no_default',"Ngôn ngữ mặc định với mã %s chưa tồn tại, vui lòng thay đổi mã mặc định trong cấu hình hoặc tạo ngôn ngữ với mã này"),$defaultLangCode);
                VSRedirect::to('language');
                return;
            }

            $langGroups = $this->model->getGroups($defaultLanguage->getId(),$langType);
            // Load lang items of first group
            $firstGroup = current($langGroups);

            // Load language items of default language
            $defaultLangItems = $this->model->getItems($defaultLanguage->getId(),$langType,$firstGroup);
            // Load language items of language want to edit
            $langItems = $this->model->getItems($languageId,$langType,$firstGroup);
            $langItems = array_merge($defaultLangItems,$langItems);

            $this->view->render('language/view',array(
                'language' => $language,
                'langtype' => $langType,
                'groups'   => $langGroups,
                'langitems'=> $langItems,
                'langgroup'=> $firstGroup,
                'langid'   => $languageId
            ));
        }
        catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('language');
        }
    }

    public function viewPublic() {
        $this->__viewLanguage('public');
    }

    public function viewAdmin() {
        $this->__viewLanguage();
    }

    public function disable() {
        $this->__setStatus();
    }

    public function enable() {
        $this->__setStatus(1);
    }

    private function __setStatus($status = 0) {
        $languageId = $this->request->get('language_id');

        try {
            $this->model->setStatus($languageId, $status);
            echo 'true';
        }
        catch (VSException $e) {
            echo $e->message();
        }
    }

    public function delete() {
        $languageId = $this->request->vs(2);

        try {
            $languageItem = $this->model->getItem($languageId);
            $langName = $languageItem->getName();
            $this->model->deleteLanguage($languageId);
            $msg = sprintf($this->lang->t('language_delete_success',"Ngôn ngữ %s (#%d) đã được xoá thành công"),
                    $langName,$languageId);
            $this->setMessage($msg);
        }
        catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('language');
    }

    public function postEdit() {
        if($this->request->post('cancel')) {
            VSRedirect::to('language');
            return;
        }

        $languages = $this->model->getAll();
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

        $languageId = $this->request->post('languages_id');
        try {
            $languageItem = $this->model->getItem($languageId);
            $this->model->edit($languageItem->getId(),$languageData);

            $msg = sprintf($this->lang->t('language_edit_success',"Ngôn ngữ %s (#%d) được cập nhật thành công"),
                    $languageItem->getName(),$languageItem->getId());
            $this->setMessage($msg);
            VSRedirect::to('language');
        }
        catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('language/index',array(
                'languagedata'  => $languageData,
                'languages'     => $languages,
                'edit'      => true
            ));
        }
    }

    public function edit() {
        $languageId = $this->request->vs(2);

        try {
            $languageItem = $this->model->getItem($languageId);
            $languages = $this->model->getAll();
            $this->view->render('language/index',array(
                'languages'     => $languages,
                'languagedata'  => $languageItem,
                'edit'      => true
            ));
        }
        catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('language');
        }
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

        try {
            $languageId = $this->model->add($languageData);
            $language = $this->model->getItem($languageId);
        }
        catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'languagedata'  => $this->model->getEntity($languageData),
                'languages'     => $languages
            ));
            return;
        }

        $msg = sprintf($this->lang->t('language_add_success',"Thêm ngôn ngữ %s thành công"),
            $language->getName());
        $this->setMessage($msg);
        VSRedirect::to('language');
    }
}
