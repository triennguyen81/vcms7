<?php
/**
 * Class VSSeoBackendController
 * @category Module
 * @package Seo
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSSeoBackendController extends VSControllerBackend
{
    private $__instance = null;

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
    }

    public function index()
    {
        $modelURLRemoval = VSModel::load($this->model, 'URLRemoval');

        $urls = $modelURLRemoval->getAll();

        $userIds = [];
        foreach ($urls as $url) {
            $userIds[] = intval($url->getUserId());
        }
        $userIds    = array_unique($userIds);
        $modelAdmin = VSModel::load('Admin');
        $users      = $modelAdmin->getAdmins($userIds);

        $this->view->make([
            'urls'  => $urls,
            'users' => $users,
        ]);
    }

    public function sendRemovalRequest()
    {
        $urlId           = $this->request->vs(2);
        $modelURLRemoval = VSModel::load($this->model, 'URLRemoval');

        try {
            $URL = $modelURLRemoval->getItem($urlId);
            if (!VSGoogleIndexing::deleteURL(BASE_URL . $URL->getPath())) {
                throw new VSException('Gửi yêu cầu Remove URL đến Google thất bại');
            }

            $modelURLRemoval->edit($URL->getId(), [
                'google_status' => 1,
            ]);

            VSAlert::setSuccess('Gửi yêu cầu remove URL đến Google thành công');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('seo');
    }

    public function postUrlRemoval()
    {
        // Remove all protocal, domain just get the path
        $path = str_replace([
            'https', 'http', '://', str_replace('www.', '', VSRequest::host()), 'www.',
        ], '', $this->request->post('path'));

        $path = ltrim($path, '/ ');
        if (empty($path)) {
            VSAlert::setError('Đường dẫn rỗng');
            VSRedirect::to('seo');
        }

        $modelURLRemoval = VSModel::load($this->model, 'URLRemoval');
        if ($modelURLRemoval->hasPath($path)) {
            VSAlert::setWarning('Đường dẫn này đã được add trước đó');
            VSRedirect::to('seo');
        }

        try {
            $status = 0;
            $result = VSGoogleIndexing::deleteURL(BASE_URL . $path);
            if ($result) {
                $status = 1;
            }

            if (false === $result) {
                VSAlert::setWarning('Có lỗi xảy ra trong quá trình gửi yêu cầu đến Google');
            }

            $modelURLRemoval->start();
            $modelURLRemoval->add([
                'path'          => $path,
                'user_id'       => $this->admin->getId(),
                'google_status' => $status,
            ]);
            $modelURLRemoval->end();

            VSAlert::setSuccess(VSString::format(
                'Đường dẫn <b>%s</b> đã được đưa vào danh sách xóa khỏi Google index.', $path
            ));
        } catch (VSException $e) {
            $modelURLRemoval->back();
            VSAlert::setError($e->message());
        }

        VSRedirect::to('seo');
    }

    public function postPublicSave()
    {
        $result = array(
            'status'  => true,
            'message' => $this->lang->t('seo_public_save_success', 'Lưu thông tin SEO thành công'),
        );

        $from     = $this->request->post('from');
        $langCode = $this->request->post('code');

        $fromParts = [];
        if (!empty($from)) {
            $fromParts = VSString::explode($from);
        }

        $title       = $this->request->post('title');
        $keywords    = $this->request->post('keywords');
        $description = $this->request->post('description');

        try {
            // For home
            if (count($fromParts) < 2) {
                if (empty($from)) {
                    $key = 'home';
                } else {
                    $key = $fromParts[0] . '_public';
                }

                $lang = VSLanguagePublic::getInstance($langCode);
                $lang->set($key . '_title_tag', $title);
                $lang->set($key . '_meta_keyword', $keywords);
                $lang->set($key . '_meta_description', $description);
            } else {
                if ($fromParts[1] == 'detail') {
                    if ($fromParts[0] == 'tag') {
                        $model      = VSModel::load('Tag');
                        $item       = $model->getBySlug($fromParts[3]);
                        $moduleName = 'Tag';
                    } else {
                        // Item id
                        $itemId = $fromParts[2];
                        // Make sure revert path to real module path
                        $moduleName = ucfirst(VSVirtual::getInstance()->revertPath($fromParts[0]));
                        // Get model
                        $model = VSModel::load($moduleName);
                        // Get item
                        $item = $model->getItem($itemId);
                    }

                    // Set meta information
                    $model->updateField($item->getId(), 'title_tag', $title);
                    if ($item->hasField('keyword')) {
                        $model->updateField($item->getId(), 'keyword', $keywords);
                    }

                    if ($item->hasField('meta_keyword')) {
                        $model->updateField($item->getId(), 'meta_keyword', $keywords);
                    }

                    if ($item->hasField('description')) {
                        $model->updateField($item->getId(), 'description', $description);
                    }

                    if ($item->hasField('meta_description')) {
                        $model->updateField($item->getId(), 'meta_description', $description);
                    }

                }
                elseif ($fromParts[1] == 'category') {
                    $modelCategory = VSModel::load('Category');
                    $category      = $modelCategory->getItem($fromParts[2]);
                    $modelCategory->updateField($category->getId(), 'title_tag', $title);
                    $modelCategory->updateField($category->getId(), 'keyword', $keywords);
                    $modelCategory->updateField($category->getId(), 'description', $description);
                }
                else {
                    if (empty($from)) {
                        $key = 'home';
                    } else {
                        $key = $fromParts[0] . '_'.$fromParts[1].'_public';
                    }
    
                    $lang = VSLanguagePublic::getInstance($langCode);
                    $lang->set($key . '_title_tag', $title);
                    $lang->set($key . '_meta_keyword', $keywords);
                    $lang->set($key . '_meta_description', $description);
                }
            }
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function manageRobots()
    {
        $id = $this->request->vs(2);

        $file = VS_ROOT_PATH . "robots.txt";
        //$fp   = fopen($file, "r");
        $data = VSFile::read($file);
        $data = str_replace("\n", "<br>", $data);
        $this->view->render('seo/index', array(
            'data' => VSString::htmlDecode($data),
            'view' => true,

        ));

    }
    public function postManageRobots()
    {
        $data = $this->request->post('robots_content');
        //$data = VSString::html($data);
        //echo $data;exit();
        //$data = str_replace("<br>", "\n", $data);
        $data = strip_tags($data, "<br>");
        $data = str_replace("<br />", "\n", $data);
        $file = VS_ROOT_PATH . "robots.txt";
        try {
            $fp = fopen($file, "w");
            fwrite($fp, $data);
            fclose($fp);

            VSAlert::setSuccess('Chỉnh sửa nội dung thành công.');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }
        VSRedirect::to('seo');
    }
}
