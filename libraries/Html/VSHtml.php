<?php
/**
 * Class VSArray
 */

class VSHtml
{
    /**
     * Trim text to a given length.
     *
     * @param string $str           String to trim
     * @param int    $desiredLength Target string length
     * @param bool   $hellip        Add dots when the string is too long
     *
     * @return string Trimmed string
     */
    public static function trimText($str, $desiredLength, $hellip = true)
    {
        if ($hellip) {
            $ellipseStr = '…';
            $newLength  = $desiredLength - 1;
        } else {
            $ellipseStr = '';
            $newLength  = $desiredLength;
        }

        $str = trim(strip_tags($str));

        if (mb_strlen($str) > $desiredLength) {
            $str = mb_substr($str, 0, $newLength) . $ellipseStr;
        }

        return $str;
    }

    /**
     * Transforms plain text to HTML. Plot twist: text between backticks (`) is
     * wrapped in a <tt> element.
     *
     * @param string $str Input string. Treated as plain text.
     *
     * @return string The resulting HTML
     */
    public static function decorateTT($str)
    {
        $str = htmlspecialchars($str, ENT_QUOTES);
        $str = preg_replace('/`([^`]*)`/', '<tt>\\1</tt>', $str);

        return $str;
    }

    public static function raw($str)
    {
        return $str;
    }

    public static function encode($str)
    {
        $str = htmlentities($str, ENT_QUOTES);
    }

    public static function decode($str)
    {
        $str = html_entity_decode($str, ENT_QUOTES);
    }

    public static function container($rowData = array(), $isFluid = 'no')
    {
        $class = 'container';

        if ($isFluid != 'no') {
            $class = 'container-fluid';
        }

        $content = '';

        $attr = '';

        $moreClass = '';

        $before = '';

        $after = '';

        if (isset($rowData['before'])) {
            $before = "\r\n" . $rowData['before'] . "\r\n";
        }

        if (isset($rowData['after'])) {
            $after = "\r\n" . $rowData['after'] . "\r\n";
        }

        if (isset($rowData['class'])) {
            $class = $rowData['class'];
        }

        if (isset($rowData['moreclass'])) {
            $moreClass = ' ' . $rowData['moreclass'];
        }

        if (isset($rowData['content'])) {
            $content = $rowData['content'];
        }

        if (isset($rowData['attr'])) {
            $attr = $rowData['attr'];
        }

        $resultData = "\r\n" . $before . '<div class="' . $class . $moreClass . '" ' . $attr . '>' . $content . '</div>' . $after . "\r\n";

        return $resultData;
    }

    public static function panelWithTitle($rowData = array())
    {
        $class = 'panel panel-default';

        $content = '';

        $attr = '';

        $moreClass = '';

        $before = '';

        $after = '';

        $title = isset($rowData['title']) ? $rowData['title'] : '';

        if (isset($title[1])) {
            $title = '
			  <div class="panel-heading">
			    <h3 class="panel-title">' . $title . '</h3>
			  </div>
			';
        }

        if (isset($rowData['before'])) {
            $before = "\r\n" . $rowData['before'] . "\r\n";
        }

        if (isset($rowData['after'])) {
            $after = "\r\n" . $rowData['after'] . "\r\n";
        }

        if (isset($rowData['class'])) {
            $class = $rowData['class'];
        }

        if (isset($rowData['moreclass'])) {
            $moreClass = ' ' . $rowData['moreclass'];
        }

        if (isset($rowData['content'])) {
            $content = $rowData['content'];
        }

        if (isset($rowData['attr'])) {
            $attr = $rowData['attr'];
        }

        $resultData = "\r\n" . $before . '<div class="' . $class . $moreClass . '" ' . $attr . '>' . $title . '<div class="panel-body">' . $content . '</div></div>' . $after . "\r\n";

        return $resultData;
    }

    public static function panel($rowData = array())
    {
        $class = 'panel panel-default';

        $content = '';

        $attr = '';

        $moreClass = '';

        $before = '';

        $after = '';

        if (isset($rowData['before'])) {
            $before = "\r\n" . $rowData['before'] . "\r\n";
        }

        if (isset($rowData['after'])) {
            $after = "\r\n" . $rowData['after'] . "\r\n";
        }

        if (isset($rowData['class'])) {
            $class = $rowData['class'];
        }

        if (isset($rowData['moreclass'])) {
            $moreClass = ' ' . $rowData['moreclass'];
        }

        if (isset($rowData['content'])) {
            $content = $rowData['content'];
        }

        if (isset($rowData['attr'])) {
            $attr = $rowData['attr'];
        }

        $resultData = "\r\n" . $before . '<div class="' . $class . $moreClass . '" ' . $attr . '><div class="panel-body">' . $content . '</div></div>' . $after . "\r\n";

        return $resultData;
    }

    public static function row($rowData = array())
    {
        $class = 'row';

        $content = '';

        $attr = '';

        $moreClass = '';

        $before = '';

        $after = '';

        if (isset($rowData['before'])) {
            $before = "\r\n" . $rowData['before'] . "\r\n";
        }

        if (isset($rowData['after'])) {
            $after = "\r\n" . $rowData['after'] . "\r\n";
        }

        if (isset($rowData['class'])) {
            $class = $rowData['class'];
        }

        if (isset($rowData['moreclass'])) {
            $moreClass = ' ' . $rowData['moreclass'];
        }

        if (isset($rowData['content'])) {
            $content = $rowData['content'];
        }

        if (isset($rowData['attr'])) {
            $attr = $rowData['attr'];
        }

        $resultData = "\r\n" . $before . '<div class="' . $class . $moreClass . '" ' . $attr . '>' . $content . '</div>' . $after . "\r\n";

        return $resultData;
    }

    public static function col($inputData = array())
    {
        $class = 'col-lg-12 col-md-12 col-sm-12 col-xs-12';

        $content = '';

        $attr = '';

        $moreClass = '';

        $before = '';

        $after = '';

        if (isset($inputData['before'])) {
            $before = "\r\n" . $inputData['before'] . "\r\n";
        }

        if (isset($inputData['after'])) {
            $after = "\r\n" . $inputData['after'] . "\r\n";
        }

        if (isset($inputData['class'])) {
            $class = $inputData['class'];
        }

        if (isset($inputData['moreclass'])) {
            $moreClass = ' ' . $inputData['moreclass'];
        }

        if (isset($inputData['content'])) {
            $content = $inputData['content'];
        }

        if (isset($inputData['attr'])) {
            $attr = $inputData['attr'];
        }

        $resultData = "\r\n" . $before . '<div class="' . $class . $moreClass . '" ' . $attr . '>' . $content . '</div>' . $after . "\r\n";

        return $resultData;
    }

}
