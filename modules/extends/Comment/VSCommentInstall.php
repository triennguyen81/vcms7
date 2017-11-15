<?php
/**
 * Class VSCommentInstall
 * @category Module
 * @package Comment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCommentInstall extends VSInstaller implements VSInstallerInterface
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
        // These must be declared, the latest info of module
        $this->_setTitle("Bình luận");
        $this->_setDescription("Quản lý và cho phép người dùng gửi bình luận cho bất kỳ đối tượng nào ứng dụng chức năng này.");
        $this->_setClass($this);
        $this->_setVersion("1.2"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.5"); // Compatible version of CMS
        // $this->_setDependencies(array('Category','Admin'));
        // ->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Bình luận', 'comment')->setIcon('wechat')
        ;
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('comments')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('reply_id')->setInt(11)->unsigned()->addComment('Trả lời cho id bình luận')
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề bình luận')
                ->addColumn('content')->setText()->addComment('Nội dung bình luận')
                ->addColumn('author_id')->setInt(11)->unsigned()->addComment('Id người post')
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('item_id')->setInt(11)->unsigned()->addComment('Id đối tượng')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ->addIndex(array('object_type', 'item_id'))
        ->addVersion('1.1')
            ->addTable('comments')
                ->addColumn('rate')->setTinyInt(2)->notNull()->addComment('Chỉ số đánh giá bình luận')
                ->addColumn('by')->setVarchar(128)->addComment('Tên người gửi đánh giá')
        ->addVersion('1.2')
            ->addTable('comments')
                ->renameColumn('item_id')->setInt(11)->unsigned()->addComment('Id đối tượng')
        ;
        parent::_init();
    }

    public function initData()
    {

    }
}
