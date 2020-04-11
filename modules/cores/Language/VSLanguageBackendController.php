<?php
/**
 * Class VSLanguageBackendController
 * @category Module
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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
        $this->model = VSModel::load($this);

        $title = $this->lang->t('language_nav', 'Quản lý ngôn ngữ');
        $this->view->addNav($title, 'language/all');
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

            $msg = sprintf($this->lang->t('language_import_success', 'Ngôn ngữ %s đã được cập nhật dữ liệu thành công'), $language->getName());
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('language/all');
    }

    public function export()
    {
        try {
            // Initialize xml document
            $xml = VSXML::create();
            $xml->addDocumment('Language data');
            $xml->addImportAction('language/import', 'Import Language');
            $xml->addModule($this);

            // Getting language
            $languageId = $this->request->vs(2);
            $language   = $this->model->getItem($languageId);

            // Add language data
            $languageNode = $xml->addVSEntity($language);

            $public      = $languageNode->addChild('public');
            $publicItems = $public->addChild('items');

            $admin      = $languageNode->addChild('admin');
            $adminItems = $admin->addChild('items');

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
            $filename = 'language.' . $language->getCode() . date('.Y-m-d.His', time());
            $xml->download($filename);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('language/all');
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
            VSJson::response(['value' => $value]);
        } catch (VSException $e) {
            VSJson::response(['status' => 'error', 'msg' => $e->message()]);
        }
    }

    public function change()
    {
        $url        = $this->request->get('url');
        $languageId = $this->request->vs(2);

        try {
            $language = $this->model->getItem($languageId);
            $this->model->changeLanguage($language);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }
        VSRedirect::to($url);
    }

    private function __doSearching($keyword, $langType, $languageId)
    {
        $langItems = [];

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
            VSAlert::setError($e->message());
            VSRedirect::to('language/all');
        }
    }

    public function search()
    {
        $this->view->addNav($this->lang->t('language_nav_search', 'Tìm kiếm'));

        $keyword    = $this->request->get('keyword');
        $langType   = $this->request->get('type');
        $languageId = $this->request->get('languageid');
        $this->__doSearching($keyword, $langType, $languageId);
    }

    public function postSearch()
    {
        $this->view->addNav($this->lang->t('language_nav_search', 'Tìm kiếm'));

        $keyword    = $this->request->post('lang_search_value');
        $langType   = $this->request->post('lang_search_type');
        $languageId = $this->request->post('lang_search_code');
        $this->__doSearching($keyword, $langType, $languageId);
    }

    public function postDeleteItem()
    {
        VSJson::process(function () {
            $itemId = $this->request->post('item_id');

            $this->model->start();
            $item = $this->model->deleteItem($itemId);
            $this->model->end();

            $result['message'] = $this->lang->t('language_delete_item_success', 'Xoá đoạn văn bản thành công: ') . $item->getKey();

            return $result;
        });
    }

    /**
     * Save language item in public with admin language mode.
     */
    public function postSavePublicItem()
    {
        $key        = $this->request->post('key');
        $value      = $this->request->post('value');
        $languageId = $this->request->post('language_id');
        $result     = ['status' => true, 'message' => ''];

        try {
            $language     = $this->model->getItem($languageId);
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
        VSJson::process(function() {
            $itemId     = $this->request->post('item_id');
            $itemValue  = $this->request->post('value');
            $languageId = $this->request->post('language_id');

            $this->model->start();
            $item = $this->model->saveItem($itemId, $itemValue, $languageId);
            $this->model->end();

            return $result = [
                'message' => $this->lang->t('language_save_item_success', 'Đoạn văn bản đã được lưu thành công: ') .'<b>'.$item->getKey().'</b>'
            ];
        });
    }

    public function viewGroup()
    {
        VSJson::process(function() {
            $langGroup  = $this->request->get('group');
            $languageId = $this->request->get('language_id');
            $langType   = $this->request->get('language_type');

            $language = $this->model->getItem($languageId);

            // Getting default language
            $defaultLangCode = VSSetting::s('global_admin_lang', 'vi');
            $defaultLanguage = $this->model->getByCode($defaultLangCode);

            if (empty($defaultLanguage)) {
                $msg = VSString::format(
                    $this->lang->t('language_no_default', 'Ngôn ngữ mặc định với mã <b>%s</b> chưa tồn tại, vui lòng thay đổi mã mặc định trong cấu hình hoặc tạo ngôn ngữ với mã này'), 
                    $defaultLangCode
                );
                
               throw new VSException($msg);
            }

            // Load language items of default language
            $modelItem = VSModel::load($this->model, 'Item');
            $defaultLangItems = $modelItem->getByGroup($defaultLanguage->getId(), $langType, $langGroup);
            // Load language items of language want to edit
            $langItems = $modelItem->getByGroup($languageId, $langType, $langGroup);
            foreach ($langItems as $item) {
                $item->setTranslated();
            }

            $langItems = array_merge($defaultLangItems, $langItems);

            $result['html'] = $this->view->render('language/item', [
                'language' => $language,
                'langGroup' => $langGroup,
                'langItems' => $langItems,
            ],false);

            return $result;
        });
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
            $defaultLangCode = VSSetting::s('global_language_default_admin', 'vi');
            $defaultLanguage = $this->model->getByCode($defaultLangCode);

            if (empty($defaultLanguage)) {
                VSAlert::setError($this->lang->t('language_no_default', 'Ngôn ngữ mặc định với mã %s chưa tồn tại, vui lòng thay đổi mã mặc định trong cấu hình hoặc tạo ngôn ngữ với mã này'), $defaultLangCode);
                VSRedirect::to('language/all');
                return;
            }

            $langGroups = $this->model->getGroups($defaultLanguage->getId(), $langType);
            // Load lang items of first group
            $firstGroup = VSArray::first($langGroups);

            $modelItem = VSModel::load($this->model,'Item');
            // Load language items of default language
            $defaultLangItems = $modelItem->getByGroup($defaultLanguage->getId(), $langType, $firstGroup);
            // Load language items of language want to edit
            $langItems = $modelItem->getByGroup($languageId, $langType, $firstGroup);
            foreach ($langItems as $item) {
                $item->setTranslated();
            }
            $langItems = array_merge($defaultLangItems, $langItems);

            $languages = $this->model->getAll(true);

            $this->view->render('language/view', [
                'language'  => $language,
                'langType'  => $langType,
                'groups'    => $langGroups,
                'langItems' => $langItems,
                'langGroup' => $firstGroup,
                'languages' => $languages,
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('language/all');
        }
    }

    public function viewPublic()
    {
        $this->view->addNav($this->lang->t('language_nav_viewpublic', 'Ngôn ngữ public'));
        $this->__viewLanguage('public');
    }

    public function viewAdmin()
    {
        $this->view->addNav($this->lang->t('language_nav_viewadmin', 'Ngôn ngữ admin'));
        $this->__viewLanguage();
    }

    public function postEdit()
    {
        if ($this->request->post('cancel')) {
            VSRedirect::to('language/all');
            return;
        }

        $languages    = $this->model->getAll();
        $languageData = $this->validate->run($this->request->post(), array(
            'name'   => 'required',
            'code'   => 'required',
            'native' => 'required',
        ));
        if ($languageData === false) {
            VSAlert::setError($this->validate->getErrors($this));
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

            $msg = sprintf($this->lang->t('language_edit_success', 'Ngôn ngữ %s (#%d) được cập nhật thành công'),
                $languageItem->getName(), $languageItem->getId());
            VSAlert::setSuccess($msg);
            VSRedirect::to('language/all');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('language/index', array(
                'languagedata' => $languageData,
                'languages'    => $languages,
                'edit'         => true,
            ));
        }
    }

    public function edit()
    {
        $title = $this->lang->t('language_nav_edit', 'Chỉnh sửa ngôn ngữ');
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
            VSAlert::setError($e->message());
            VSRedirect::to('language/all');
        }
    }

    public function index() {}

    public function all()
    {
        $languages = $this->model->getAll();

        $this->view->render('Language/index', ['languages' => $languages]);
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
            VSAlert::setError($this->validate->getErrors($this));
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
            VSAlert::setError($e->message());
            $this->view->make(array(
                'languagedata' => $this->model->parseEntity($languageData),
                'languages'    => $languages,
            ));
            return;
        }

        $msg = sprintf($this->lang->t('language_add_success', 'Thêm ngôn ngữ %s thành công'),
            $language->getName());
        VSAlert::setSuccess($msg);
        VSRedirect::to('language/all');
    }
}
