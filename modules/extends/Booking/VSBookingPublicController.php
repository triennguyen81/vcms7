<?php
/**
 * Class VSBookingPublicController
 * @category Module
 * @package Booking
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Booking 1.0
 */

require_once __DIR__.DS.'VSBookingHandler'.PHP_EXT;

class VSBookingPublicController extends VSControllerPublic
{

    public function __construct()
    {
        parent::__construct();

        $this->model = VSModel::load($this);

        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), VSRequest::vs(0));

        $this->__initAttribute();
    }

    public function postSave() {
        $postData          = $this->request->post();
		$postData['title'] = $this->lang->t('booking_message_title', "Đặt lịch sửa chữa");
		$businessId           = intval($postData['business_id']);
		$modelBusiness     = VSModel::getInstance()->load("Business");
		$business        = $modelBusiness->getItem($businessId);

		$content = $this->view->render("Booking/email", array(
			'data'  => $postData,
            'business' => $business
		), false);

		$postData['content'] = $this->view->render("Booking/content", array(
			'data'  => $postData,
			'business' => $business,

		), false);

		try {
			$this->model->add($postData);

			$mail = VSMail::getInstance();
			$mail->setTo($postData['email'], $postData['name']);
			$mail->setTo($business->getEmail(), $business->getName());
			$mail->setSubject('Đặt lịch bảo dưỡng xe - ' . $business->getName() . ' - ' . $postData['name']);
			$mail->setMessage($content);
			$mail->send();

			VSAlert::setSuccess($this->lang->t('booking_success_message',
				'Chúng tôi đã nhận được thông tin đặt sửa xe của bạn, bạn có thể đến của hàng theo thông tin đã đặt. Nếu có trục trặc đối với lịch hẹn, chúng tôi sẽ gọi điện thông báo cho bạn trong thời gian sớm nhất'),
				$this->lang->t('booking_success_title', 'Đặt lịch sửa chữa thành công'));

			VSRedirect::to(VSRequest::vs(0));
		} catch (VSException $e) {
			VSAlert::setError($e->message());

            $dateTomorrow = VSDateTime::createTodayAtStartTime()->addDay(1);
            $dateEnd = clone $dateTomorrow;
            $dateEnd->addDay(VSSetting::s('booking_calendar_total_day', 7));
            $dateRange = VSDateTimeRange::create($dateTomorrow, $dateEnd);

    		$currentBookings      = $this->model->getByDateRange($dateRange, $business);
            $bookingHandler = VSBookingHandler::add($currentBookings);

			$this->view->render("Booking/calendar", array(
                'info'        => $data,
    			'business'       => $business,
                'dateRange' => $dateRange,
    			'bookingHandler' => $bookingHandler,
            ));
		}
    }

    public function postInfo() {
        $postData = $this->request->post();
		$valid    = array(
			'name'    => 'required',
			'phone'   => 'required',
			'address' => 'required',
		);
		if (!empty($postData['email'])) {
			$valid['email'] = 'valid_email';
		}

		$validator = VSValidate::getInstance();
		$data      = $validator->run($postData, $valid);

		$errors = array();
		if ($data === false) {
			$errors = $validator->getErrors($this);

            VSAlert::setError($errors);
			VSRedirect::to("booking");
		}

		$modelBusiness = VSModel::getInstance()->load("Business");
		$business    = $modelBusiness->getItem($data['business_id']);

        $dateTomorrow = VSDateTime::createTodayAtStartTime()->addDay(1);
        $dateEnd = clone $dateTomorrow;
        $dateEnd->addDay(VSSetting::s('booking_calendar_total_day', 7));
        $dateRange = VSDateTimeRange::create($dateTomorrow, $dateEnd);

		$currentBookings      = $this->model->getByDateRange($dateRange, $business);
        $bookingHandler = VSBookingHandler::add($currentBookings);
		// $dtNow       = VSDatetime::create();
		// $currentBook = array();
		// foreach ($booked as $key => $value) {
		// 	$dt            = VSDatetime::createFromFormat('Y-m-d H:i:s', $value->getBook());
		// 	$currentBook[] = intval($dt->format('d') - $dtNow->format('d')) * 24 + intval($dt->format('H'));
		// }


		$this->view->render("Booking/calendar", array(
			'info'        => $data,
			'business'       => $business,
            'dateRange' => $dateRange,
			'bookingHandler' => $bookingHandler,
		));
    }

    private function __initAttribute()
    {
        if (!VSModule::checkInstall('Attribute') || !VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 0)) {
            return;
        }

        $attributeModel      = VSModel::load('Attribute', '', true);
        $attributeGroupModel = VSModel::load($attributeModel, 'Group');

        // In case the add form submited
        $data            = $this->request->post();
        $groupSelectedId = empty($data['attribute_group_select']) ? 0 : $data['attribute_group_select'];

        $attributeCategoryGroupIds = VSArray::keys($attributeGroupModel->getByModule('Category'));
        $attributeGroups           = $attributeGroupModel->getByModule($this->request->vs(0));
        foreach ($attributeGroups as $groupId => $attributeGroup) {
            if (in_array($groupId, $attributeCategoryGroupIds)) {
                unset($attributeGroups[$groupId]);
            }

        }

        $this->view->addGlobal('attributeSets', $attributeGroups);
        if (empty($groupSelectedId) && count($attributeGroups) == 1) {
            $attributeGroup  = current($attributeGroups);
            $groupSelectedId = $attributeGroup->getId();
        }

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $attributeGroupModel->getItem($groupSelectedId);
                $attributes    = $attributeModel->getByGroupId($groupSelected->getId());
                $keyAttributes = array();

                foreach ($attributes as $attr) {
                    $keyAttributes[$attr->getKey()] = $attr;
                }

                $attributeValues = array();
                foreach ($attributes as $attribute) {
                    $attributeValues[$attribute->getId()] = isset($data['attribute_' . $attribute->getId()]) ? $data['attribute_' . $attribute->getId()] : '';
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('keyAttributes', $keyAttributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
                $this->view->addGlobal('types', $attributeModel->getTypes());
            } catch (VSException $e) {
                VSAlert::setError($e->message());
            }
        }
    }

    public function index()
    {
        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . '_public_title', 'Liên hệ'));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_public_title_tag', 'Liên hệ'));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Liên hệ'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'liên hệ, lien he'));
        // Set canonical URL
        $this->view->setCanonical(VSURL::base() . VSPath::getInstance()->getAlias(VSRequest::vs(0)));

        $captcha = VSCaptcha::create();

        $this->view->make(array(
            'bookingContent' => VSString::htmlDecode(VSLanguagePublic::getInstance()->t('booking_content')),
            'captcha'        => $captcha->imageURL(),
        ));
    }

    /**
     * Just an alias of postIndex. Should use this instead of postIndex because of url rewrite.
     */
    public function postSend()
    {
        $this->postIndex();
    }

    public function postIndex()
    {
        $data = $this->request->post();
        // Check if current request is from ajax
        $isAjax = empty($this->request->post('ajax')) ? false : true;
        if ($isAjax) {
            $result = array('status' => true, 'message' => '');
        }

        $errors = array();
        $valid  = array(
            'name'  => 'required',
            'email' => 'required|valid_email',
            'title' => 'required',
        );

        if (VSSetting::s(VSRequest::vs(0) . '_require_phone', 0)) {
            $valid['phone'] = 'required';
        }

        $postData = $this->validate->run($data, $valid, false);

        if ($postData === false) {
            $errors = $this->validate->getErrors($this);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_require_captcha', 1) && !VSCaptcha::verify($data['captcha'])) {
            $errors[] = $this->lang->t('error_wrong_captcha', 'Mã bảo mật bạn nhập không đúng');
        }

        if (empty($errors)) {
            try {
                $this->model->start();
                $bookingId = $this->model->add($postData);
                $this->model->end();

                if (VSSetting::s(VSRequest::vs(0) . '_notify_admin_by_email', 1)) {
                    $booking = $this->model->getItem($bookingId);

                    if (VSModule::checkInstall('Attribute') && VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 0)) {
                        VSModel::load('Attribute')->loadForObjects(array($booking->getId() => $booking));
                    }
                    // Send notification to admin email
                    $mail = VSMail::getInstance();
                    $mail->setTo(VSSetting::s(VSRequest::vs(0) . '_admin_email', 'tuananh@vietsol.net'), VSSetting::s(VSRequest::vs(0) . '_admin_name', 'BQT Website'));
                    $mail->setCC($booking->getEmail(), $booking->getName());
                    $mail->setSubject($postData['title']);
                    $mail->setMessage($this->view->render('Booking/email.notify', array(
                        'booking' => $booking,
                    ), false));
                    $mail->send();
                }

                $message = $this->lang->t(VSRequest::vs(0) . '_success_content', 'Chúc mừng bạn đã gửi thông tin liên hệ thành công! Chúng tôi sẽ liên lạc với bạn trong thời gian sớm nhất, xin chân thành cảm ơn!');
                if ($isAjax) {
                    $result['message'] = $message;
                    VSJson::response($result);
                }

                VSAlert::setSuccess($message, $this->lang->t(VSRequest::vs(0) . '_success_title', 'Gửi thông tin thành công'));
                VSRedirect::to(VSRequest::vs(0));
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        if ($isAjax) {
            if (count($errors) > 1) {
                $message = $this->lang->t(VSRequest::vs(0) . '_send_error', "Có lỗi xảy ra trong quá trình gửi yêu cầu");
            } else {
                $message = VSArray::first($errors);
            }

            $result['message'] = $message;
            $result['status']  = false;
            VSJson::response($result);
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $captcha = VSCaptcha::create();

            $this->view->render('Booking/index', array(
                'bookingContent' => VSString::htmlDecode(VSLanguagePublic::getInstance()->t('booking_content')),
                'booking'        => $this->model->parseEntity($this->request->post(), $this->model->getFieldPrefix()),
                'captcha'        => $captcha->imageURL(),
            ));
        }
    }
}
