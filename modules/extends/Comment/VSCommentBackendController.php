<?php
/**
 * Class VSCommentBackendController
 * @category Module
 * @package Comment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCommentBackendController extends VSControllerBackend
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
        $this->view->addNav($this->lang->t('project_nav',"Bình luận"),'comment');
    }

    public function postSend() {
        $posts = array();
        foreach($this->request->post('data') as $field) {
            $posts[$field['name']] = $field['value'];
        }

        try {
            if(empty($posts['comments_content'])) {
                throw new VSException("Nội dung bình luận không được để trống",'comment_empty');
            }

            if(strlen($posts['comments_content']) < 6) {
                throw new VSException("Nội dung bình luận phải có ít nhất 6 ký tự",'comment_too_short');
            }

            $id = $this->model->add($posts);
            $item = $this->model->getItem($id);
            $this->view->render('Comment/response',array('list' => array($item)));
        }
        catch(VSException $e) {
            VSResponse::headerCode(400);
            echo $e->message();
        }
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('comment_nav_index',"Danh sách bình luận"));
        // $this->__getData();
        $this->view->make();
    }
}
