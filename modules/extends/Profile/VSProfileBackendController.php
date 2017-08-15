<?php
/**
 * Class VSProfileBackendController
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Profile 1.0
 */

class VSProfileBackendController extends VSControllerBackend
{
    private static $__instance = null;

    /**
     * GetInstance
     * @return $__instance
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

    public function suggest() {
        $keyword = $this->request->get('keyword');
        $page = $this->request->get('page');
        $ignoreIds = $this->request->get('ignore_ids');

        if(strlen($keyword) < 3) return VSJson::response(array());

        $admins = $this->model->suggest($keyword, $ignoreIds);

        $result = array();
        foreach($admins as $admin) {
            $a['id'] = $admin->getId();
            $a['text'] = $admin->getFirstName().' '.$admin->getLastName();
            $result[] = $a;
        }

        VSJson::response($result);
    }

    /**
     * For quick create admin account through ajax.
     */
    public function postQuickSave() {
        $result = array('status' => true, 'message' => '');
        $valid = array(
            'first_name' => 'required'
        );

        $data = $this->validate->run($this->request->post(), $valid);
        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $data['id'] = $this->model->add($data);
                $result['profile'] = $data;
                $result['message'] = $this->lang->t('admin_add_success', "Thêm hồ sơ mới thành công!");
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $result['status'] = false;
            $result['message'] = VSString::implode("<br />", $errors);
        }

        VSJson::response($result);
    }
}
