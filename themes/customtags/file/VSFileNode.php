<?php
/**
 * Class VSFileNode
 * @category CustomTag
 * @package file
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, fileinput 1.0
 */

class VSFileNode extends \Twig_Node
{

    public function __construct($name, $value, $line, $tag = null)
    {
        parent::__construct(array('value' => $value), array('name' => $name), $line, $tag);
    }

    public function compile(Twig_Compiler $compiler)
    {
        $count = count($this->getAttribute('name'));

        $compiler
            ->addDebugInfo($this);
        for ($i = 0; $i < $count; $i++) {
            // Writing key value
            $compiler->write('$_params[] = ');

            if ($i > 0) {
                $compiler->write('"' . $this->getAttribute('name')->getNode($i) . '"');
            } else {
                $compiler->subcompile($this->getAttribute('name')->getNode($i));
            }

            $compiler->raw(';')
                ->raw(PHP_EOL);
        }
        // Writing text value
        $vcount = count($this->getNode('value'));
        for ($i = 0; $i < $vcount; $i++) {
            $compiler
                ->write('$_values[] = ')
                ->subcompile($this->getNode('value')->getNode($i))
                ->raw(';')
                ->raw(PHP_EOL);
        }
        // Calling display
        $compiler
            ->write('call_user_func_array(')
            ->string('VSFileNode::display')
            ->raw(', array($_params, $_values));')
            ->raw(PHP_EOL);

        $compiler
            ->write('unset($_params);unset($_values);')
            ->raw(PHP_EOL);
    }

    public static function display()
    {
        $args = func_get_args();

        $params = VSArray::shift($args);
        $values = VSArray::shift($args);

        $object   = VSArray::shift($params);
        $objectId = VSArray::shift($values);

        $filters        = array();
        $browserSetting = null;
        foreach ($params as $key => $param) {
            if ($param == 'browserSetting') {
                $browserSetting = $values[$key];
                continue;
            }

            $filters[$param] = $values[$key];
        }

        $template = 'File/list';
        if (defined('VS_ADMIN')) {
            $template = 'File/Browser/return.list';
        } elseif (isset($filters['template'])) {
            $template = $filters['template'];
        }

        $modelFile = VSModel::load('File');
        // Convert object to main class
        $object = VSVirtual::translateModule($object);

        $listFileData = array();
        $listFileData = $modelFile->loadData($object, $objectId, $browserSetting->group(), $filters);
        // Load file data by submit form with error
        if (VSRequest::isPost()) {
            $postFileData       = VSRequest::post('files');
            $postFileDataObject = $postFileData['object'][VSString::toLower($object)];

            if (!empty($postFileDataObject[$browserSetting->group()])) {
                $postFileDataGroup = $postFileDataObject[$browserSetting->group()];
                $fileIds           = VSArray::keys($postFileDataGroup);
                $listFileData += $modelFile->loadDataByIds($fileIds, $postFileDataGroup);
            }
        }

// ddd(VSRequest::isPost(),$listFileData, $object, $objectId,$browserSetting, $filters, VSRequest::post());
        $view = VSView::getInstance();
        $view->render($template, array(
            'browserSetting' => $browserSetting,
            'listFileData'   => $listFileData,
        ));
    }
}
