<?php

class VSTagNode extends \Twig_Node
{

    public function __construct($name, $value, $line, $tag = null)
    {
        parent::__construct(array('value' => $value), array('name' => $name), $line, $tag);
    }

    public function compile(Twig_Compiler $compiler)
    {
        $compiler
            ->addDebugInfo($this);
        $compiler
            ->write('$_mytag[] = "' . $this->getAttribute('name')->getNode(0) . '"')
            ->raw(';')
            ->raw(PHP_EOL);
        $compiler
            ->write('$_mytag[] = ')
            ->subcompile($this->getNode('value'))
            ->raw(';')
            ->raw(PHP_EOL);
        $compiler
            ->write('call_user_func_array(')
            ->string('VSTagNode::display')
            ->raw(', $_mytag);')
            ->raw(PHP_EOL);

        $compiler
            ->write('unset($_mytag);')
            ->raw(PHP_EOL);
    }

    public static function display()
    {
        $params = func_get_args();
        // Get parameters
        $key   = $params[0];
        $value = $params[1];
        // Get tags
        $tag = VSTag::getInstance();
        // Current tags of object
        $tags = $tag->getByObject($key, $value);

        if (empty($tags)) {
            echo '';
        } else {
            $language = VSLanguage::loadLanguage();
            $tagPath    = strtolower(VSPath::getInstance()->getAlias('tag/detail/' . $key));
            $tagFormat  = '<a rel="tag" title="'.$language->t($key.'_tag_view', 'Xem nội dung trong chủ đề này').'" href="' . BASE_URL . $tagPath . '/%s" class="tag-ouput">%s</a>';
            $tagsString = '';
            foreach ($tags as $tag) {
                $tagsString .= sprintf($tagFormat, $tag->getSlug(), $tag->getName());
            }

            $html = '
                <div class="tags-output">
                    <i class="fa fa-tags"></i>' . $tagsString . '
                </div>';

            echo $html;
        }
    }
}
