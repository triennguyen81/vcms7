<?php
/**
 * Class VSPermissionTokenParser
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 */

class VSLanguageTokenParser extends Twig_TokenParser
{
    private $__openTag = "lang";
    private $__closeTag = "endlang";

    public function parse(\Twig_Token $token)
    {
        $lineno = $token->getLine();

        $parser = $this->parser;
        $stream = $parser->getStream();

        $params[] = $stream->expect(Twig_Token::NAME_TYPE)->getValue();
        if($stream->test(Twig_Token::NAME_TYPE)) $params[] = $stream->expect(Twig_Token::NAME_TYPE)->getValue();
        if($stream->test(Twig_Token::OPERATOR_TYPE)) $stream->expect(Twig_Token::OPERATOR_TYPE, '=');

        $values = array_merge(array (), $this->getInlineParams($token));

        return new VSLanguageNode(new \Twig_Node($params), new \Twig_Node($values), $token->getLine(), $this->getTag());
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
       $params = array ();
       while (!$stream->test(\Twig_Token::BLOCK_END_TYPE))
       {
          $params[] = $this->parser->getExpressionParser()->parseExpression();
       }
       $stream->expect(\Twig_Token::BLOCK_END_TYPE);
       return $params;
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
