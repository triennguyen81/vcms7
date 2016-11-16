<?php

interface VSGatewayInterface {
    public function process(VSOrderPublicController $controller);
    public function finalize(VSOrderPublicController $controller);
}
