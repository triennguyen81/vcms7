<?php
/**
 * Class VSPostConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4, Converter 1.0
 */

class VSPostConverter extends VSModelBackend
{
    public function __construct()
    {
        parent::__construct();
        $this->run();
    }

    private function __upload()
    {
        VSAlert::setInfo('Vui lòng upload file export từ Blogspot trước khi thực hiện convert.');

        $directory = VS_UPLOAD_FILE_PATH . 'Convert'.DS;
        $objects = VSDir::all($directory);

        $view = VSView::getInstance();
        $view->render('Converter/upload', [
            'uploadedFiles' => $objects
        ]);
    }

    public function run()
    {
        $page = intval(VSRequest::get('page'));

        if (empty($page)) {
            $this->__upload();
            return;
        }
        
        $modelArticle = VSModel::load('Article');
        $modelPath = VSModel::load('Path');

        $savedCategories = VSSession::get('converter_blogspot_categories');

        // require_once __DIR__.DS.'VSBlogspotModel'.PHP_EXT;
        // $modelBlog = VSBlogspotModel::getInstance();
        // if($page == 1) {
        $directory = VS_UPLOAD_FILE_PATH . 'Convert'.DS;
        $content = file_get_contents($directory.VSRequest::get('file'));
        preg_match_all('/<entry><id>tag:blogger.com,1999:blog-[0-9]+.(post|page)(.*?)<\/id>(.*?)<\/entry>/', $content, $entryMatches);
        foreach($entryMatches[0] as $entryMatch) {
            preg_match_all('/<published>(.*?)<\/published>(.*?)<category(.*?)\/><title type=\'text\'>(.*?)<\/title><content type=\'html\'>(.*?)<\/content>(.*?)(<link rel=\'alternate\' type=\'text\/html\' href=\'(.*?)\'[^>]+>)/', $entryMatch, $matches);
            // Ignoring comment
            if(VSString::has($matches[3][0],'kind#comment')) continue;

            $moduleName = 'Article';
            if(VSString::has($matches[3][0],'kind#page')) $moduleName = 'Page';

            // Published time parsing
            $strTime = VSString::getFirst($matches[1][0],'.').'+07:00';
            // ddd($strTime);
            $title = $matches[4][0];

            $dt = VSDateTime::createFromFormat('Y-m-d\TH:i:sP',$strTime);
            $content = VSString::replace(VSHTML::decode($matches[5][0]),'div','p');
            $content = VSString::replace($content,'<br />');
            
            $pattern = "/<p[^>]*><\\/p[^>]*>/"; 
            $content = preg_replace($pattern,'',$content);
            // ddd($content);
            $dataArticle = [
                'virtual' => $moduleName,
                'lang' => 'vi',
                'status' => 1,
                'title' => $title,
                'slug' => VSString::slugify($title),
                'intro' => VSString::safeTruncate(VSString::stripTags($content),512),
                'content' => $content,
                'published' => true,
                'start_date' => $dt->format('d/m/Y'),
                'hour'       => $dt->format('H'),
                'minute'     => $dt->format('i'),
                'created_at' => $dt->format(VSDateTime::DB_DATETIME),
                'author_id' => 1,
                'author_profile_id' => 1
            ];

            // Compile categories data
            preg_match_all('/term=\'(.*?)\'/', $matches[3][0], $categoryMatches);
            foreach($categoryMatches[1] as $categoryMatch) {
                $categorySlug = VSString::slugify($categoryMatch);
                if(!isset($savedCategories[$categorySlug])) continue;

                $dataArticle['articles_categories'][] = $savedCategories[$categorySlug];
            }
            
            try {
                $modelArticle->start();
                $articleId = $modelArticle->add($dataArticle);
                $article = $modelArticle->getItem($articleId);
                // Adding article path
                $modelPath->addPath($article);

                $modelArticle->end();
                VSAlert::setSuccess('Thêm bài viết <b>'.$title.'</b> thành công!');
            } catch(VSException $e) {
                $modelArticle->back();
                VSAlert::setError($e->message());
            }
        }
        // }

    
        VSAlert::setSuccess(VSString::format(
            'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
            'Post', 'Article'
        ));

        VSRedirect::to('converter/convert');
    }
}
