<?php
/**
 * Class VSWebdesignConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Converter 1.0
 */

class VSWebdesignConverter extends VSModelBackend
{
    const TABLE_PREFIX          = 'vietsol_';
    protected $_sourceTableName = self::TABLE_PREFIX . 'webdesign_projects';
    protected $_sourcePrefix    = 'project';

    protected $_tableFile  = self::TABLE_PREFIX . 'files';
    protected $_prefixFile = 'file';

    protected $_tableName   = TABLE_PREFIX . 'articles';
    protected $_fieldPrefix = 'articles_';

    public function __construct()
    {
        parent::__construct();
        $this->run();
    }

    public function run()
    {
        $page = intval(VSRequest::get('page'));
        $page = empty($page)?1:$page;
        $pageSize    = 30;
        $startRow    = $pageSize * ($page - 1);

        $DB        = new VSConverterDB();
        $sourceSql = 'SELECT f.*, p.* FROM ' . $this->_sourceTableName . ' p
            LEFT JOIN ' . $this->_tableFile . ' f
                ON f.' . $this->_prefixFile . 'Id = p.' . $this->_prefixFile . 'ID
            ORDER BY ' . $this->_sourcePrefix . 'Id LIMIT ' . $startRow . ',' . $pageSize;
        $data = $DB->query($sourceSql);
        $DB   = null; // Close connection

        if (empty($data)) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'webdesign', 'Article'
            ));

            VSRedirect::to('converter/convert');
        }
        // ddd($data);

        $modelFile           = VSModel::load('File');
        $modelArticle        = VSModel::load('Article');

        foreach ($data as $row) {
            $fileName = $row[$this->_prefixFile . 'UploadTime'];
            // Process moving file
            $fileId      = null;
            $hasFileName = $modelFile->hasName($fileName);
            if ($hasFileName) {
                $file   = $modelFile->getByName($fileName);
                $fileId = $file->getId();
            }

            $content = VSHTML::decode($row[$this->_sourcePrefix . 'Intro']);
            $title   = $row[$this->_prefixFile . 'Name'];
            $slug    = VSString::slugify($title);
            if (empty($slug) && !empty(trim($title))) {
                $slug = $title;
            }

            $publishedAt = VSDateTime::createFromFormat('U', $row[$this->_prefixFile . 'UploadTime']);
            $dataArticle = array(
                'virtual'    => 'Website',
                'title'      => $row[$this->_prefixFile . 'Name'],
                'slug'       => $slug,
                'intro'      => $row[$this->_prefixFile . 'Description'],
                'content'    => $content,
                'status'     => 1,
                'author_id'  => 1,
                'publish'    => true,
                'start_date' => $publishedAt->format('d/m/Y'),
                'hour'       => $publishedAt->format('H'),
                'minute'     => $publishedAt->format('i'),
                'lang'       => 'vi',
            );

            try {
                $articleId = $modelArticle->add($dataArticle);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                continue;
            }

            $article = $modelArticle->getItem($articleId);
            if (null !== $fileId) {
                $modelFile->addData($article, array(
                    'object'   => array(
                        'Article' => array(
                            'image' => array(
                                array(
                                    'file_id' => $fileId,
                                    'link'    => $row[$this->_prefixFile . 'Url'],
                                ),
                            ),
                        ),
                    ),
                    'featured' => array(
                        'Article' => array(
                            'image' => $fileId,
                        ),
                    ),
                ));
            }
        }

        $totalRows = count($data);
        VSAlert::setSuccess(VSString::format(
            'Chuyển đổi dữ liệu cho %d records thành công!',
            $totalRows
        ));

        if ($totalRows < $pageSize) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'News', 'Article'
            ));

            VSSession::forget('converter_is_first_time');
            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', array(
            'page' => $page,
        ));
    }
}
