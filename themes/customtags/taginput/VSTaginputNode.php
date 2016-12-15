<?php

class VSTaginputNode extends \Twig_Node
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
        $moduleName   = $params[0]; // real module name (not virtual module)
        $fieldName = $moduleName."_tags";
        $objectId = $params[1];

        // Get language
        $lang = VSLanguageBackend::getInstance();
        // Get tags
        $Tag = VSTag::getInstance();
        // Current tags of object
        if (VSRequest::isPOST()) {
            // For form submiting
            $tagsString = VSRequest::post($fieldName);
            $tagsArray  = VSRequest::post($fieldName);
        } elseif(!empty($objectId)) {
            // For editing
            $tags       = $Tag->getByObject($moduleName, $objectId);
        }

        $html = '
        <div class="form-group">
            <label for="' . $fieldName . '">' . $lang->t('tag_form_input', "Thẻ nội dung") . '</label>
            <select class="input-tags form-control" id="' . $fieldName . '" name="' . $fieldName . '[]" multiple>';

        foreach ($tags as $tag) {
            $html .= '<option value="' . $tag->getName() . '" selected>' . $tag->getName() . '</option>';
        }

        $html .= '
            </select>
            <p class="help-block">' . $lang->t('tag_form_helper', "Nhập vào thẻ hoặc chọn trong danh sách có sẵn") . '</p>
        </div>';

        echo $html;
    }
}
