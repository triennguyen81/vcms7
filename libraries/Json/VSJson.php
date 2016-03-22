<?php
/**
 * Class VSJson
 */
require_once VS_VENDOR_PATH . 'webmozart-json' . DS . 'src' . DS . 'JsonEncoder' . PHP_EXT;
require_once VS_VENDOR_PATH . 'webmozart-json' . DS . 'src' . DS . 'JsonDecoder' . PHP_EXT;
require_once VS_VENDOR_PATH . 'webmozart-json' . DS . 'src' . DS . 'IOException' . PHP_EXT;
require_once VS_VENDOR_PATH . 'webmozart-json' . DS . 'src' . DS . 'JsonValidator' . PHP_EXT;
require_once VS_VENDOR_PATH . 'webmozart-json' . DS . 'src' . DS . 'JsonError' . PHP_EXT;
require_once VS_VENDOR_PATH . 'webmozart-json' . DS . 'src' . DS . 'ValidationFailedException' . PHP_EXT;
require_once VS_VENDOR_PATH . 'webmozart-json' . DS . 'src' . DS . 'DecodingFailedException' . PHP_EXT;
require_once VS_VENDOR_PATH . 'webmozart-json' . DS . 'src' . DS . 'EncodingFailedException' . PHP_EXT;
require_once VS_VENDOR_PATH . 'webmozart-json' . DS . 'src' . DS . 'FileNotFoundException' . PHP_EXT;
require_once VS_VENDOR_PATH . 'webmozart-json' . DS . 'src' . DS . 'InvalidSchemaException' . PHP_EXT;
require_once VS_VENDOR_PATH . 'seld' . DS . 'jsonlint' . DS . 'src' . DS . 'Seld' . DS . 'JsonLint' . DS . 'Lexer' . PHP_EXT;
require_once VS_VENDOR_PATH . 'seld' . DS . 'jsonlint' . DS . 'src' . DS . 'Seld' . DS . 'JsonLint' . DS . 'ParsingException' . PHP_EXT;
require_once VS_VENDOR_PATH . 'seld' . DS . 'jsonlint' . DS . 'src' . DS . 'Seld' . DS . 'JsonLint' . DS . 'JsonParser' . PHP_EXT;
require_once VS_VENDOR_PATH . 'justinrainbow' . DS . 'json-schema' . DS . 'src' . DS . 'JsonSchema' . DS . 'Constraints' . DS . 'ConstraintInterface' . PHP_EXT;
require_once VS_VENDOR_PATH . 'justinrainbow' . DS . 'json-schema' . DS . 'src' . DS . 'JsonSchema' . DS . 'Constraints' . DS . 'ConstraintInterface' . PHP_EXT;
require_once VS_VENDOR_PATH . 'justinrainbow' . DS . 'json-schema' . DS . 'src' . DS . 'JsonSchema' . DS . 'Constraints' . DS . 'Constraint' . PHP_EXT;
require_once VS_VENDOR_PATH . 'justinrainbow' . DS . 'json-schema' . DS . 'src' . DS . 'JsonSchema' . DS . 'Constraints' . DS . 'SchemaConstraint' . PHP_EXT;
require_once VS_VENDOR_PATH . 'justinrainbow' . DS . 'json-schema' . DS . 'src' . DS . 'JsonSchema' . DS . 'Validator' . PHP_EXT;

use Webmozart\Json\JsonDecoder;
use Webmozart\Json\JsonEncoder;

class VSJson {
	private static $__instance = null;
	private static $__decoded = array();
	/**
	 * GetInstance
	 * @return $__instance
	 */
	public static function getInstance() {
		if (null === self::$__instance) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

	public function __construct() {

	}

	public static function decode($path, $type = JsonDecoder::ASSOC_ARRAY) {
		// Make caching array
		$key = VSString::getLastElement($path);

		if(isset(self::$__decoded[$key])) return self::$__decoded[$key];

		$decoder = new JsonDecoder();
		$decoder->setObjectDecoding($type);

		// Read JSON file
		$result = $decoder->decodeFile($path);
		self::$__decoded[$key] = $result;

		return $result;
	}

	public static function response($data) {
		header('Content-Type: application/json');
		echo self::encode($data);
	}

	public static function encode($data) {
		$encoder = new JsonEncoder();

		// Store JSON in string
		return $encoder->encode($data);
	}

	public static function encodeFile($data, $path) {
		$encoder = new JsonEncoder();

		// Store JSON in string
		$string = $encoder->encode($data);

		// Store JSON in file
		$encoder->encodeFile($data, $path);
	}
}
