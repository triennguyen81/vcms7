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

    public function announcements()
    {
        $courseId   = $this->request->vs(2);
        $announcements       = $this->modelAnnouncement->getAll($courseId);
        $course     = $this->model->getItem($courseId);
        $outputData = array(
            'announcements'      => $announcements,
            'course'    => $course,
        );

        $this->view->render('Course/Announcement/index', $outputData);
    }

    public function postSaveAnnouncement()
    {
        $announcement = $this->_checkRequestId($this->modelAnnouncement);
        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Course/Announcement/form', array(
                'announcement' => $this->modelAnnouncement->parseEntity($this->request->post()),
            ));

            return;
        }
        
        try {
            $this->modelAnnouncement->start();
            if (false === $announcement) {
                $announcementId = $this->modelAnnouncement->add($data);
                $msg            = $this->lang->t('course_announcement_add_success', "Thêm thông báo mới thành công!");
            } else {
                $this->modelAnnouncement->edit($announcement->getId(), $data);
                $announcementId = $announcement->getId();
                $msg            = VSString::format(
                    $this->lang->t('course_announcement_edit_success', "Thông báo %s (#%d) được cập nhật thành công!"),
                    $title, $id
                );
            }
            $this->modelAnnouncement->end();

            VSAlert::setSuccess($msg);

            $courseId = $this->modelAnnouncement->getItem($announcementId)->getCourseId();
            VSRedirect::to(VSRequest::vs(0) . '/manage/' . $courseId.'/announcements');
        } catch (VSException $e) {
            $this->modelAnnouncement->back();

            VSAlert::setError($e->message());

            $this->view->render('Course/Announcement/form', array(
                'courseAnnouncement' => $this->modelAnnouncement->parseEntity($data),
            ));
        }
    }

    public function editAnnouncement($course)
    {
        $announcementId = $this->request->vs(4);

        //đường dẫn
        // course/manage/{{courseId}}/function: editAnnouncement/{{announcementId}}

        try {
            $announcement = $this->modelAnnouncement->getItem($announcementId);
            $admin        = $this->modelAdmin->getItem($announcement->getAuthorId());

            $data = array(
                'course'       => $course,
                'admin'        => $admin,
                'announcement' => $announcement,
            );

            $this->view->render('Course/Announcement/form', $data);
        } catch (VSException $e) {
            VSAlert::setError($e->message());

            VSRedirect::to(VSRequest::vs(0) . '/manage/' . $course->getId() . '/announcements');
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

        VSRedirect::to(VSRequest::vs(0) . '/manage/' . $course->getId() . '/announcements');
    }

    public function postSearchAnnouncement()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/searchAnnouncement/' . $this->request->vs(2) . '&' . $paramsString);
    }

    public function searchAnnouncement()
    {
        $keyword  = VSRequest::get('keyword');
        $courseId = $this->request->vs(2);
        $course   = $this->model->getItem($courseId);

        try {
            $announcements = $this->modelAnnouncement->search($keyword, $courseId);

            $this->view->render('Course/Announcement/index', array(
                'announcements' => $announcements,
                'course'        => $course,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0) . '/manage/' . $courseId . '/announcements');
        }
    }

    public function comments()
    {
        $announcementId = $this->request->vs(2);
        $announcement   = $this->modelAnnouncement->getItem($announcementId);
        $comments          = $this->modelComment->getAll($announcementId);
        $data                 = array(
            'comments'  => $comments,
            'announcement' => $announcement,
        );

        $link = VSRequest::vs(0) . '/manage/' . $announcement->getCourseId() . '/announcements';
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

        VSRedirect::to(VSRequest::vs(0) . '/manage/' . $announcementId->getId() . '/comments');
    }

    public function postSearchComment()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/searchComment/' . $this->request->vs(2) . '&' . $paramsString);
    }

    public function searchComment()
    {
        $announcementId = $this->request->vs(2);
        $announcement   = $this->modelAnnouncement->getItem($announcementId);

        $keyword = VSRequest::get('keyword');

        try {
            $comments = $this->modelComment->search($keyword, $announcementId);

            $link = VSRequest::vs(0) . '/manage/' . $announcement->getCourseId() . '/announcements';
            $this->view->addNav($this->lang->t('announcement_header', 'Quản lý thông báo'), $link);

            $this->view->render('Course/Comment/index', array(
                'comments'      => $comments,
                'announcement'  => $announcement,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0) . '/manage/' . $announcementId . '/comments');
        }
    }
}
