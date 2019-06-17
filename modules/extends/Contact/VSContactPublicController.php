<?php
/**
 * Class VSContactPublicController
 * @category Module
 * @package Contact
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, Contact 1.0
 */

<<<<<<< HEAD
class VSContactPublicController extends VSControllerPublic {

	public function __construct() {
		parent::__construct();

		$this->model = VSModel::getInstance()->load($this);

		$link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
		$this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), $link);
	}

	public function index() {

		$this->view->setTitle($this->lang->t(VSRequest::vs(0) . '_public_title', 'Liên hệ'));
		$this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_public_title_tag', 'Liên hệ'));
		$this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Liên hệ'));
		$this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'liên hệ, lien he'));

		$captcha = VSCaptcha::create();

		$this->view->make(array(
			'contactContent' => VSString::htmlDecode(VSLanguagePublic::getInstance()->t('contact_content')),
			'captcha'        => $captcha->imageURL(),
		));
	}

	/**
	 * Just an alias of postIndex. Should use this instead of postIndex because of url rewrite.
	 */
	public function postSend() {
		$this->postIndex();
	}

	public function postIndex() {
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

		if (VSSetting::s('contact_require_phone', 0)) {
			$valid['phone'] = 'required';
		}

		$postData = $this->validate->run($this->request->post(), $valid, false);

		if ($postData === false) {
			$errors = $this->validate->getErrors($this);
		}
		// ddd($data);

		if (VSSetting::s('contact_require_captcha', 1) && !VSCaptcha::verify($data['captcha'])) {
			$errors[] = $this->lang->t('error_wrong_captcha', "Mã bảo mật bạn nhập không đúng");
		}

		if (empty($errors)) {
			try {
				$this->model->add($postData);

				if (VSSetting::s('contact_notify_admin_by_email', 0)) {
					// Send notification to admin email
					$mail = VSMail::getInstance();
					$mail->setTo(VSSetting::s('contact_admin_email', 'tung.lct@vietsol.net'), VSSetting::s('contact_admin_name', 'BQT Website'));
					$mail->setSubject($postData['title']);
					$mail->setMessage($this->view->render('Contact/email.notify', $postData, false));
					$mail->send();
				}

				$message = $this->lang->t($this->request->vs(0) . '_success_content', 'Chúc mừng bạn đã gửi thông tin liên hệ thành công! Chúng tôi sẽ liên lạc với bạn trong thời gian sớm nhất, xin chân thành cảm ơn!');
				if ($isAjax) {
					$result['message'] = $message;
					VSJson::response($result);
				}

				$this->setMessage($message, $this->lang->t('contact_success_title', 'Gửi thông tin thành công'));
				VSRedirect::to(VSRequest::vs(0));
			} catch (VSException $e) {
				$errors[] = $e->message();
			}
		}

		if ($isAjax) {
			if (count($errors) > 1) {
				$message = $this->lang->t($this->request->vs(0) . '_send_error', "Có lỗi xảy ra trong quá trình gửi yêu cầu");
			} else {
				$message = VSArray::first($errors);
			}

			$result['message'] = $message;
			$result['status']  = false;
			VSJson::response($result);
		}

		if (!empty($errors)) {
			$this->setErrors($errors);
			$captcha = VSCaptcha::create();
			$this->view->render('Contact/index', array(
				'contactContent' => VSString::htmlDecode(VSLanguagePublic::getInstance()->t('contact_content')),
				'contact'        => $this->model->parseEntity($this->request->post()),
				'data'           => $data,
				'captcha'        => $captcha->imageURL(),
			));
		}
	}
=======
class VSContactPublicController extends VSControllerPublic
{

    public function __construct()
    {
        parent::__construct();

        $this->model = VSModel::load($this);

        $moduleName = VSRequest::vs(0);
        if (empty($moduleName)) {
            $moduleName = VSString::toLower(VSSetting::s('global_public_default_module', 'Contact'));
        }

        $this->view->addNav($this->lang->t($moduleName . '_nav', ucfirst($moduleName)), $moduleName);

        $this->__initAttribute();
    }

    public function route() {
        $modelInformation = VSModel::load($this->model, 'Information');
        $informations = $modelInformation->getAll([
            'status' => 1
        ]);

        $this->view->make([
            'informations' => $informations
        ]);
    }

    private function __initAttribute()
    {
        $moduleName = VSRequest::vs(0);
        if (empty($moduleName)) {
            $moduleName = VSString::toLower(VSSetting::s('global_public_default_module', 'Contact'));
        }

        if (!VSModule::checkInstall('Attribute') || !VSSetting::s($moduleName . '_allow_select_attribute', 0)) {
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
                $keyAttributes = [];

                foreach ($attributes as $attr) {
                    $keyAttributes[$attr->getKey()] = $attr;
                }

                $attributeValues = [];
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
        $moduleName = VSRequest::vs(0);
        if (empty($moduleName)) {
            $moduleName = VSString::toLower(VSSetting::s('global_public_default_module', 'Contact'));
        }

        $this->view->setTitle($this->lang->t($moduleName . '_public_title', 'Liên hệ'));
        $this->view->setTitleTag($this->lang->t($moduleName . '_public_title_tag', 'Liên hệ'));
        $this->view->setMetaDescription($this->lang->t($moduleName . '_public_meta_description', 'Liên hệ'));
        $this->view->setMetaKeyword($this->lang->t($moduleName . '_public_meta_keyword', 'liên hệ, lien he'));
        // Set canonical URL
        $this->view->setCanonical(VSURL::base() . VSPath::getInstance()->getAlias($moduleName,1));

        $captchaImg = null;
        if (VSSetting::s(VSRequest::vs(0) . '_require_captcha', 1)) {
            $captcha    = VSCaptcha::create();
            $captchaImg = $captcha->imageURL();
        }

        // Get contact informations
        $modelInformation = VSModel::load($this->model, 'Information');
        $informations = $modelInformation->getAll(
            ['status' => 1]
        );

        VSFileHandler::requestFeatured(VSRequest::vs(0).'_information', VSArray::keys($informations));

        $this->view->make(array(
            'contactContent' => VSString::htmlDecode(VSLanguagePublic::getInstance()->t('contact_content')),
            'captcha'        => $captchaImg,
            'informations' => $informations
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
            $result = ['status' => true, 'message' => ''];
        }

        $errors = [];
        $valid  = array(
            'name'  => 'required'
        );

        if(VSSetting::s(VSRequest::vs(0).'_require_title', 1)) {
            $valid['title'] = 'required';
        }

        if (VSSetting::s(VSRequest::vs(0) . '_require_phone', 0)) {
            $valid['phone'] = 'required';
        }

        if (VSSetting::s(VSRequest::vs(0) . '_require_email', 1)) {
            $valid['email'] = 'required|valid_email';
        }

        $postData = $this->validate->run($data, $valid, false);

        if ($postData === false) {
            $errors = $this->validate->getErrors($this);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_require_captcha', 1)) {
            if(!VSCaptcha::verify($data['captcha'])) {
                $errors[] = $this->lang->t('error_wrong_captcha', 'Mã bảo mật bạn nhập không đúng');
            }
        }

        $spamText = '';
        if (VSSetting::s(VSRequest::vs(0) . '_require_captcha', 1) == 0
        && VSSetting::s(VSRequest::vs(0).'_enable_spamcheck_captcha_input', 1)) {
            if (!empty($data['captcha'])) {
                $spamText = $this->lang->t('error_spamcheck', 'Hệ thống nhận diện dữ liệu bạn gửi là spam');
            }
        }

        if(VSSetting::s(VSRequest::vs(0).'_enable_spamcheck_time', 1)) {
            if(!VSSession::isLaterThanStart(8)) {
               $spamText = $this->lang->t('error_spamcheck', 'Hệ thống nhận diện dữ liệu bạn gửi là spam');
           }
        }

        if(VSSetting::s(VSRequest::vs(0).'_enable_spamcheck_askimet', 0) && !empty($postData['email'])) {
            if(VSAskimet::check($postData['email'], $postData['name'])) {
                $spamText = $this->lang->t('error_spamcheck', 'Hệ thống nhận diện dữ liệu bạn gửi là spam');
            }
        }

        if(!empty($spamText)) $errors[] = $spamText;

        if (empty($errors)) {
            try {
                $this->model->start();
                $contactId = $this->model->add($postData);
                $this->model->end();

                if (VSSetting::s(VSRequest::vs(0) . '_submit_to_gitlab', 0)) {
                    // $assigneePaths = [
                    //     'vietsolution/bsd/hau'
                    // ];

                    $title = VSSetting::s('gitlab_issue_prefix', '[KH]');
                    $title .= ' '.$postData['name'];
                    if(!empty($postData['phone'])) $title .= ' - '.$postData['phone'];
                    if(!empty($postData['email']) && empty($postData['phone'])) $title .= ' - '.$postData['email'];

                    $data = [
                        'due_date' => VSDateTime::create()->addDay(1)->format(VSDateTime::DB_DATE),
                        'description' => $this->view->render('Contact/gitlab.issue', [
                                            'contact' => $this->model->parseInput($postData)
                                        ], false),
                        'assignee_ids' => 39 // Doan Cong Hau
                    ];

                    try {
                        VSGitlab::newIssue(VSSetting::s('gitlab_api_project_id', ''), $title, $data);
                    }
                    catch(VSException $e) {
                        $this->_notifyGitlabError($contactId);
                    }
                }

                if (VSSetting::s(VSRequest::vs(0) . '_notify_admin_by_email', 1)) {
                    $this->_notifyAdmin($contactId);
                }

                $message = $this->lang->t(VSRequest::vs(0) . '_success_content', 'Chúc mừng bạn đã gửi thông tin liên hệ thành công! Chúng tôi sẽ liên lạc với bạn trong thời gian sớm nhất, xin chân thành cảm ơn!');
                if ($isAjax) {
                    $result['message'] = $message;
                    VSJson::response($result);
                }

                VSAlert::setSuccess($message, $this->lang->t(VSRequest::vs(0) . '_success_title', 'Gửi thông tin thành công'));

                $return = $this->request->post('return');
                if(!empty($return)) {
                    VSRedirect::to($return);
                }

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

            if(DEBUG) {
                foreach($errors as $message) {
                    VSDebug::logError($message);
                }
            }

            $result['errors'] = $errors;
            $result['status']  = false;
            VSJson::response($result);
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            $modelInformation = VSModel::load($this->model, 'Information');
            $informations = $modelInformation->getAll(
                ['status' => 1]
            );
            VSFileHandler::requestFeatured(VSRequest::vs(0).'_information', VSArray::keys($informations));

            $captcha = VSCaptcha::create();

            $this->view->render('Contact/index', array(
                'contactContent' => VSString::htmlDecode(VSLanguagePublic::getInstance()->t('contact_content')),
                'contact'        => $this->model->parseEntity($this->request->post(), $this->model->getFieldPrefix()),
                'captcha'        => $captcha->imageURL(),
                'informations' => $informations
            ));
        }
    }

    public function _notifyGitlabError($contactId) {
        if(empty($contactId)) return;

        $contact = $this->model->getItem($contactId);

        if (VSModule::checkInstall('Attribute') && VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 0)) {
            VSModel::load('Attribute')->loadByObjects([$contact->getId() => $contact]);
        }

        // Send notification to admin email
        $mail = VSMail::getInstance();
        // This for make custom sender for specific module
        if(!empty(VSSetting::s(VSRequest::vs(0) . '_admin_email', ''))) {
            $toEmail = VSSetting::s(VSRequest::vs(0) . '_admin_email', '');

            $toName = '';
            if(!empty(VSSetting::s(VSRequest::vs(0) . '_admin_name', '')))  {
                $toName = VSSetting::s(VSRequest::vs(0) . '_admin_name', '');
            }
        }
        else {
            $toEmail = VSSetting::s('email_admin_address', 'tech@vietsol.net');
            $toName = VSSetting::s('email_admin_name', 'VS System Adminstrator');
        }

        $mail->addTo($toEmail, $toName);
        // Just for developer debug
        if(DEBUG) {
            $toDevEmail = VSSetting::s('email_dev_address', 'tech@vietsol.net');
            $toDevName = VSSetting::s('email_dev_name', 'VS System Adminstrator');
            $mail->addCc($toDevEmail, $toDevName);
        }

        $subject = $this->lang->t(VSRequest::vs(0).'_email_notify_gitlab_error_subject', 'Gửi thông tin đến Gitlab thất bại').' '.VSSetting::s('global_website_name', 'Viet Solution');
        $mail->setSubject($subject);
        $mail->setMessage($this->view->render('Contact/gitlab.issue.error', [
            'contact' => $contact,
        ], false));

        return $mail->send();
    }

    public function _notifyAdmin($contactId) {
        if(empty($contactId)) return;

        $contact = $this->model->getItem($contactId);

        if (VSModule::checkInstall('Attribute') && VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 0)) {
            VSModel::load('Attribute')->loadByObjects([$contact->getId() => $contact]);
        }

        // Send notification to admin email
        $mail = VSMail::getInstance();
        // This for make custom sender for specific module
        if(!empty(VSSetting::s(VSRequest::vs(0) . '_admin_email', ''))) {
            $toEmail = VSSetting::s(VSRequest::vs(0) . '_admin_email', '');

            $toName = '';
            if(!empty(VSSetting::s(VSRequest::vs(0) . '_admin_name', '')))  {
                $toName = VSSetting::s(VSRequest::vs(0) . '_admin_name', '');
            }
        }
        else {
            $toEmail = VSSetting::s('email_admin_address', 'tech@vietsol.net');
            $toName = VSSetting::s('email_admin_name', 'VS System Adminstrator');
        }

        $mail->addTo($toEmail, $toName);
        // Just for developer debug
        if(DEBUG) {
            $toDevEmail = VSSetting::s('email_dev_address', 'tech@vietsol.net');
            $toDevName = VSSetting::s('email_dev_name', 'VS System Adminstrator');
            $mail->addCc($toDevEmail, $toDevName);
        }

        $subject = $this->lang->t(VSRequest::vs(0).'_email_notify_subject', 'Liên hệ từ website').' '.VSSetting::s('global_website_name', 'Viet Solution');
        $mail->setSubject($subject);
        $mail->setMessage($this->view->render('Contact/email.notify.admin', [
            'contact' => $contact,
        ], false));

        return $mail->send();
    }
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57
}
