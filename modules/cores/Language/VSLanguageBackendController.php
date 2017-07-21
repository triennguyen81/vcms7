<?php
/**
 * Class VSLanguageBackendController
 * @category Module
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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

        $title = $this->lang->t('language_nav', "Quản lý ngôn ngữ");
        $this->view->addNav($title, 'language');
    }

    private function __importItem($node, $type, $language, $languageType, $importType)
    {
        $languageItem = new VSLanguageItem();
        $languageItem->setLanguageId($language->getId());
        $languageItem->setLangPath(VS_LANG_PATH . $type . DS . strtolower($language->getCode()) . DS);
        $languageItem->setLangType($type);

        $fieldPrefix = 'lang_items';

        foreach ($node as $item) {
            // If import type is 0 or 1, just using set function
            if ($importType < 2) {
                $languageItem->set($item->key->__toString(), $item->value->__toString());
                continue;
            }

            $languageItem->getText($item->key->__toString(), $item->value->__toString());
        }
    }

    public function postImport()
    {
        // Getting submit data
        $languageId   = $this->request->post('language_id');
        $file         = $this->request->files('import_file');
        $importType   = $this->request->post('import_type');
        $languageType = $this->request->post('language_type');

        try {
            $language = $this->model->getItem($languageId);

            // Empty language if import type is 0
            if ($importType == 0) {
                $this->model->emptyLanguage($languageId);
            }

            $xml         = VSXML::read($file['tmp_name']);
            $adminItems  = $xml->data->language->admin->items->languageitem;
            $publicItems = $xml->data->language->public->items->languageitem;

            $languageItem = new VSLanguageItem();

            // Importing admin type
            if ($languageType != 2) {
                $this->__importItem($adminItems, 'admin', $language, $languageType, $importType);
            }
            // Importing public type
            if ($languageType != 1) {
                $this->__importItem($publicItems, 'public', $language, $languageType, $importType);
            }

            $msg = sprintf($this->lang->t('language_import_success', "Ngôn ngữ %s đã được cập nhật dữ liệu thành công"), $language->getName());
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('language');
    }

    public function export()
    {
        try {
            // Initialize xml document
            $xml = VSXML::create();
            $xml->addDocumment("Language data");
            $xml->addImportAction("language/import", "Import Language");
            $xml->addModule($this);

            // Getting language
            $languageId = $this->request->vs(2);
            $language   = $this->model->getItem($languageId);

            // Add language data
            $languageNode = $xml->addVSEntity($language);

            $public      = $languageNode->addChild("public");
            $publicItems = $public->addChild("items");

            $admin      = $languageNode->addChild("admin");
            $adminItems = $admin->addChild("items");

            // Getting items
            $items = $this->model->getLanguageItems($languageId);
            foreach ($items as $key => $item) {
                if ($item->getType()) {
                    $xml->addVSEntity($item, $publicItems);
                } else {
                    $xml->addVSEntity($item, $adminItems);
                }
            }
            // Just for testing xml document structure & data
            // $xml->output();
            $filename = "language." . $language->getCode() . date(".Y-m-d.His", time());
            $xml->download($filename);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('language');
        }
    }

    public function postQuickEdit()
    {
        $key   = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $this->lang->set($key, $value);
            $value = $this->lang->t($key);
            VSJson::response(array('value' => $value));
        } catch (VSException $e) {
            VSJson::response(array('status' => 'error', 'msg' => $e->message()));
        }
    }

    public function change()
    {
        $url        = $this->request->get('url');
        $languageId = $this->request->vs(2);

        try {
            $language = $this->model->getItem($languageId);
            VSSession::set('content_language_code', $language->getCode());
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to($url);
    }

    private function __doSearching($keyword, $langType, $languageId)
    {
        $langItems = array();

        try {
            $langItems = $this->model->searchValue($keyword, $langType, $languageId);
            $languages = $this->model->getAll(true);

            $this->view->render('language/search', array(
                'langtype'   => $langType,
                'languages'  => $languages,
                'langitems'  => $langItems,
                'keyword'    => $keyword,
                'languageid' => $languageId,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('language');
        }
    }

    public function search()
    {
        $this->view->addNav($this->lang->t('language_nav_search', "Tìm kiếm"));

        $keyword    = $this->request->get('keyword');
        $langType   = $this->request->get('type');
        $languageId = $this->request->get('languageid');
        $this->__doSearching($keyword, $langType, $languageId);
    }

    public function postSearch()
    {
        $this->view->addNav($this->lang->t('language_nav_search', "Tìm kiếm"));

        $keyword    = $this->request->post('lang_search_value');
        $langType   = $this->request->post('lang_search_type');
        $languageId = $this->request->post('lang_search_code');
        $this->__doSearching($keyword, $langType, $languageId);
    }

    public function deleteItem()
    {
        $itemId = $this->request->get('itemid');
        $data   = array(
            'result'  => true,
            'message' => '',
        );

        try {
            $item            = $this->model->deleteItem($itemId);
            $data['message'] = $this->lang->t('language_delete_item_success', 'Xoá đoạn văn bản thành công: ') . $item->getKey();
        } catch (VSException $e) {
            $data['result']  = false;
            $data['message'] = $e->message();
        }

        VSJson::response($data);
    }

    /**
     * Save language item in public with admin language mode.
     */
    public function postSavePublicItem() {
        $key = $this->request->post('key');
        $value = $this->request->post('value');
        $languageId = $this->request->post('language_id');
        $result = array('status'  => true, 'message' => '');

        try {
            $language = $this->model->getItem($languageId);
            $languageItem = VSLanguageItem::getInstance();

            $languagePath = VSLanguage::getPath($language->getCode(), 'public');
            $languageItem->setLangPath($languagePath);
            $languageItem->set($key, $value, $languageId, 'public');
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postSaveItem()
    {
        $itemId     = $this->request->post('itemid');
        $itemValue  = $this->request->post('value');
        $languageId = $this->request->post('languageid');

        $data = array(
            'result'  => true,
            'message' => '',
        );

        try {
            $item            = $this->model->saveItem($itemId, $itemValue, $languageId);
            $data['message'] = $this->lang->t('language_save_item_success', 'Đoạn văn bản đã được lưu thành công: ') . $item->getKey();
        } catch (VSException $e) {
            $data['result']  = false;
            $data['message'] = $e->message();
        }

        VSJson::response($data);
    }

    public function viewGroup()
    {
        $langGroup  = $this->request->get('group');
        $languageId = $this->request->get('languageid');
        $langType   = $this->request->get('langtype');

        try {
            // Getting default language
            $defaultLangCode = $this->setting->s('global_language_default_admin', 'vi');
            $defaultLanguage = $this->model->getLanguageByCode($defaultLangCode);

            if (empty($defaultLanguage)) {
                $msg = sprintf($this->lang->t('language_no_default', "Ngôn ngữ mặc định với mã %s chưa tồn tại, vui lòng thay đổi mã mặc định trong cấu hình hoặc tạo ngôn ngữ với mã này"), $defaultLangCode);
                $this->view->render('language/error', array('error' => $msg));
                return;
            }

            // Load language items of default language
            $defaultLangItems = $this->model->getItemsByGroup($defaultLanguage->getId(), $langType, $langGroup);
            // Load language items of language want to edit
            $langItems = $this->model->getItemsByGroup($languageId, $langType, $langGroup);
            foreach ($langItems as $item) {
                $item->setTranslated();
            }

            $langItems = array_merge($defaultLangItems, $langItems);

            $this->view->render('language/item', array(
                'langgroup' => $langGroup,
                'langitems' => $langItems,
            ));
        } catch (VSException $e) {
            $this->view->render('language/error', array('error' => $e->message()));
        }
    }

    /**
     * View groups of chosen language and language items of selected group
     * @param  string $langType - Type of language to view.
     */
    private function __viewLanguage($langType = 'admin')
    {
        $languageId = $this->request->vs(2);

        try {
            // Getting language object
            $language = $this->model->getItem($languageId);

            // Getting default language
            $defaultLangCode = $this->setting->s('global_language_default_admin', 'vi');
            $defaultLanguage = $this->model->getLanguageByCode($defaultLangCode);

            if (empty($defaultLanguage)) {
                $this->setErrors($this->lang->t('language_no_default', "Ngôn ngữ mặc định với mã %s chưa tồn tại, vui lòng thay đổi mã mặc định trong cấu hình hoặc tạo ngôn ngữ với mã này"), $defaultLangCode);
                VSRedirect::to('language');
                return;
            }

            $langGroups = $this->model->getGroups($defaultLanguage->getId(), $langType);
            // Load lang items of first group
            $firstGroup = current($langGroups);

            // Load language items of default language
            $defaultLangItems = $this->model->getItemsByGroup($defaultLanguage->getId(), $langType, $firstGroup);
            // Load language items of language want to edit
            $langItems = $this->model->getItemsByGroup($languageId, $langType, $firstGroup);
            foreach ($langItems as $item) {
                $item->setTranslated();
            }
            $langItems = array_merge($defaultLangItems, $langItems);

            $languages = $this->model->getAll(true);

            $this->view->render('language/view', array(
                'language'  => $language,
                'langtype'  => $langType,
                'groups'    => $langGroups,
                'langitems' => $langItems,
                'langgroup' => $firstGroup,
                'languages' => $languages,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('language');
        }
    }

    public function viewPublic()
    {
        $this->view->addNav($this->lang->t('language_nav_viewpublic', "Ngôn ngữ public"));
        $this->__viewLanguage('public');
    }

    public function viewAdmin()
    {
        $this->view->addNav($this->lang->t('language_nav_viewadmin', "Ngôn ngữ admin"));
        $this->__viewLanguage();
    }

    public function postEdit()
    {
        if ($this->request->post('cancel')) {
            VSRedirect::to('language');
            return;
        }

        $languages    = $this->model->getAll();
        $languageData = $this->validate->run($this->request->post(), array(
            'name'   => 'required',
            'code'   => 'required',
            'native' => 'required',
        ));
        if ($languageData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('language/index', array(
                'languagedata' => $this->request->post(),
                'languages'    => $languages,
                'edit'         => true,
            ));
            return;
        }

        $languageId = $this->request->post('id');
        try {
            $languageItem = $this->model->getItem($languageId);
            $this->model->edit($languageItem->getId(), $languageData);

            $msg = sprintf($this->lang->t('language_edit_success', "Ngôn ngữ %s (#%d) được cập nhật thành công"),
                $languageItem->getName(), $languageItem->getId());
            $this->setMessage($msg);
            VSRedirect::to('language');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('language/index', array(
                'languagedata' => $languageData,
                'languages'    => $languages,
                'edit'         => true,
            ));
        }
    }

    public function edit()
    {
        $title = $this->lang->t('language_nav_edit', "Chỉnh sửa ngôn ngữ");
        $this->view->addNav($title);

        $languageId = $this->request->vs(2);

        try {
            $languageItem = $this->model->getItem($languageId);
            $languages    = $this->model->getAll();
            $this->view->render('language/index', array(
                'languages'    => $languages,
                'languagedata' => $languageItem,
                'edit'         => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('language');
        }
    }

    public function index()
    {
        $languages = $this->model->getAll();

        $this->view->make(array('languages' => $languages));
    }

    public function postIndex()
    {
        $languageData = $this->validate->run($this->request->post(), array(
            'name'   => 'required',
            'code'   => 'required',
            'native' => 'required',
        ));

        $languages = $this->model->getAll();

        if ($languageData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'languagedata' => $this->model->parseEntity($this->request->post()),
                'languages'    => $languages,
            ));
            return;
        }

        try {
            $languageId = $this->model->add($languageData);
            $language   = $this->model->getItem($languageId);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'languagedata' => $this->model->parseEntity($languageData),
                'languages'    => $languages,
            ));
            return;
        }

        $msg = sprintf($this->lang->t('language_add_success', "Thêm ngôn ngữ %s thành công"),
            $language->getName());
        $this->setMessage($msg);
        VSRedirect::to('language');
    }
}
