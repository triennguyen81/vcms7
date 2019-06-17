<?php
/**
 * Class VSFileInputTokenParser
 * @category CustomTag
 * @package fileinput
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, fileinput 1.0
 */

class VSFileInputTokenParser extends Twig_TokenParser
{
    private $__openTag = "fileinput";
    private $__closeTag = "endfileinput";

    public function parse(\Twig_Token $token)
    {
        $lineno = $token->getLine();

        $parser = $this->parser;
        $stream = $parser->getStream();

        $params = array();
        $values = array();
        // Get object
        $params[] = $this->parser->getExpressionParser()->parseExpression();
        if($stream->test(Twig_Token::OPERATOR_TYPE)) $stream->expect(Twig_Token::OPERATOR_TYPE, '=');
        $values[] = $this->parser->getExpressionParser()->parseExpression();
        // Get group
        $params[] = $stream->expect(Twig_Token::NAME_TYPE)->getValue();
        if($stream->test(Twig_Token::OPERATOR_TYPE)) $stream->expect(Twig_Token::OPERATOR_TYPE, '=');
        $values[] = $this->parser->getExpressionParser()->parseExpression();

        $result = $this->getInlineParams($token);
        if(!empty($result)) {
            $params = array_merge($params,$result['params']);
            $values = array_merge($values,$result['values']);
        }

        return new VSFileInputNode(new \Twig_Node($params), new \Twig_Node($values), $token->getLine(), $this->getTag());
    }

    /**
     * Recovers all tag parameters until we find a BLOCK_END_TYPE ( %} )
     *
     * @param \Twig_Token $token
     * @return array
     */
    protected function getInlineParams(\Twig_Token $token)
    {
       $stream = $this->parser->getStream();

       $count = 0;
       $result = array ();
       while (!$stream->test(\Twig_Token::BLOCK_END_TYPE))
       {
          $count++;
          if($count == 2) {
              $stream->expect(Twig_Token::OPERATOR_TYPE, '=');
              continue;
          }

          if($count == 3) {
              $result['values'][] = $this->parser->getExpressionParser()->parseExpression();
              $count = 0;
              continue;
          }

          $result['params'][] = $stream->expect(Twig_Token::NAME_TYPE)->getValue();
       }

       $stream->expect(\Twig_Token::BLOCK_END_TYPE);
       return $result;
    }

    /**
     * Your tag name: if the parsed tag match the one you put here, your parse()
     * method will be called.
     *
     * @return string
     */
    public function getTag()
    {
       return $this->__openTag;
    }

    public function __construct()
    {
    }
}
