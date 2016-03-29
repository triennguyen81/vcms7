<?php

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
          for($i=0;$i < $count; $i++) {
              // Writing key value
              $compiler
                  ->write('$_mytag[] = "'.$this->getAttribute('name')->getNode($i).'"')
                  ->raw(';')
                  ->raw(PHP_EOL);
          }
          // Writing text value
         if(!empty($this->getNode('value')))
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

        if($params[0] == 'noedit') {
            $key = $params[1];
            $value = $params[2];
        }
        else {
            $key = $params[0];
            $value = empty($params[1])?"":$params[1];
        }

        $text = VSLanguageBackend::getInstance()->t($key,$value);
        $admin = VSAdmin::getInstance()->getAuthenticatedAdmin();

        if($admin->mode() == 'language' && $params[0] != 'noedit') {
            echo '<a href="#" id="lang_key" class="editableText" data-type="text" data-pk="'.
                $params[0].'" data-value="'.$text.'" data-url="'.BASE_URL.BASE_ADMIN.'?vs=language/quickedit">'.
                $text."</a>";
            return;
        }

        echo $text;
  	}
}
