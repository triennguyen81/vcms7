<<<<<<< HEAD
<?php
/**
 * Class VSString
 * @category Library
 * @package String
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once VS_VENDOR_PATH . 'Stringy' . DS . 'src' . DS . 'Stringy' . PHP_EXT;
use Stringy\Stringy as S;

class VSString implements VSInterfaceLibrary
{
    private static $__instance = null;

    /**
     * Autoloader implement. @see VSInterfaceLibrary
     */
    public function autoLoader()
    {
        // $vendors = array(
        //     'Stringy' => VS_VENDOR_PATH . 'Stringy' . DS . 'src' . DS . 'Stringy' . PHP_EXT
        // );
        //
        // spl_autoload_register(function($name) {
        //     if(isset($vendors[$name])) {
        //         require_once $vendors[$name];
        //     }
        // });
    }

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
        $this->autoLoader();
    }

    /**
     * Removing last element of a string separated by a character.
     * @param  string $string - String to remove.
     * @param  string $sep    - Separated character.
     * @return string         - String after removed.
     */
    public static function removeLast($string = "", $sep = ".") {
        $lpos = strrpos($string, $sep);
        if ($lpos === false) {
            return $string;
        }

        return substr($string, 0, $lpos);
    }

    /**
     * Removing first element of a string separated by a character.
     * @param  string $string - String to remove.
     * @param  string $sep    - Separated character.
     * @return string         - String after removed.
     */
    public static function removeFirst($string = "", $sep = ".") {
        return trim(strstr($string,$sep),$sep);
    }

    /**
     * Getting first element of a string separated by a character.
     * @param $string (string) - string to get its first element.
     * @param $sep (string) - separated characters.
     * @return string - first element of string.
     */
    public static function getFirst($string = "", $sep = "/")
    {
        $str = strstr($string,$sep,true);
        if($str === false) $str = $string;
        return $str;
    }

    /**
     * Getting last element of a string separated by a characters.
     * @param $string (string) - string to get its last element.
     * @param $sep (string) - separated characters.
     * @return string - last element of string.
     */
    public static function getLast($string = "", $sep = "/")
    {
        $lpos = strrpos($string, $sep);
        if ($lpos === false) {
            return $string;
        }

        return substr($string, $lpos + strlen($sep));
    }

    /**
     * Like php implode() function but can wrap with format.
     * @param $sep (string) - Separator string.
     * @param $values (array) - array of values.
     * @param $format (string) - Format of string, must have %s as variable will be replaced with values.
     * @return string - String wrapped with prefix.
     */
    public static function implode($sep = "", $values = array(), $format = "")
    {
        $count  = count($values);
        $string = trim(str_repeat($format . $sep, $count), $sep);
        $string = vsprintf($string, $values);

        return $string;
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
     * [filterDataKey Use for setting and language key]
     * @param  string $key data key need filter
     * @return string return data key safe
     */
    public static function filterDataKey($key)
    {
        return preg_replace("/[^a-zA-Z0-9_]+/", '_', $key);
    }

    /**
     * Convert string to alpha numeric and unicode characters.
     * @param $string - String to convert.
     * @return string - Clean string with only alpha numeric and unicode characters.
     * @author Tony Nguyen (BabyWolf)
     */
    public static function unicodeAlphaNumeric($string) {
        $clean = preg_replace( "/[^\p{L}|\p{N}]+/u", " ", $string );
        $clean = preg_replace( "/[\p{Z}]{2,}/u", " ", $clean );

        return $clean;
    }

    /**
     * Filter a string and only allow alphanumeric characters.
     * @param  string $string - String to filter.
     * @return string - String after filtered.
     * @author Tony Nguyen (BabyWolf)
     */
    public static function alphaNumeric($string)
    {
        return preg_replace('~[^a-z0-9]+~i', '', $string);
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

    public static function htmlEncode($string, $flag = ENT_QUOTES){
        return S::create($string)->htmlEncode($flag)->__toString();
    }
    
    public static function htmlDecode($string, $flag = ENT_QUOTES){
        return S::create($string)->htmlDecode($flag)->__toString();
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

    public static function uniToDecimal($str)
    {
        $convmap = array(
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

        return mb_encode_numericentity($str, $convmap, "UTF-8");
    }

    public static function decimalToUni($str)
    {
        $convmap = array(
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

        return mb_decode_numericentity($str, $convmap, "UTF-8");
    }

    public static function safeTruncate($string, $length, $substr = "") {
        return S::create($string)->safeTruncate($length,$substr)->__toString();
    }

    public static function truncate($string, $length, $substr = "")
    {
        return S::create($string)->truncate($length, $substr)->__toString();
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
=======
<?php
/**
 * Class VSString
 * @category Library
 * @package String
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once VS_VENDOR_PATH . 'Stringy' . DS . 'src' . DS . 'Stringy' . PHP_EXT;
use Stringy\Stringy as S;

class VSString implements VSInterfaceLibrary
{
    private static $__instance = null;

    /**
     * Autoloader implement. @see VSInterfaceLibrary
     */
    public function autoLoader()
    {
        // $vendors = array(
        //     'Stringy' => VS_VENDOR_PATH . 'Stringy' . DS . 'src' . DS . 'Stringy' . PHP_EXT
        // );
        //
        // spl_autoload_register(function($name) {
        //     if(isset($vendors[$name])) {
        //         require_once $vendors[$name];
        //     }
        // });
    }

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
        $this->autoLoader();
    }

    public static function LimitWords($string, $limit = '')
    {
        if (empty($limit)) {
            return $string;
        }

        $words = explode(' ', strip_tags($string), ($limit + 1));
        if (count($words) > $limit) {
            array_pop($words);
        }

        return implode(' ', $words);
    }

    /**
     * Removing last element of a string separated by a character.
     * @param  string $string - String to remove.
     * @param  string $sep    - Separated character.
     * @return string         - String after removed.
     */
    public static function removeLast($string = "", $sep = ".")
    {
        $lpos = strrpos($string, $sep);
        if ($lpos === false) {
            return $string;
        }

        return substr($string, 0, $lpos);
    }

    /**
     * Removing first element of a string separated by a character.
     * @param  string $string - String to remove.
     * @param  string $sep    - Separated character.
     * @return string         - String after removed.
     */
    public static function removeFirst($string = "", $sep = ".")
    {
        return trim(strstr($string, $sep), $sep);
    }

    /**
     * Getting first element of a string separated by a character.
     * @param $string (string) - string to get its first element.
     * @param $sep (string) - separated characters.
     * @return string - first element of string.
     */
    public static function getFirst($string = "", $sep = "/")
    {
        $str = strstr($string, $sep, true);
        if ($str === false) {
            $str = $string;
        }

        return $str;
    }

    /**
     * Getting last element of a string separated by a characters.
     * @param $string (string) - string to get its last element.
     * @param $sep (string) - separated characters.
     * @return string - last element of string.
     */
    public static function getLast($string = "", $sep = "/")
    {
        $lpos = strrpos($string, $sep);
        if ($lpos === false) {
            return $string;
        }

        return substr($string, $lpos + strlen($sep));
    }

    /**
     * Like php implode() function but can wrap with format.
     * @param $sep (string) - Separator string.
     * @param $values (array) - array of values.
     * @param $format (string) - Format of string, must have %s as variable will be replaced with values.
     * @return string - String wrapped with prefix.
     */
    public static function implode($sep = "", $values = array(), $format = "")
    {
        $count  = count($values);
        $string = trim(str_repeat($format . $sep, $count), $sep);
        $string = vsprintf($string, $values);

        return $string;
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
     * [filterDataKey Use for setting and language key]
     * @param  string $key data key need filter
     * @return string return data key safe
     */
    public static function filterDataKey($key)
    {
        return preg_replace("/[^a-zA-Z0-9_]+/", '_', $key);
    }

    /**
     * Convert string to alpha numeric and unicode characters.
     * @param $string - String to convert.
     * @return string - Clean string with only alpha numeric and unicode characters.
     * @author Tony Nguyen (BabyWolf)
     */
    public static function unicodeAlphaNumeric($string)
    {
        $clean = preg_replace("/[^\p{L}|\p{N}]+/u", " ", $string);
        $clean = preg_replace("/[\p{Z}]{2,}/u", " ", $clean);

        return $clean;
    }

    /**
     * Filter a string and only allow alphanumeric characters.
     * @param  string $string - String to filter.
     * @return string - String after filtered.
     * @author Tony Nguyen (BabyWolf)
     */
    public static function alphaNumeric($string)
    {
        return preg_replace('~[^a-z0-9]+~i', '', $string);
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

    public static function htmlEncode($string, $flag = ENT_QUOTES)
    {
        return S::create($string)->htmlEncode($flag)->__toString();
    }

    public static function htmlDecode($string, $flag = ENT_QUOTES)
    {
        return S::create($string)->htmlDecode($flag)->__toString();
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

    public static function uniToDecimal($str)
    {
        $convmap = array(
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

        return mb_encode_numericentity($str, $convmap, "UTF-8");
    }

    public static function decimalToUni($str)
    {
        $convmap = array(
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

        return mb_decode_numericentity($str, $convmap, "UTF-8");
    }

    public static function safeTruncate($string, $length, $substr = "")
    {
        return S::create($string)->safeTruncate($length, $substr)->__toString();
    }

    public static function truncate($string, $length, $substr = "")
    {
        return S::create($string)->truncate($length, $substr)->__toString();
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
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
