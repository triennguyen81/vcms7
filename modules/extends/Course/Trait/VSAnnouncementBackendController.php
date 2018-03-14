<?php
/**
 * Class VSAnnouncementBackendControllerTrait
 * @category Module
 * @package Course
 * @author Tai Pham <tai.pt@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5
 */

trait VSAnnouncementBackendControllerTrait
{
    public function addAnnouncement()
    {
        $course = $this->_checkRequestId();

        $data = array(
            'course' => $course,
        );
        $this->view->render('Course/Announcement/form', $data);
    }

    public function announcement()
    {
        $courseId   = $this->request->vs(2);
        $list       = $this->modelAnnouncement->getAll($courseId);
        $course     = $this->model->getItem($courseId);
        $listAdmin  = $this->modelAdmin->getAll();
        $outputData = array(
            'list'      => $list,
            'course'    => $course,
            'listAdmin' => $listAdmin,
        );

        $this->view->render('Course/Announcement/index', $outputData);
    }

    public function postSaveAnnouncement()
    {
        $announcement = $this->_checkRequestId($this->modelAnnouncement);

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);

        // $listFileIds = $this->request->post('hd_file_course_ids');

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Course/Announcement/form', array(
                'announcement' => $this->modelAnnouncement->parseEntity($this->request->post()),
            ));

            return;
        }
        // ddd($data);
        try {
            $this->modelAnnouncement->start();
            if (false === $announcement) {
                $announcementId = $this->modelAnnouncement->add($data);
                $msg            = $this->lang->t('course_add_success', "Thêm thông báo mới thành công!");
            } else {
                $this->modelAnnouncement->edit($announcement->getId(), $data);
                $announcementId = $announcement->getId();
                $msg            = VSString::format(
                    $this->lang->t('course_edit_success', "Thông báo %s (#%d) được cập nhật thành công!"),
                    $title, $id
                );
            }
            $this->modelAnnouncement->end();

            VSAlert::setSuccess($msg);

            $courseId = $this->modelAnnouncement->getItem($announcementId)->getCourseId();
            VSRedirect::to(VSRequest::vs(0) . '/announcement/' . $courseId);
        } catch (VSException $e) {
            $this->modelAnnouncement->back();

            VSAlert::setError($e->message());

            $this->view->render('Course/Announcement/form', array(
                'courseAnnouncement' => $this->modelAnnouncement->parseEntity($data),
            ));
        }
    }

    public function editAnnouncement()
    {
        $id = $this->request->vs(2);

        try {
            $announcement = $this->modelAnnouncement->getItem($id);
            $course       = $this->model->getItem($announcement->getCourseId());
            $admin        = $this->modelAdmin->getItem($announcement->getAuthorId());

            $data = array(
                'course'             => $course,
                'admin'              => $admin,
                'courseAnnouncement' => $announcement,
            );

            // VSFileHandler::request('CourseAnnouncement', $courseAnnouncement->getId());

            $this->view->render('Course/Announcement/form', $data);
        } catch (VSException $e) {
            VSAlert::setError($e->message());

            VSRedirect::to(VSRequest::vs(0) . '/announcement/' . $course->getId());
            // VSRedirect::to('Course');
        }
    }

    public function deleteAnnouncement()
    {
        $announcementId = $this->request->vs(2);
        $courseId       = $this->modelAnnouncement->getItem($announcementId)->getCourseId();

        try {
            $item = $this->modelAnnouncement->getItem($announcementId);

            $this->modelAnnouncement->start();
            $this->modelAnnouncement->remove($announcementId);
            $this->modelAnnouncement->end();

            $msg = sprintf($this->lang->t('delete_announcement_success', "Thông báo %s (#%d) đã được xoá thành công!"), $item->getTitle(), $announcementId);

            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            $this->modelAnnouncement->back();
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::vs(0) . '/announcement/' . $courseId);
    }

    public function postMultiUpdateAnnouncement()
    {
        $courseId = $this->request->vs(2);
        parent::postMultiUpdate('/announcement/' . $courseId, $this->modelAnnouncement);
    }

    public function postSearchAnnouncement()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/search&' . $paramsString);
    }

    public function searchAnnouncement()
    {
        $keyword = VSRequest::get('keyword');

        try {
            $list = $this->model->search($keyword);

            $this->view->render('Course/Announcement/index', array(
                'list' => $list,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function comment()
    {
        $courseAnnouncementId = $this->request->vs(2);
        $courseAnnouncement   = $this->modelAnnouncement->getItem($courseAnnouncementId);
        $listComment          = $this->modelComment->getAll($courseAnnouncementId);
        $listAdmin            = $this->modelAdmin->getAll();
        $data                 = array(
            'listComment'  => $listComment,
            'announcement' => $courseAnnouncement,
            'listAdmin'    => $listAdmin,
        );

        $link = VSRequest::vs(0) . '/announcement/' . $courseAnnouncement->getCourseId();
        $this->view->addNav($this->lang->t('announcement_header', 'Quản lý thông báo'), $link);

        $this->view->render('Course/Comment/index', $data);
    }

    public function deleteComment()
    {
        $commentId      = $this->request->vs(2);
        $announcementId = $this->modelComment->getItem($commentId)->getAnnouncementId();

        try {
            $item = $this->modelComment->getItem($commentId);

            $this->modelComment->start();
            $this->modelComment->remove($commentId);
            $this->modelComment->end();

            $msg = sprintf($this->lang->t('delete_comment_success', "Bình luận %s (#%d) đã được xoá thành công!"), $item->getTitle(), $commentId);

            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            $this->modelComment->back();
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::vs(0) . '/comment/' . $announcementId);
    }

    public function postMultiUpdateComment()
    {
        $announcementId = $this->request->vs(2);
        parent::postMultiUpdate('/comment/' . $announcementId, $this->modelComment);
    }
}
