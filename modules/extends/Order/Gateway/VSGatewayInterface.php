<?php
/**
 * Class VSGatewayInterface
 * Interface of payment gateway.
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

interface VSGatewayInterface {
    public static function getInstance();
    public function ipnProcess(VSOrderPublicController $controller);
    public function process(VSOrderPublicController $controller);
    public function finalize(VSOrderPublicController $controller);
}
