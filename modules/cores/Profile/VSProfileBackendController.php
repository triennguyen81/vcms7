<?php
/**
 * Class VSProfileBackendController
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Profile 1.0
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
        $this->model = VSModel::load($this);
    }

    public function create() {
        $this->view->render('Profile/form');
    }

    public function all() {
        $filters = VSArray::removeKeys(VSArray::removeNull($this->request->get()), ['vs', 'page']);
        if (!empty($filters['sort'])) {
            $filters['sort'] = [$this->request->get('sort') => $this->request->get('order')];
        }

        $profiles = $this->model->getAll($filters);
        VSFileHandler::requestFeatured('Profile', VSArray::keys($profiles));

        $this->view->render('profile/list', [
            'profiles' => $profiles,
        ]);
    }

    /**
     * Edit profile by specified admin id.
     * If admin doesn't have profile created, it will be auto created.
     * Then redirect to edit profile page.
     *
     * @return void
     */
    public function editAdmin() {
        $adminId = $this->request->vs(2);

        try {
            $modelAdmin = VSModel::load('Admin');
            $profile = $this->model->loadByAdmin($modelAdmin->getItem($adminId), true);
            VSRedirect::to('profile/edit/'.$profile->getId());
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::referrer());
        }
    }

    public function postSave()
    {
        $profile = $this->_checkRequestId();

        $this->validate->run($this->request->post(), [
            'first_name' => 'required',
            'slug' => 'required',
            'email' => 'valid_email',
        ]);

        $errors = $this->validate->getErrors($this);
        $creator = $this->admin;
        if (empty($errors)) {
            try {
                $data = $this->request->post();
                $data['intro'] = VSString::nl2br($data['intro']);
                
                $this->model->start();
                if (null === $profile) {
                    // New creating
                    $data['creator_id'] = $creator->getId();
                    $profileId = $this->model->add($data);
                    if (VSSetting::s('path_auto_add', 1)) {
                        $modelPath = VSModel::load('Path');
                        $profile = $this->model->getItem($profileId);
                        $modelPath->addPath($profile);
                    }
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('profile_add_success', 'Hồ sơ <b>%s</b> (#%d) đã được thêm vào thành công!'),
                        $profile->fullname(), $profile->getId()
                    ));

                } else {
                    $updatedProfile = $this->model->edit($profile->getId(), $data);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('profile_edit_success', 'Hồ sơ <b>%s</b> (#%d) đã được cập nhật thành công!'),
                        $profile->fullname(), $profile->getId()
                    ));

                    if (VSSetting::s('path_auto_add', 1)) {
                        $modelPath = VSModel::load('Path');
                        $modelPath->editPath($profile, $updatedProfile);
                    }
                }

                $this->model->end();

                if(!empty($data['return'])) VSRedirect::to($data['return']);

                if ($this->admin->hasPermission('profile/edit')) {
                    VSRedirect::to('profile/all');
                }

                VSRedirect::to('profile');
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        VSAlert::setError($errors);

        $inputProfile = $this->model->parseInput($this->request->post());
        if(null !== $profile) $inputProfile->setId($profile->getId());
        
        $this->view->render('Profile/form', [
            'profile' => $inputProfile,
            'returnURL' => $this->request->post('return')
        ]);
    }

    public function postDeleteLink() {
        VSJson::process(function() {
            $linkId = $this->request->post('id');
            $modelLink = VSModel::load($this->model, 'Link');
            $modelLink->remove($linkId);
        });
    }

    public function edit()
    {
        $profile = $this->_checkRequestId();
        $returnURL = VSRequest::referrer();
        
        $profile->setIntro(VSString::stripBr($profile->getIntro()));

        $this->view->render('Profile/form', [
            'profile' => $profile,
            'returnURL' => $returnURL
        ]);
    }

    /**
     * Display personal profile of current logged in admin
     *
     * @return void
     */
    public function index()
    {
        try {
            $profile = $this->model->loadByAdmin($this->admin);
            // If admin profile hasn't been created yet, auto create it from admin current information
            if (null === $profile) {
                $this->model->start();
                $profile = $this->model->addByAdmin($this->admin);
                $this->model->end();

                VSAlert::setSuccess($this->lang->t('Hồ sơ cá nhân của bạn vừa được khởi tạo thành công'));
            }

            VSFileHandler::requestFeatured('Profile', [$profile->getId()]);
        } catch (VSException $e) {
            $this->model->back();
            VSAlert::setError($e->message());
        }

        $this->view->make([
            'profile' => $profile,
        ]);
    }

    public function suggest()
    {
        $keyword = $this->request->get('keyword');
        $page = $this->request->get('page');
        $ignoreIds = $this->request->get('ignore_ids');

        if (strlen($keyword) < 3) {
            return VSJson::response([]);
        }

        $admins = $this->model->suggest($keyword, $ignoreIds);

        $result = [];
        foreach ($admins as $admin) {
            $a['id'] = $admin->getId();
            $a['text'] = $admin->getFirstName() . ' ' . $admin->getLastName();
            $result[] = $a;
        }

        VSJson::response($result);
    }

    /**
     * For quick create admin account through ajax.
     */
    public function postQuickSave()
    {
        $result = ['status' => true, 'message' => ''];
        $valid = array(
            'first_name' => 'required',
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
