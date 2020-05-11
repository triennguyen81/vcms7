<?php
/**
 * Class VSImageConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4, Converter 1.0
 */

// require_once __DIR__.DS.'VSConverterLibrary'.PHP_EXT;

class VSImageConverter extends VSModelBackend
{
    const TABLE_PREFIX          = 'vcms_';
    protected $_sourceTableName = self::TABLE_PREFIX . 'files_';

    public $modelFile = null;
    public $modelFolder = null;

    public function __construct()
    {
        parent::__construct();

        // Loading neccessary model
        $this->modelFile = VSModel::load('File');
        $this->modelFolder = VSModel::load($this->modelFile, 'Folder');

        $this->run();
    }

    /**
     * Process to move a file from Wordpress upload to VCMS upload and creating logical file.
     *
     * @param PHPHtmlParser\Dom\HtmlNode $imgSrc
     * @return void
     */
    private function __copyImage($originalImgSrc) {
        $convertedFolderName = 'Blogspot Converted Images';
        /**
         * Creating folder if not existed
         */ 
        // First get the root folder
        $rootFolder = $this->modelFolder->getNode();
        // Check if folder existed
        if(!$this->modelFolder->hasName($convertedFolderName, $rootFolder->getId())) {
            // Create it
            $storingFolder = $this->modelFolder->add([
                'title' => $convertedFolderName,
                'parent_id' => $rootFolder->getId(),
                'description' => 'Store images converted from Wordpress'
            ]);
        } else {
            $storingFolder = $this->modelFolder->getByName($convertedFolderName, $rootFolder->getId());
        }
        /**
         * Compile image data
         */
        $imgURL = $originalImgSrc;

        $name = VSString::getLast($imgURL,'/');
        $safeFileName = VSFile::filterName($name);
        $fileName = VSString::getLast($imgURL);
        $fileExtension = VSFile::getExtension($safeFileName);
        $fileType = VSFileType::getByExtension($fileExtension);
        $fileSize = 0;//filesize($imgPath);
        // ddd($originalImgSrc,$fileType,$safeFileName);
        $time = VSDateTime::create();
        $dataFile = [
            'name' => VSFile::getName($safeFileName),
            'extension' => $fileExtension,
            'title' => $fileName,
            'type_id' => $fileType->getId(),
            'size' => $fileSize,
            'created_at' => $time->format(VSDateTime::DB_DATETIME),
            'folder_id' => $storingFolder->getId(),
            'real_folder' => $time->format('Y-m-d'),
            'storage_type' => VSFileStorageType::LOCAL,
        ];

        // Moving physical file and create logical file
        try {
            // $originalName = VSString::removeLast($fileName, '-');
            // $originalFileName = $originalName.'.'.$dataFile['extension'];
            // If file name already imported just get file to link it
            if($this->modelFile->hasName($dataFile['name'])) {
                $file = $this->modelFile->getByName($dataFile['name']);
                // $originalFile = $this->modelFile->getByName($originalName);
                return $file;
                // return [
                //     'file' => $file,
                //     'original' => $originalFile
                // ];
            }

            // Destination directory
            $directory = VS_UPLOAD_FILE_PATH . VSString::replace($time->format('Y-m-d'), '-', DS) . DS;
            VSDir::make($directory);

            $destinationPath = $directory . $dataFile['name'] . '.' . $dataFile['extension'];
            // If file name has exists then rename file name with timestamp suffix
            if (is_file($destinationPath) && file_exists($destinationPath)) {
                $dataFile['name'] .= '-' . time();
                $safeFileName = $dataFile['name'] . '.' . $dataFile['extension'];
                $destinationPath  = $directory . $safeFileName;
            }

            // Start moving file
            VSFile::copy($imgURL, $destinationPath);

            $this->modelFile->start();
            $fileId = $this->modelFile->add($dataFile);
            // Retrieving file
            $file = $this->modelFile->getItem($fileId);
            
            $this->modelFile->end();
            VSAlert::setSuccess(VSString::format(
                'File <b>%s</b> được chuyển đổi sang <b>%s</b> thành công',
                $imgURL, $destinationPath
            ));
        }
        catch(VSException $e) {
            $this->modelFile->back();
            VSAlert::setError($e->message());
            return null;
        }

        return $file;
    }

    /**
     * Run method to convert data for Page module.
     */
    public function run()
    {
        $page = intval(VSRequest::get('page'));
        if(empty($page)) $page = 1;

        $pageSize    = 10;

        $modelArticle = VSModel::load('Article');
        $articles = $modelArticle->getAll([
            'module' => 'Article',
            'paging' => true,
            'limit' => $pageSize,
            'sort' => ['id' => 'DESC']
        ]);

        if (empty($articles)) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Image', 'File'
            ));

            VSRedirect::to('converter/convert');
        }

        $articleCount = 0;
        $convertedArtile = 0;
        foreach ($articles as $article) {
            $articleCount++;
            // Start transaction
            $hasImage = false;
            $count = 0;
            $firstFile = null;
            // Grab images from post content
            $content = $article->getContent();
            $pattern = '/<a(.*?)href="(.*?)"(.*?)><img(.*?)src="(.*?)"(.*?)\/>/';
            preg_match_all($pattern, $content, $imgMatches);
            // ddd($imgMatches);
            $count = 0;
            foreach($imgMatches[2] as $key => $originalImgSrc) {
                // Pass image not uploaded by Wordpress
                if(!VSString::has($originalImgSrc,'blogspot.com')) continue;
                if(VSString::has($originalImgSrc,'.html')) continue;

                $file = $this->__copyImage($originalImgSrc);
                if(null === $file) continue;
                // Flag content has image to process
                $hasImage = true;
                $count++;
                
                $content = VSString::replace($content,$originalImgSrc,$file->getURL());
                $content = VSString::replace($content,$imgMatches[5][$key], $file->getThumbURL(640));
                
                if($count == 1 && null === $firstFile) {
                    $firstFile = $file;
                }
            }
            
            $article->setContent($content);
            // If content have no image, ignore following process
            if(!$hasImage) {
                VSAlert::setWarning(VSString::format(
                    'Bài viết <b>%s</b> không có hình ảnh nào để chuyển đổi', $article->getTitle()
                ));

                continue;
            }

            try {
                $dataArticle = $article->toArray();
                // Adding featured file from first image
                $dataArticle['files'] = [
                    'object' => [
                        'article' => [
                            'image' => [
                                [
                                    'file_id' => empty($firstFile->getId())?1:$firstFile->getId()
                                ]
                            ]
                        ]
                    ],
                    'featured' => [
                        'article' => [
                            'image' => empty($firstFile->getId())?1:$firstFile->getId()
                        ]
                    ]
                ];

                $modelArticle->start();
                $modelArticle->edit($article->getId(), 
                    $dataArticle
                );
                
                // Commit transaction
                $modelArticle->end();
                $convertedArticle++;

                VSAlert::setSuccess(VSString::format(
                    'Bài viết <b>%s</b> đã được chuyển đổi thành công', $article->getTitle()
                ));

            } catch (VSException $e) {
                VSAlert::setError($e->message());
                // Back transaction
                $modelArticle->back();
                continue;
            }
        }

        VSAlert::setSuccess(VSString::format(
            '<b>Chuyển đổi dữ liệu cho %d records thành công!</b>',
            $convertedArticle
        ));

        if($articleCount < $pageSize) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Image','File'
            ));

            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', [
            'page' => $page,
        ]);
    }
}
