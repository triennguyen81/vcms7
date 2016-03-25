<?php

class VSLanguageNode extends \Twig_Node
{

    public function __construct($name, Twig_Node_Expression $value, $line, $tag = null)
      {
          parent::__construct(array('value' => $value), array('name' => $name), $line, $tag);
      }

      public function compile(Twig_Compiler $compiler)
      {
          // Writing key value
          $compiler
              ->addDebugInfo($this)
              ->write('$_mytag[] = "'.$this->getAttribute('name').'"')
              ->raw(';')
              ->raw(PHP_EOL);
          // Writing text value
          $compiler
              ->write('$_mytag[] = ')
              ->subcompile($this->getNode('value'))
              ->raw(';')
              ->raw(PHP_EOL);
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

      public static function display() {
  		$params = func_get_args();
        $adminMode = VSSession::get('admin_mode');
        $text = VSLanguageBackend::getInstance()->t($params[0],$params[1]);

        if($adminMode == 'language') {
            echo '<a href="#" id="lang_key" class="editableText" data-type="text" data-pk="'.
                $params[0].'" data-value="'.$text.'" data-url="'.BASE_URL.BASE_ADMIN.'?vs=language/quickedit">'.
                $text."</a>";
            return;
        }

        echo $text;
  	}
}
