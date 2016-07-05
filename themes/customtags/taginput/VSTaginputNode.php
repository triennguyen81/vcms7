<?php

class VSTaginputNode extends \Twig_Node
{

    public function __construct($name, $value, $line, $tag = null)
    {
        parent::__construct(array('value'=> $value), array('name' => $name), $line, $tag);
    }

    public function compile(Twig_Compiler $compiler)
    {
        $compiler
            ->addDebugInfo($this);
        $compiler
                ->write('$_mytag[] = "'.$this->getAttribute('name')->getNode(0).'"')
                ->raw(';')
                ->raw(PHP_EOL);
        $compiler
            ->write('$_mytag[] = ')
            ->subcompile($this->getNode('value'))
            ->raw(';')
            ->raw(PHP_EOL);
        $compiler
            ->write('call_user_func_array(')
            ->string('VSTaginputNode::display')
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
        $key = $params[0];
        $value = $params[1];
        // Get language
        $lang = VSLanguageBackend::getInstance();
        // Get tags
        $moduleName = VSRequest::vs(0);
        $tag = VSTag::getInstance();
        // Current tags of object
        if(VSRequest::isPOST()) {
            $tagsString = VSRequest::post($key);
        }
        else {
            $tags = $tag->getTagsInput($moduleName,$value);
            $tagsString = implode(", ", $tags);
        }
        $popularFormat = '<a href="javascript:void(0);" class="tagElement">%s</a>';

        $html = '
        <div class="form-group">
            <label for="'.$key.'">'.$lang->t('tag_form_input',"Thẻ nội dung").'</label>
            <textarea class="tagInput form-control" id="'.$key.'" name="'.$key.'" placeholder="'.$lang->t('tag_form_placeholder',"Nhập vào thẻ hoặc chọn bên dưới").'">'.$tagsString.'</textarea>
            '.VSString::implode(", ", $tag->getPopular(),$popularFormat).'
        </div>
        ';

        echo $html;
    }
}
