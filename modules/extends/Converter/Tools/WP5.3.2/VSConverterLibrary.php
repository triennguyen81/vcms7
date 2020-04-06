<?php
/**
 * Class VSConverterLibrary
 * Holding some pool function to support converting.
 * @category Converter
 * @package Module
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2020 VCMS Team
 * @version 1.0
 * @since VCMS 7.5.4
 */
class VSConverterLibrary {
    private static $__instance = null;
    public $modelComment = null;

    public static function compileIntro($postContent = '') {
        $intro = strstr($postContent, '<!--more-->', true);
        if(substr_count($intro, '<p') > substr_count($intro,'</p>')) {
            $intro .= '</p>';
        }

        return $intro;
    }

    public static function compilePost($postContent = '') {
        $content = nl2br($postContent);
        
        $pattern = '/\[caption([^\]]+)align="([^"]+)"\s+width="(\d+)"\]([^\[]+)\[\/caption\]/';
		preg_match_all($pattern, $content, $matches);
		$content = preg_replace($pattern, '<div$1style="width: $3px" class="caption-wrapper $2">$4</div>', $content);
        
        return $content;
    }

    public static function addComments(VSArticleEntity $article, $wpPostID = 0) {
        $instance = self::getInstance();

        $DB        = new VSConverterDB();
        $commentSql = 'SELECT c.* FROM wp_comments c
            WHERE c.comment_post_ID ='.$wpPostID.' AND c.comment_approved!="spam"
            ORDER BY comment_parent,comment_ID';
        $dataComments = $DB->query($commentSql);
        $DB   = null; // Close connection

        foreach($dataComments as $row) {
            $dataComment = [
                'title' => $row['comment_author'],
                'author' => $row['comment_author'],
                'content' => $row['comment_content'],
                'author_id' => !empty($row['user_id'])?1:0,
                'object_type' => $article->getVirtual(),
                'object_id' => $article->getId(),
                'status' => $row['comment_approved'],
                'author_email' => $row['comment_author_email'],
                'author_url' => $row['comment_author_url'],
                'author_ip' => $row['comment_author_IP'],
                'reply_id' => empty(intval($row['comment_parent']))?0:$dataMapComment[$row['comment_parent']],
                'created_at' => $row['comment_date']
            ];

            try {
                $commentId = $instance->modelComment->add($dataComment);
                $dataMapComment[$row['comment_ID']] = $commentId;
                VSAlert::setSuccess(
                    'Thêm bình luận của tác giả <b>'.$row['comment_author'].'</b> cho bài viết <b>'.$article->getTitle().'</b> thành công'
                );
            } catch(VSException $e) {
                VSAlert::setError($e->message());
            }
        }
    }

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
        $this->modelComment = VSModel::load('Comment');
    }
}