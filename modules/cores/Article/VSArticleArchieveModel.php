<?php
/**
 * Class VSArticleArchieveModel
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'Type' . DS . 'VSStatus' . PHP_EXT;

class VSArticleArchieveModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'archieved_articles';
    protected $_primaryKey     = 'archieved_articles_id';
    protected $_fieldPrefix    = 'archieved_articles_';

    public function save(VSArticleEntity $article) {
        // Compile new field name
        $data = [];
        foreach($article->getMappingData() as $field => $value) {
            $field = VSString::replace($field,'articles_');
            $data[$field] = $value;
        }
        
        unset($data['id']);
        $data['article_id'] = $article->getId();
        $log = VSArray::last($article->getLogs());

        if(!empty($log)) $data['log_id'] = $log->getId();
        
        $archieveId = $this->add($data, ['check_slug' => false]);

        return $this->getItem($archieveId);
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
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
