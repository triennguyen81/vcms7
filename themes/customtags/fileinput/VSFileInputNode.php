<?php
/**
 * Class VSFileInputNode
 * @category CustomTag
 * @package fileinput
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, fileinput 1.0
 */

class VSFileInputNode extends \Twig_Node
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
            ->string('VSFileInputNode::display')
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

        $groupName = VSArray::shift($params);
        if ($groupName !== 'group') {
            throw new VSException(__METHOD__ . ' - No type defined');
        }

        $groupValue = VSArray::shift($values);

        $dataBrowserSettings = array(
            'object'    => $object,
            'object_id' => $objectId,
            'group'     => $groupValue,
        );

        foreach ($params as $key => $param) {
            $dataBrowserSettings[$param] = $values[$key];
        }

        $moduleSettingKey = $object;
        if (!empty($dataBrowserSettings['alternate'])) {
            $moduleSettingKey = $dataBrowserSettings['alternate'] . '_category';
        }

        // Check setting if allow to render this. If not, just return.
        if (empty(VSSetting::s($moduleSettingKey . '_fileinput_show_' . $groupValue, 0))) {
            return;
        }

        $view           = VSView::getInstance();
        $browserSetting = new VSFileBrowserSetting($dataBrowserSettings);

        $output = $view->render('File/Input/container', [
            'browserSetting' => $browserSetting,
        ], false);

        echo $output;
    }
}
