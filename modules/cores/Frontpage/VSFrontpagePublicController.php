<?php
/**
 * Class VSFrontpagePublicController
 * @category Module
 * @package Frontpage
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSFrontpagePublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;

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
    }

    public function home()
    {
        $this->view->setTitle($this->lang->t('home_public_title', 'Viet Solution'));
        $this->view->setTitleTag($this->lang->t('home_title_tag', 'Viet Solution'));
        $this->view->setMetaDescription($this->lang->t('home_meta_description', 'Bằng những nỗ lực không ngừng, chúng tôi đã nhận được sự tin tưởng rất lớn của hàng trăm doanh nghiệp trong các năm qua và vươn lên thành một trong những công ty thiết kế website hàng đầu tại Việt Nam'));
        $publicLoader = VSThemeLoader::getInstance();
        $publicLoader->home($this);
    }

    public function postAdvice()
    {
        $data = $this->request->post();

        $company = trim((string) ($data['cty'] ?? ''));
        $name = trim((string) ($data['ten'] ?? ''));
        $position = trim((string) ($data['cv'] ?? ''));
        $phone = trim((string) ($data['sdt'] ?? ''));
        $email = trim((string) ($data['em'] ?? ''));
        $scale = trim((string) ($data['qm'] ?? ''));
        $timeline = trim((string) ($data['tg'] ?? ''));
        $needs = isset($data['need']) ? (array) $data['need'] : [];
        $description = trim((string) ($data['mt'] ?? ''));

        if ($company === '' || $name === '' || $phone === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            VSJson::response(['status' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin bắt buộc và email hợp lệ.']);
            return;
        }

        if (!VSModule::checkInstall('Contact')) {
            VSJson::response(['status' => false, 'message' => 'Module Form liên hệ chưa được cài đặt.']);
            return;
        }

        $content = "Doanh nghiệp: {$company}\n"
            . "Người liên hệ: {$name}\n"
            . "Chức vụ: " . ($position !== '' ? $position : 'Không cung cấp') . "\n"
            . "Điện thoại: {$phone}\n"
            . "Email: {$email}\n"
            . "Loại dịch vụ: " . (!empty($needs) ? implode(', ', $needs) : 'Chưa chọn') . "\n"
            . "Quy mô: " . ($scale !== '' ? $scale : 'Chưa xác định') . "\n"
            . "Thời gian: " . ($timeline !== '' ? $timeline : 'Chưa xác định') . "\n\n"
            . "Mô tả:\n{$description}";

        try {
            $model = VSModel::load('Contact');
            $contactId = $model->add([
                'name'       => $name,
                'address'    => $company,
                'phone'      => $phone,
                'email'      => $email,
                'title'      => 'Yêu cầu tư vấn - ' . $company,
                'content'    => $content,
                'path'       => 'frontpage',
                'page_title' => 'Trang chủ tư vấn tài chính',
                'view'       => 1,
                'is_spam'    => 0,
            ]);

            VSJson::response([
                'status' => $contactId !== false,
                'message' => $contactId !== false
                    ? 'Cảm ơn bạn. Yêu cầu đã được lưu và sẽ được liên hệ trong thời gian sớm nhất.'
                    : 'Không thể lưu yêu cầu. Vui lòng thử lại.',
                'id' => $contactId,
            ]);
        } catch (Exception $e) {
            VSJson::response([
                'status' => false,
                'message' => DEBUG ? $e->getMessage() : 'Không thể lưu yêu cầu. Vui lòng thử lại.',
            ]);
        }
    }
}
