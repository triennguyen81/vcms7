<?php
/**
 * Class VSLanguageNode
 * @category CustomTag
 * @package Lang
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSLanguageNode extends \Twig_Node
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
            $compiler
                ->write('$_mytag[] = "' . $this->getAttribute('name')->getNode($i) . '"')
                ->raw(';')
                ->raw(PHP_EOL);
        }
        // Writing text value
        $vcount = count($this->getNode('value'));
        for ($i = 0; $i < $vcount; $i++) {
            $compiler
                ->write('$_mytag[] = ')
                ->subcompile($this->getNode('value')->getNode($i))
                ->raw(';')
                ->raw(PHP_EOL);
        }
        // Calling display
        $compiler
            ->write('call_user_func_array(')
            ->string('VSLanguageNode::display')
            ->raw(', $_mytag);')
            ->raw(PHP_EOL);

        $compiler
            ->write('unset($_mytag);')
            ->raw(PHP_EOL);
    }

    public static function display()
    {
        $params = func_get_args();
        $noEdit = false;

        if ($params[0] == 'noedit') {
            $noEdit = true;
            VSArray::shift($params);
        }

        $key   = VSArray::shift($params);
        $value = VSArray::shift($params);

        if (defined('VS_ADMIN')) {
            $lang = VSLanguageBackend::getInstance();
        } else {
            $lang = VSLanguagePublic::getInstance();
        }

        $text  = $lang->t($key, $value);
        $admin = VSAdmin::getInstance()->getAuthenticatedAdmin();

        if($admin instanceof VSAdminEntity
        && $admin->mode() == 'language') {
            if (!$noEdit && defined('VS_ADMIN') && VSSetting::s('admin_language_mode_listing_item',0) == 0) {
                echo '<a href="#" id="lang_key" class="editable-text" data-type="text" data-pk="' .
                    $key . '" data-value="' . $text . '" data-url="' . BASE_URL . BASE_ADMIN . '?vs=language/quickedit">' .
                    $text . "</a>";
                return;
            }

            $lang->addPageLanguageItem($key, $text);
        }

        if (!empty($params)) {
            $text = vsprintf($text, $params);
        }

        echo $text;
    }
}
