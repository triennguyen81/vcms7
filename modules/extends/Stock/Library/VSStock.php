<?php
/**
 * Class VSStock
 * Library class for stock.
 * @category Module
 * @package Stock
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2020 VCMS Team
 * @version 1.0
 * @since VCMS 7.5.4
 */

 class VSStock {
     /**
      * Validate stock code if it is valid.
      *
      * @param string $code
      * @return string - Validated and filtered valid code.
      * @throws VSException
      */
     public function validateCode($code = '') {
        // Just allow alphanumeric
        $code = VSString::alphaNumeric($code);

        $lang = VSLanguage::currentApp();
        // Empty after filtered?
        if(empty($code)) {
            throw new VSException(
                $lang->t('stock_code_empty', 'Mã chứng khoán rỗng hoặc không hợp lệ')
            );
        }

        if(VSString::length($code) != 3) {
            throw new VSException(
                $lang->t('stock_length_error', 'Hệ thống chỉ chấp nhận loại mã CK 3 ký tự')
            );
        }

        return $code;
     }
 }