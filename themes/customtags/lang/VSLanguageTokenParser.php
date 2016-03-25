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
        $value = null;
        if(!$stream->test(\Twig_Token::BLOCK_END_TYPE)) $value = $parser->getExpressionParser()->parseExpression();
        $stream->expect(Twig_Token::BLOCK_END_TYPE);

        return new VSLanguageNode(new \Twig_Node($params), $value, $token->getLine(), $this->getTag());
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
