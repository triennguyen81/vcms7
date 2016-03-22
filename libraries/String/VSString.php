<?php
/**
 * Class VSString
 */

require_once VS_VENDOR_PATH . 'funct' . DS . 'src' . DS . 'Strings' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Stringy' . DS . 'src' . DS . 'Stringy' . PHP_EXT;
require_once VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'Slug' . PHP_EXT;
require_once VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'Str' . PHP_EXT;
require_once VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'Ser' . PHP_EXT;
use \Stringy\Stringy as S;

class VSString
{
    private static $__instance = null;

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        // parent::__construct();
    }

    public static function getFirstElement($string = "", $sep="/") {
        return current(explode($sep,$string));
    }

    public static function getLastElement($string="",$sep="/") {
        $lpos = strrpos($string, $sep);
        if($lpos === false) return $string;
        return substr($string, $lpos+1);
    }

    /**
     * Like php implode() function but can wrap with format
     * @param $sep (string) - Separator string.
     * @param $values (array) - array of values.
     * @param $format (string) - Format of string, must have %s as variable will be replaced with values.
     * @return string - String wrapped with prefix.
     */
    public static function complexImplode($sep="",$values = array(),$format="") {
        $count = count($values);
        $string = trim(str_repeat($format.$sep,$count),$sep);
        $string = vsprintf($string,$values);

        return $string;
    }

    public static function getModelPath($className = '')
    {
        return self::getModulePath($className) . self::getModelName($className) . PHP_EXT;
    }

    /**
     * GetModelName
     * @param  string $className
     * @return string
     */
    public static function getModelName($className = '')
    {
        $moduleName = self::getModuleName($className);
        $modulePath = self::getModulePath($className);
        // If this called by public application
        if(defined('VS_VCMS')) {
            // Priority to public model if it exist
            $publicModelName = VS.$moduleName.FRONTEND.MODEL;
            $publicModelFile = $publicModelName.PHP_EXT;
            if(file_exists($modulePath.$publicModelFile)) {
                return $publicModelName;
            }
        }

        return VS.$moduleName.MODEL;
    }

    public static function getModulePath($className = '')
    {
        $moduleName = self::getModuleName($className);
        /*if (strpos($className, 'Failed')) {
        s($moduleName);exit;
    }*/
        $moduleJsonPath = VS_CONFIG_PATH . 'constants' . JSON_EXT;
        $coreModules    = VSJson::decode($moduleJsonPath)['modules_cores'];
        if (!empty($coreModules) && is_array($coreModules) && in_array($moduleName, $coreModules)) {
            return VS_CORE_PATH . $moduleName . DS;
        }

        return VS_EXTEND_PATH . $moduleName . DS;
    }

    /**
     * GetModuleName
     * @param  string $className
     * @return string
     */
    public static function getModuleName($className = '')
    {
        return str_replace(array(
            VS,
            INSTALL,
            BACKEND,
            FRONTEND,
            CONTROLLER,
            MODEL,
            ENTITY), "", $className);
    }

    /**
     * GetModuleURI
     * @param  string $moduleName
     * @return string
     */
    public static function getModuleURI($moduleName = '')
    {
        return VS_URI . strtolower($moduleName);
    }

    /**
     * GetLibraryPath
     * @param  string $libName
     * @return string
     */
    public static function getLibraryPath($libName = "")
    {
        return VS_LIBS_PATH . $libName . DS;
    }

    /**
     * GetLibraryName
     * @param  string $className
     * @return string
     */
    public static function getLibraryName($className = '')
    {
        $libraryName = str_replace(array(
            BACKEND . CONTROLLER,
            FRONTEND . CONTROLLER,
            MODEL, BACKEND, FRONTEND,
            VS, ENTITY, 'Item', 'Group',
        ), '', $className);

        return $libraryName;
    }

    /**
     * GetEntityName
     * @param  string $className
     * @return string
     */
    public static function getEntityName($className = '')
    {
        if (strpos($className, ENTITY) !== false) {
            return $className;
        }

        $entityName = str_replace(array(
            BACKEND . CONTROLLER,
            FRONTEND . CONTROLLER,
            MODEL, BACKEND, FRONTEND), '', $className) . ENTITY;
        return $entityName;
    }

    /**
     * GetControllerName
     * @param  string $className
     * @return string
     */
    public static function getControllerName($className = '')
    {
        return str_replace(CONTROLLER, MODEL, $className);
    }

    /**
     * GetObjectName
     * @param  string $className
     * @return string
     */
    public static function getObjectName($className = '')
    {
        $object = 'vs' . substr($className, 2, strlen($className));
        return $object;
    }

    /**
     * [filterDataKey Use for setting and language key]
     * @param  string $key data key need filter
     * @return string return data key safe
     */
    public static function filterDataKey($key)
    {
        return preg_replace("/[^a-zA-Z0-9_]+/", '_', $key);
    }

    /**
     * ConvertDataKey2Humanize
     * @param  string $s
     * @return string
     */
    public static function convertDataKey2Humanize($s)
    {
        if (empty($s)) {
            return '';
        }

        return S::create($s)->humanize()->__toString();
    }

    /**
     * [convertStr2ListOption convert data string to array list option, use for setting]
     * @param  string $s [string need convert, ex:
     * "one = 1
     * two = 2
     * three = 3"]
     * @return array    [array list option, ex:
     * array(
     *     'one' => 1,
     *     'two' => 2,
     *     'three' => 3
     * )]
     */
    public static function convertStr2ListOption($s)
    {
        if (empty($s)) {
            return '';
        }

        $arrList = explode('<br>', nl2br($s, false));
        $arr     = array();

        foreach ($arrList as $k => $v) {
            if (empty($v)) {
                unset($arrList[$k]);
            } else {
                $tmp = explode('=', str_replace(' ', '', trim($v)));

                if (count($tmp) > 1) {
                    $arr[$tmp[0]] = $tmp[1];
                }
            }
        }

        return $arr;
    }

    /**
     * Converts the string into an URL slug. This includes replacing non-ASCII
     * characters with their closest ASCII equivalents, removing remaining
     * non-ASCII and non-alphanumeric characters, and replacing whitespace with
     * $replacement. The replacement defaults to a single dash, and the string
     * is also converted to lowercase.
     *
     * @param  string  $replacement The string used to replace whitespace
     * @return Stringy Object whose $str has been converted to an URL slug
     */
    public static function slugify($string, $replacement = '-')
    {
        return S::create($string)->slugify($replacement);
    }

    /**
     * RemoveLeft
     * @param  string $string
     * @param  string $substring
     * @return string
     */
    public static function removeLeft($string = '', $substring = '')
    {
        return S::create($string)->removeLeft($substring);
    }

    public static function matchUrls($str = '')
    {
        $result = Match::getUrls($str);

        return $result;
    }

    public static function matchImages($str = '')
    {
        $result = Match::getImages($str);

        return $result;
    }

    public static function matchEmails($str = '')
    {
        $result = Match::getEmails($str);

        return $result;
    }

    public static function jsonToArray($str = '')
    {
        if (!isset($str[3])) {
            return false;
        }

        if (!preg_match_all('/"(\w+)"\:"(.*?)"/i', $str, $matches)) {
            return false;
        }

        $total = count($matches[1]);

        $result = array();

        for ($i = 0; $i < $total; $i++) {
            $theKey = $matches[1][$i];

            $result[$theKey] = $matches[2][$i];
        }

        return $result;
    }

    public static function viewToFriendly($total)
    {
        // $replaces=array(
        //     '/([0]+)/i'=>'k'
        //     );
        if ((int) $total >= 1000) {
            $total = preg_replace('/000$/i', '', $total);

            $total = number_format($total) . 'k';

        }

        return $total;
    }

    public static function stripUnicode($str)
    {
        if (!$str) {
            return false;
        }

        $unicode = array(
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ|Đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ',
        );
        foreach ($unicode as $nonUnicode => $uni) {
            $str = preg_replace("/($uni)/i", $nonUnicode, $str);
        }

        return $str;
    }
    public static function makeFriendlyUrl($inputStr = '', $type = '-')
    {
        if (!isset($inputStr[2])) {
            return $inputStr;
        }

        // $retext=preg_replace('/\U/i', '', $inputStr);

        $retext = String::stripUnicode($inputStr);

        preg_match_all('/([a-zA-Z0-9]+)/i', $retext, $matches);

        $retext = implode($type, $matches[1]);

        return $retext;
    }

    public static function action($funcName = '', $inputData = array())
    {
        if (!function_exists($funcName)) {
            return false;
        }

        $inputData = array_map($funcName, $inputData);

        return $inputData;
    }

    public static function encrypt($pure_string, $secretKey = '')
    {
        $secretKey = isset($secretKey[5]) ? $secretKey : ENCRYPT_SECRET_KEY;

        $iv_size          = mcrypt_get_iv_size(MCRYPT_BLOWFISH, MCRYPT_MODE_ECB);
        $iv               = mcrypt_create_iv($iv_size, MCRYPT_RAND);
        $encrypted_string = mcrypt_encrypt(MCRYPT_BLOWFISH, $secretKey, utf8_encode($pure_string), MCRYPT_MODE_ECB, $iv);

        $encrypted_string = base64_encode($encrypted_string);

        return $encrypted_string;
    }

    public static function decrypt($encrypted_string, $secretKey = '')
    {
        $secretKey = isset($secretKey[5]) ? $secretKey : ENCRYPT_SECRET_KEY;

        $encrypted_string = base64_decode($encrypted_string);

        $iv_size          = mcrypt_get_iv_size(MCRYPT_BLOWFISH, MCRYPT_MODE_ECB);
        $iv               = mcrypt_create_iv($iv_size, MCRYPT_RAND);
        $decrypted_string = mcrypt_decrypt(MCRYPT_BLOWFISH, $secretKey, $encrypted_string, MCRYPT_MODE_ECB, $iv);
        return $decrypted_string;

    }

    public static function encode($str)
    {
        $str = addslashes($str);

        return $str;
    }

    public static function decode($text)
    {
        $text = stripslashes($text);

        return $text;
    }

    public static function trimLines($Str = '')
    {
        $parseStr = explode("\r\n", $Str);

        $totalLines = count($parseStr);

        $strResult = '';

        for ($i = 0; $i < $totalLines; $i++) {
            if ($parseStr[$i] != '') {
                $strResult .= trim($parseStr[$i]) . "\r\n";
            }

        }

        return $strResult;
    }

    public static function clearSpace($Str = '')
    {
        if (isset($Str[1])) {
            preg_match_all('/([\w\S]+)/i', $Str, $matches);

            $strResult = implode(' ', $matches[1]);

            return $strResult;
        }

        return $Str;
    }

    public static function utf8ToLower($inputData)
    {
        $inputData = mb_convert_case(trim($inputData), MB_CASE_LOWER, "UTF-8");
    }

    public static function utf8ToUpper($inputData)
    {
        $inputData = mb_convert_case(trim($inputData), MB_CASE_UPPER, "UTF-8");
    }

    public static function utf8ToTitle($inputData)
    {
        $inputData = mb_convert_case(trim($inputData), MB_CASE_TITLE, "UTF-8");
    }

    public static function Split($Char = '', $Str = '')
    {
        $strResult = explode($Char, $Str);

        return $strResult;
    }

    public static function randNumber($len = 10)
    {
        $str = '012010123456789234560123450123456789234560123456789789345012345601234567892345601234567897893450123456678978934501234567896789';

        $str = substr(str_shuffle($str), 0, $len);

        return $str;

    }

    public static function randAlpha($len = 10)
    {
        $str = 'abcdefghijklmnopfghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUqrstufghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

        $str = substr(str_shuffle($str), 0, $len);

        return $str;
    }

    public static function randomText($len = 10)
    {
        $str = 'abcdefghijkl0123456789mnopqrstuvwxyzhijklmnopqrs0123456789tuvwxyzABCDEFGHIJKLM0123456789NOPQRSTUVWXYZ01234567ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

        $str = substr(str_shuffle($str), 0, $len);

        return $str;
    }

    public function random($length = 10)
    {
        $key  = '';
        $keys = array_merge(range(0, 9), range('a', 'z'));

        for ($i = 0; $i < $length; $i++) {
            $key .= $keys[array_rand($keys)];
        }

        return $key;
    }

    public static function moneyToText($number)
    {
        $hyphen      = ' ';
        $conjunction = '  ';
        $separator   = ' ';
        $negative    = 'âm ';
        $decimal     = ' phẩy ';
        $dictionary  = array(
            0                   => 'Không',
            1                   => 'Một',
            2                   => 'Hai',
            3                   => 'Ba',
            4                   => 'Bốn',
            5                   => 'Năm',
            6                   => 'Sáu',
            7                   => 'Bảy',
            8                   => 'Tám',
            9                   => 'Chín',
            10                  => 'Mười',
            11                  => 'Mười một',
            12                  => 'Mười hai',
            13                  => 'Mười ba',
            14                  => 'Mười bốn',
            15                  => 'Mười năm',
            16                  => 'Mười sáu',
            17                  => 'Mười bảy',
            18                  => 'Mười tám',
            19                  => 'Mười chín',
            20                  => 'Hai mươi',
            30                  => 'Ba mươi',
            40                  => 'Bốn mươi',
            50                  => 'Năm mươi',
            60                  => 'Sáu mươi',
            70                  => 'Bảy mươi',
            80                  => 'Tám mươi',
            90                  => 'Chín mươi',
            100                 => 'trăm',
            1000                => 'ngàn',
            1000000             => 'triệu',
            1000000000          => 'tỷ',
            1000000000000       => 'nghìn tỷ',
            1000000000000000    => 'ngàn triệu triệu',
            1000000000000000000 => 'tỷ tỷ',
        );

        if (!is_numeric($number)) {
            return false;
        }

        if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
            // overflow
            trigger_error(
                'Only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
                E_USER_WARNING
            );
            return false;
        }

        if ($number < 0) {
            return $negative . self::moneyToText(abs($number));
        }

        $string = $fraction = null;

        if (strpos($number, '.') !== false) {
            list($number, $fraction) = explode('.', $number);
        }

        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens   = ((int) ($number / 10)) * 10;
                $units  = $number % 10;
                $string = $dictionary[$tens];
                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds  = $number / 100;
                $remainder = $number % 100;
                $string    = $dictionary[$hundreds] . ' ' . $dictionary[100];
                if ($remainder) {
                    $string .= $conjunction . self::moneyToText($remainder);
                }
                break;
            default:
                $baseUnit     = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int) ($number / $baseUnit);
                $remainder    = $number % $baseUnit;
                $string       = self::moneyToText($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= self::moneyToText($remainder);
                }
                break;
        }

        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = array();
            foreach (str_split((string) $fraction) as $number) {
                $words[] = $dictionary[$number];
            }
            $string .= implode(' ', $words);
        }

        $string = ucfirst(mb_convert_case(trim($string), MB_CASE_LOWER, "UTF-8"));

        $string = preg_replace('/(.*?) một$/i', '$1 mốt', $string);

        return $string;
    }

    /**
     * Returns a "safe" version of the given string - basically only US-ASCII and
     * numbers. Needed because filenames and titles and such, can't use all characters.
     *
     * @param string  $str
     * @param boolean $strict
     * @param string  $extrachars
     *
     * @return string
     */
    public static function makeSafe($str, $strict = false, $extrachars = "")
    {
        $slugify = Slugify::create('/([^a-zA-Z0-9] |-)+/u');
        $str     = $slugify->slugify($str);
        $str     = str_replace("&amp;", "", $str);

        $delim = '/';
        if ($extrachars != "") {
            $extrachars = preg_quote($extrachars, $delim);
        }
        if ($strict) {
            $str   = strtolower(str_replace(" ", "-", $str));
            $regex = "[^a-zA-Z0-9_" . $extrachars . "-]";
        } else {
            $regex = "[^a-zA-Z0-9 _.," . $extrachars . "-]";
        }

        $str = preg_replace($delim . $regex . $delim, '', $str);

        return $str;
    }

    /**
     * Replace the first occurence of a string only. Behaves like str_replace, but
     * replaces _only_ the _first_ occurence.
     *
     * @see http://stackoverflow.com/a/2606638
     *
     * @param string $search
     * @param string $replace
     * @param string $subject
     *
     * @return string
     */
    public static function replaceFirst($search, $replace, $subject)
    {
        $pos = strpos($subject, $search);
        if ($pos !== false) {
            $subject = substr_replace($subject, $replace, $pos, strlen($search));
        }

        return $subject;
    }

    /**
     * Add 'soft hyphens' &shy; to a string, so that it won't break layout in HTML when
     * using strings without spaces or dashes. Only breaks in long (> 19 chars) words.
     *
     * @param string $str
     *
     * @return string
     */
    public static function shyphenate($str)
    {
        $res = preg_match_all('/([a-z0-9]{19,})/i', $str, $matches);

        if ($res) {
            foreach ($matches[1] as $key => $match) {
                $str = str_replace($match, wordwrap($match, 10, '&shy;', true), $str);
            }
        }

        return $str;
    }

    public static function textcode()
    {
        $this->convmap = array(
            0xe1, 0xe1, 0x0, 0xe1, 0xc1, 0xc1, 0x0, 0xc1, 0xe0, 0xe0, 0x0, 0xe0,
            0xc0, 0xc0, 0x0, 0xc0, 0x1ea3, 0x1ea3, 0x0, 0x1ea3, 0x1ea2, 0x1ea2, 0x0, 0x1ea2,
            0xe3, 0xe3, 0x0, 0xe3, 0xc3, 0xc3, 0x0, 0xc3, 0x1ea1, 0x1ea1, 0x0, 0x1ea1,
            0x1ea0, 0x1ea0, 0x0, 0x1ea0, 0x103, 0x103, 0x0, 0x103, 0x102, 0x102, 0x0, 0x102,
            0x1eaf, 0x1eaf, 0x0, 0x1eaf, 0x1eae, 0x1eae, 0x0, 0x1eae, 0x1eb1, 0x1eb1, 0x0, 0x1eb1,
            0x1eb0, 0x1eb0, 0x0, 0x1eb0, 0x1eb3, 0x1eb3, 0x0, 0x1eb3, 0x1eb2, 0x1eb2, 0x0, 0x1eb2,
            0x1eb5, 0x1eb5, 0x0, 0x1eb5, 0x1eb4, 0x1eb4, 0x0, 0x1eb4, 0x1eb7, 0x1eb7, 0x0, 0x1eb7,
            0x1eb6, 0x1eb6, 0x0, 0x1eb6, 0xe2, 0xe2, 0x0, 0xe2, 0xc2, 0xc2, 0x0, 0xc2,
            0x1ea5, 0x1ea5, 0x0, 0x1ea5, 0x1ea4, 0x1ea4, 0x0, 0x1ea4, 0x1ea7, 0x1ea7, 0x0, 0x1ea7,
            0x1ea6, 0x1ea6, 0x0, 0x1ea6, 0x1ea9, 0x1ea9, 0x0, 0x1ea9, 0x1ea8, 0x1ea8, 0x0, 0x1ea8,
            0x1eab, 0x1eab, 0x0, 0x1eab, 0x1eaa, 0x1eaa, 0x0, 0x1eaa, 0x1ead, 0x1ead, 0x0, 0x1ead,
            0x1eac, 0x1eac, 0x0, 0x1eac, 0xe9, 0xe9, 0x0, 0xe9, 0xc9, 0xc9, 0x0, 0xc9,
            0xe8, 0xe8, 0x0, 0xe8, 0xc8, 0xc8, 0x0, 0xc8, 0x1ebb, 0x1ebb, 0x0, 0x1ebb,
            0x1eba, 0x1eba, 0x0, 0x1eba, 0x1ebd, 0x1ebd, 0x0, 0x1ebd, 0x1ebc, 0x1ebc, 0x0, 0x1ebc,
            0x1eb9, 0x1eb9, 0x0, 0x1eb9, 0x1eb8, 0x1eb8, 0x0, 0x1eb8, 0xea, 0xea, 0x0, 0xea,
            0xca, 0xca, 0x0, 0xca, 0x1ebf, 0x1ebf, 0x0, 0x1ebf, 0x1ebe, 0x1ebe, 0x0, 0x1ebe,
            0x1ec1, 0x1ec1, 0x0, 0x1ec1, 0x1ec0, 0x1ec0, 0x0, 0x1ec0, 0x1ec3, 0x1ec3, 0x0, 0x1ec3,
            0x1ec2, 0x1ec2, 0x0, 0x1ec2, 0x1ec5, 0x1ec5, 0x0, 0x1ec5, 0x1ec4, 0x1ec4, 0x0, 0x1ec4,
            0x1ec7, 0x1ec7, 0x0, 0x1ec7, 0x1ec6, 0x1ec6, 0x0, 0x1ec6, 0xed, 0xed, 0x0, 0xed,
            0xcd, 0xcd, 0x0, 0xcd, 0xec, 0xec, 0x0, 0xec, 0xcc, 0xcc, 0x0, 0xcc,
            0x1ec9, 0x1ec9, 0x0, 0x1ec9, 0x1ec8, 0x1ec8, 0x0, 0x1ec8, 0x128, 0x128, 0x0, 0x128,
            0x129, 0x129, 0x0, 0x129, 0x1ecb, 0x1ecb, 0x0, 0x1ecb, 0x1eca, 0x1eca, 0x0, 0x1eca,
            0xf3, 0xf3, 0x0, 0xf3, 0xd3, 0xd3, 0x0, 0xd3, 0xf2, 0xf2, 0x0, 0xf2,
            0xd2, 0xd2, 0x0, 0xd2, 0x1ecf, 0x1ecf, 0x0, 0x1ecf, 0x1ece, 0x1ece, 0x0, 0x1ece,
            0xf5, 0xf5, 0x0, 0xf5, 0xd5, 0xd5, 0x0, 0xd5, 0x1ecd, 0x1ecd, 0x0, 0x1ecd,
            0x1ecc, 0x1ecc, 0x0, 0x1ecc, 0x1a1, 0x1a1, 0x0, 0x1a1, 0x1a0, 0x1a0, 0x0, 0x1a0,
            0x1edb, 0x1edb, 0x0, 0x1edb, 0x1eda, 0x1eda, 0x0, 0x1eda, 0x1edd, 0x1edd, 0x0, 0x1edd,
            0x1edc, 0x1edc, 0x0, 0x1edc, 0x1edf, 0x1edf, 0x0, 0x1edf, 0x1ede, 0x1ede, 0x0, 0x1ede,
            0x1ee1, 0x1ee1, 0x0, 0x1ee1, 0x1ee0, 0x1ee0, 0x0, 0x1ee0, 0x1ee3, 0x1ee3, 0x0, 0x1ee3,
            0x1ee2, 0x1ee2, 0x0, 0x1ee2, 0xf4, 0xf4, 0x0, 0xf4, 0xd4, 0xd4, 0x0, 0xd4,
            0x1ed1, 0x1ed1, 0x0, 0x1ed1, 0x1ed0, 0x1ed0, 0x0, 0x1ed0, 0x1ed3, 0x1ed3, 0x0, 0x1ed3,
            0x1ed2, 0x1ed2, 0x0, 0x1ed2, 0x1ed5, 0x1ed5, 0x0, 0x1ed5, 0x1ed4, 0x1ed4, 0x0, 0x1ed4,
            0x1ed7, 0x1ed7, 0x0, 0x1ed7, 0x1ed6, 0x1ed6, 0x0, 0x1ed6, 0x1ed9, 0x1ed9, 0x0, 0x1ed9,
            0x1ed8, 0x1ed8, 0x0, 0x1ed8, 0xfa, 0xfa, 0x0, 0xfa, 0xda, 0xda, 0x0, 0xda,
            0xf9, 0xf9, 0x0, 0xf9, 0xd9, 0xd9, 0x0, 0xd9, 0x1ee7, 0x1ee7, 0x0, 0x1ee7,
            0x1ee6, 0x1ee6, 0x0, 0x1ee6, 0x169, 0x169, 0x0, 0x169, 0x168, 0x168, 0x0, 0x168,
            0x1ee5, 0x1ee5, 0x0, 0x1ee5, 0x1ee4, 0x1ee4, 0x0, 0x1ee4, 0x1b0, 0x1b0, 0x0, 0x1b0,
            0x1af, 0x1af, 0x0, 0x1af, 0x1ee9, 0x1ee9, 0x0, 0x1ee9, 0x1ee8, 0x1ee8, 0x0, 0x1ee8,
            0x1eeb, 0x1eeb, 0x0, 0x1eeb, 0x1eea, 0x1eea, 0x0, 0x1eea, 0x1eed, 0x1eed, 0x0, 0x1eed,
            0x1eec, 0x1eec, 0x0, 0x1eec, 0x1eef, 0x1eef, 0x0, 0x1eef, 0x1eee, 0x1eee, 0x0, 0x1eee,
            0x1ef1, 0x1ef1, 0x0, 0x1ef1, 0x1ef0, 0x1ef0, 0x0, 0x1ef0, 0xfd, 0xfd, 0x0, 0xfd,
            0xdd, 0xdd, 0x0, 0xdd, 0x1ef3, 0x1ef3, 0x0, 0x1ef3, 0x1ef2, 0x1ef2, 0x0, 0x1ef2,
            0x1ef7, 0x1ef7, 0x0, 0x1ef7, 0x1ef6, 0x1ef6, 0x0, 0x1ef6, 0x1ef9, 0x1ef9, 0x0, 0x1ef9,
            0x1ef8, 0x1ef8, 0x0, 0x1ef8, 0x1ef5, 0x1ef5, 0x0, 0x1ef5, 0x1ef4, 0x1ef4, 0x0, 0x1ef4,
            0x111, 0x111, 0x0, 0x111, 0x110, 0x110, 0x0, 0x110,
        );
    }

    public static function removeAccent($strAccent = "", $sepchar = "", $remove_special = true)
    {
        //Charachters must be in ASCII and certain ones aint allowed
        $text        = html_entity_decode($strAccent);
        $specialchar = ", . ? : ! < > & * ^ % $ # @ ; ' ( ) { } [ ] + ~ = - 39 /";
        $specialchar .= "&acute; &grave; &circ; &tilde; &cedil; &ring; &uml; &amp; &quot;";
        $specialcharArr = explode(" ", $specialchar);
        $text           = str_replace($specialcharArr, " ", $text);
        $text           = preg_replace("/(ä|à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $text);
        $text           = str_replace("ç", "c", $text);
        $text           = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $text);
        $text           = preg_replace("/(ì|í|î|ị|ỉ|ĩ)/", 'i', $text);
        $text           = preg_replace("/(ö|ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $text);
        $text           = preg_replace("/(ü|ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $text);
        $text           = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $text);
        $text           = preg_replace("/(đ)/", 'd', $text);
        //CHU HOA
        $text = preg_replace("/(Ä|À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/", 'A', $text);
        $text = str_replace("Ç", "C", $text);
        $text = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/", 'E', $text);
        $text = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/", 'I', $text);
        $text = preg_replace("/(Ö|Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/", 'O', $text);
        $text = preg_replace("/(Ü|Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/", 'U', $text);
        $text = preg_replace("/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/", 'Y', $text);
        $text = preg_replace("/(Đ)/", 'D', $text);
        //Special string
        $text = preg_replace("/( |!|\"|#|$|%|\||')/", '-', $text);
        $text = preg_replace("/(̀|́|̉|$|>)/", '', $text);
        $text = preg_replace("'<[\/\!]*?[^<>]*?>'si", "", $text);

        $text = str_replace(" / ", "-", $text);
        $text = str_replace("/", "-", $text);
        $text = str_replace(" - ", "-", $text);
        $text = str_replace("_", "-", $text);
        $text = str_replace(" ", "-", $text);
        $text = str_replace("ß", "ss", $text);
        $text = str_replace("&", "", $text);
        $text = str_replace("%", "", $text);
        $text = preg_replace("[^A-Za-z0-9-]", "", $text);

        $text = str_replace(array("----", "-–-", " -- ", "--"), "-", $text);

        $text = trim($text, '-');
        $text = str_replace("-", $sepchar, $text);
        $text = str_replace($sepchar . $sepchar, $sepchar, $text);

        return $text;
    }

    public static function uniToDecimal($str)
    {
        return mb_encode_numericentity($str, $this->convmap, "UTF-8");
    }

    public static function decimalToUni($str)
    {
        return mb_decode_numericentity($str, $this->convmap, "UTF-8");
    }

    public static function cutString($string = "", $num = 20)
    {
        if (mb_strlen($string, "UTF-8") > $num) {
            $result   = mb_substr($string, 0, $num + 1, "UTF-8"); //cut string with limited number
            $position = mb_strrpos($result, " ", null, "UTF-8"); //find position of last space
            if ($position) {
                $result = mb_substr($result, 0, $position, "UTF-8");
            }
            //cut string again at last space if there are space in the result above
            $result .= ' ...';
        } else {
            $result = $string;
        }
        return $result;
    }

    /*-------------------------------------------------------------------------*/
    //
    // Create a random 8 character password
    //
    /*-------------------------------------------------------------------------*/
    public static function makePassword()
    {
        $pass  = "";
        $chars = array(
            "1", "2", "3", "4", "5", "6", "7", "8", "9", "0",
            "a", "A", "b", "B", "c", "C", "d", "D", "e", "E", "f", "F", "g", "G", "h", "H", "i", "I", "j", "J",
            "k", "K", "l", "L", "m", "M", "n", "N", "o", "O", "p", "P", "q", "Q", "r", "R", "s", "S", "t", "T",
            "u", "U", "v", "V", "w", "W", "x", "X", "y", "Y", "z", "Z");

        $count = count($chars) - 1;

        srand((double) microtime() * 1000000);

        for ($i = 0; $i < 8; $i++) {
            $pass .= $chars[rand(0, $count)];
        }

        return ($pass);
    }

    /*-------------------------------------------------------------------------*/
    // text_tidy:
    // Takes raw text from the DB and makes it all nice and pretty - which also
    // parses un-HTML'd characters. Use this with caution!
    /*-------------------------------------------------------------------------*/
    public static function textTidy($txt = "")
    {

        $trans = get_html_translation_table(HTML_ENTITIES);
        $trans = array_flip($trans);

        $txt = strtr($txt, $trans);

        $txt = preg_replace("/\s{2}/", "&nbsp; ", $txt);
        $txt = preg_replace("/\r/", "\n", $txt);
        $txt = preg_replace("/\t/", "&nbsp;&nbsp;", $txt);
        //$txt = preg_replace( "/\\n/"   , "&#92;n"       , $txt );

        return $txt;
    }

    public static function htmlRemove($text, $htmlRemove = array())
    {
        $tags = array("<!DOCTYPE>", "<a>", "<abbr>", "<acronym>", "<address>", "<applet>", "<area>", "<b>", "<base>", "<basefont>", "<bdo>", "<big>", "<blockquote>", "<body>", "<br>", "<button>", "<caption>", "<center>", "<cite>", "<code>", "<col>", "<colgroup>", "<dd>", "<del>", "<dfn>", "<dir>", "<div>", "<dl>", "<dt>", "<em>", "<fieldset>", "<font>", "<form>", "<frame>", "<frameset>", "<h1>", "<h2>", "<h3>", "<h4>", "<h5>", "<h6>", "<head>", "<hr>", "<html>", "<i>", "<iframe>", "<img>", "<input>", "<ins>", "<isindex>", "<kbd>", "<label>", "<legend>", "<li>", "<link>", "<map>", "<menu>", "<meta>", "<noframes>", "<noscript>", "<object>", "<ol>", "<optgroup>", "<option>", "<p>", "<param>", "<pre>", "<q>", "<s>", "<samp>", "<script>", "<select>", "<small>", "<span>", "<strike>", "<strong>", "<style>", "<sub>", "<sup>", "<table>", "<tbody>", "<td>", "<textarea>", "<tfoot>", "<th>", "<thead>", "<title>", "<tr>", "<tt>", "<u>", "<ul>", "<var>", "<xmp>");
        if (is_array($htmlRemove)) {
            foreach ($htmlRemove as $value) {
                $mix = array_search(strtolower($value), $tags);
                if (!($mix === false)) {
                    unset($tags[$mix]);
                }
            }

        }
        return strip_tags($text, implode("", $tags));
    }

    public static function FilterUrl($content)
    {
//      return preg_replace_callback("/\<a href=['\"](.+?)[\"'].*\>(.+?)\<\/a\>/si", array("VSFTextCode",'my_nofollow_callback'), $content);
        return preg_replace_callback("/<a\s[^>]*href=(\"??)([^\" >]*?)\\1[^>]*>(.*)<\/a>/siU", array("VSFTextCode", 'my_nofollow_callback'), $content);

    }

    public static function removeTags($text)
    {
        $text = preg_replace(
            array(
                // Remove invisible content
                '@<head[^>]*?>.*?</head>@siu',
                '@<style[^>]*?>.*?</style>@siu',
                '@<script[^>]*?.*?</script>@siu',
                '@<object[^>]*?.*?</object>@siu',
                '@<embed[^>]*?.*?</embed>@siu',
                '@<applet[^>]*?.*?</applet>@siu',
                '@<noframes[^>]*?.*?</noframes>@siu',
                '@<noscript[^>]*?.*?</noscript>@siu',
                '@<noembed[^>]*?.*?</noembed>@siu',
                // Add line breaks before and after blocks
                '@</?((address)|(blockquote)|(center)|(del))@iu',
                '@</?((div)|(h[1-9])|(ins)|(isindex)|(p)|(pre))@iu',
                '@</?((dir)|(dl)|(dt)|(dd)|(li)|(menu)|(ol)|(ul))@iu',
                '@</?((table)|(th)|(td)|(caption))@iu',
                '@</?((form)|(button)|(fieldset)|(legend)|(input))@iu',
                '@</?((label)|(select)|(optgroup)|(option)|(textarea))@iu',
                '@</?((frameset)|(frame)|(iframe))@iu',
            ),
            array(
                ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ',
                "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0",
                "\n\$0", "\n\$0",
            ),
            $text);
        return strip_tags($text);
    }

    public static function myNofollowCallback($matches)
    {
        static $linklist = null;
        //0 full link
        //1 quote
        //2 href
        //3 text link
        if ($linklist === null) {
            $linklist = array();
            $xmlDoc   = new DOMDocument();
            $xmlDoc->load(UTILS_PATH . "domain_filter.xml");
            $x = $xmlDoc->documentElement;
            foreach ($x->childNodes as $value) {
                if ($value->nodeName != "#text") {
                    $linklist[] = array($value->nodeName, $value->nodeValue);
                }
            }
        }
        foreach ($linklist as $item) {
            $link  = $item[1];
            $index = $item[0];
            $link  = preg_quote($link, '/');
            $link  = str_replace("\*", "(.*?)", $link);
            $tmp   = $matches[2];
            if (preg_match('/' . $link . '/i', $tmp)) {
                if ($index == "blacklink") {
                    $matches[2] = "http://*****";
                    $rel[]      = "nofollow";
                    $title      = "Black link! contact admin@vinabooking.vn";
                }
                if ($index == "viplink") {
                    $color = "color:#ff0000 !important;";
                    $rel[] = "follow";
                }
                if ($index == "followlink") {
                    $rel[] = "follow";
                }
            }
        }
        if (count($rel)) {
            $_rel = implode(",", $rel);
        } else {
            $_rel = "nofollow";
        }

        if (!$title) {
            $title = strip_tags("Xem chi tiết {$matches[3]}");
        }

        return "<a href='{$matches[2]}' style='$color' rel='$_rel' title='$title'  >{$matches[3]}</a>";

    }

    public static function buildFullTextSearch($text)
    {
//          require_once CORE_PATH.'hotels/searchkeys.php';
        //          $searchKey = new searchkeys();
        $regexp = VSFTextCode::removeAccent($text, ' ');
        //$regexp=$searchKey->buildSearchKey($regexp);
        $regexp = preg_replace("/\s+$/", "", $regexp);
        $regexp = preg_replace("/^\s+/", "", $regexp);
        $regexp = preg_replace("/\s+/", " ", $regexp);
        $arr    = array();
        $arr    = explode(" ", $regexp);
        $tmp    = "";
        if (count($arr)) {
            $tmpkey = $arr[0];
            while (strlen($tmpkey) < 4) {
                $tmpkey .= '0';
            }

            $val   = "(>(>" . $tmpkey . " <" . $arr[0] . "*) ";
            $close = ")";
            $tmp .= $tmpkey . " ";
            for ($i = 1; $i < count($arr); $i++) {
                $tmpkey = $arr[$i];
                while (strlen($tmpkey) < 4) {
                    $tmpkey .= '0';
                }

                $tmp .= $tmpkey . " ";
                $val .= " <(>(>" . $tmpkey . " <" . $arr[$i] . "*)";
                $close .= " )";
            }
        }
        return ">\"$tmp\" <" . $val . $close . "IN BOOLEAN MODE";
    }

    public static function strimText($text, $forfulltext = true)
    {
        //require_once UTILS_PATH . 'TextCode.class.php';

//      $text = preg_replace ( '/^\s+|\s+$/i', "", $text );
        //      $text = preg_replace ( '/\s+/i', " ", $text );
        $text = strtolower(VSFTextCode::removeAccent($text, " "));
        $text = explode(" ", $text);
        foreach ($text as $index => $value) {
            while (strlen($text[$index]) < 4) {
                $text[$index] .= "0";
            }

        }
        $text = implode(" ", $text);
        $text = strtolower(VSFTextCode::removeAccent($text, " "));
        return $text;
    }

    public static function getIdBySlug($slug, $space = "-", $extension = "html")
    {
        if ($extension) {
            $slug = preg_replace("/\.{$extension}$/i", "", rtrim($slug));
        }

        $query = explode($space, $slug);

        return intval($query[count($query) - 1]);
    }

    public static function ipAddress()
    {
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP')) {
            $ipaddress = getenv('HTTP_CLIENT_IP');
        } else if (getenv('HTTP_X_FORWARDED_FOR')) {
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        } else if (getenv('HTTP_X_FORWARDED')) {
            $ipaddress = getenv('HTTP_X_FORWARDED');
        } else if (getenv('HTTP_FORWARDED_FOR')) {
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        } else if (getenv('HTTP_FORWARDED')) {
            $ipaddress = getenv('HTTP_FORWARDED');
        } else if (getenv('REMOTE_ADDR')) {
            $ipaddress = getenv('REMOTE_ADDR');
        } else {
            $ipaddress = 'UNKNOWN';
        }

        return $ipaddress;
    }
}
