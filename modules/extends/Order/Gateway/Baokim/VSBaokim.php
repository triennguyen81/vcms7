<?php
/**
 * Class VSBaokim
 * @category Module
 * @package Baokim
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSBaokim extends VSPaymentGateway implements VSGatewayInterface
{
    /**
     * This is secret for encoding the MD5 hash
     * This secret will vary from merchant to merchant
     * To not create a secure hash, let SECURE_SECRET be an empty string - ""
     * @var string
     */
    private $__secureSecret = "";
    /**
     * Merchant Id provided from payment gateway
     * @var string
     */
    private $__merchantId   = "";
    // private $__accessCode   = "";
    /**
     * Merchant's email from Baokim
     * @var string
     */
    private $__email = "";
    /**
     * Baokim URL
     * @var string
     */
    private $__URL = "";
    /**
     * List of defined response code.
     * @var array
     */
    private $__responseCode = array(
        "1"  => "Giao dịch chưa xác minh OTP",
        "2"  => "Giao dịch đã xác minh OTP",
        "4"  => "Giao dịch hoàn thành",
        "5"  => "Giao dịch bị huỷ",
        "6"  => "Giao dịch bị từ chối nhận tiền",
        "7"  => "Giao dịch hết hạn",
        "8"  => "Giao dịch thất bại",
        "12" => "Giao dịch bị đóng băng",
        "13" => "Giao dịch bị tạm giữ (Thanh toán an toàn)",
        "X" => "Các trạng thái giao dịch khác",
        "NA" => "Không xác định được trạng thái giao dịch"
    );

    public function __construct()
    {
        $this->__init();
    }

    /**
     * Parse data, if null return unknown with message "No Value Returned".
     * @param  string $data
     * @return string - Data if not null, otherwise return "No Value Returned" string.
     */
    public function null2unknown($data)
    {
        if ($data == "") {
            return "No Value Returned";
        } else {
            return $data;
        }
    }

    /**
     * Parsing response code to status message.
     * @param  string $type - Response code group or Baokim payment type.
     * @param  string $code - Response code.
     * @return string       - Status message.
     */
    private function __getResponseDescription($code)
    {
        $lang = VSLanguagePublic::getInstance();

        if (isset($this->__responseCode[$code])) {
            return $lang->t('baokim_code_' . '_' . $code, $this->__responseCode[$code]);
        }

        return $lang->t('baokim_code_' . '_na', $this->__responseCode['NA']);
    }

    /**
     * Process Baokim response data and return Order entity if success.
     * @param  VSOrderPublicController $controller
     * @return VSOrderEntity
     */
    private function __processResponse(VSOrderPublicController $controller)
    {
        // Secure secret checking
        if (empty($this->__secureSecret)) {
            throw new VSException(__METHOD__ . " - Secure secret is empty");
        }

        // Get response data
        $responseData = $controller->request->post();
        //Lay thong tin tu Baokim POST sang
        $request = '';
        foreach($responseData as $key => $value) {
        	$value = urlencode(stripslashes($value));
        	$request .= "&$key=$value";
        }

        // curl_setopt($ch, CURLOPT_URL,'http://sandbox.baokim.vn/bpn/verify');
        // Dia chi chay BPN that
        curl_setopt($ch, CURLOPT_URL,VSSetting::s('payment_gateway_baokim_bpn_verify_url','http://sandbox.baokim.vn/bpn/verify'));
        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        if($error || $result = '' || !strstr($result,'VERIFIED') || $status != 200) {
            throw new VSException("Baokim BPN verify error: ".$error);
        }

        $transactionStatus = $responseData['transaction_status'];
        if($transactionStatus != 4 && $transactionStatus != 13) {
            throw new VSException($this->__getResponseDescription($transactionStatus));
        }

    	// Thuc hien update hoa don
    	$orderId = $responseData['order_id'];
        $order     = $this->checkOrder($controller, $orderId);

    	if(number_format($order->getTotal(),2) != number_format($responseData['total_amount'],2)) {
            throw new VSException(__METHOD__." - Total amount is not valid");
        }

        // No exception?
        $order->setStatus(VSOrderStatus::PENDING_PAID);
        // Transaction id on payment gateway
        if(!empty($responseData["transaction_id"])) {
            $order->setTransactionId($responseData["transaction_id"]);
        }

        return $order;
    }

    public function ipnError(VSOrderPublicController $controller) {
    }

    /**
     * IPN response data process from payment gateway.
     * @param  VSOrderPublicController $controller
     * @return VSOrderEntity
     */
    public function ipnProcess(VSOrderPublicController $controller)
    {
        $order = $this->__processResponse($controller);

        $data = array();
        foreach($order->getMappingData() as $k => $v) {
            $data[VSString::replace($k,"orders_")] = $v;
        }

        // Update payment type
        $controller->model->edit($order->getId(), $data);

        exit();
    }

    /**
	 * Hàm thực hiện xác minh tính chính xác thông tin trả về từ BaoKim.vn
	 * @param $url_params chứa tham số trả về trên url
	 * @return true nếu thông tin là chính xác, false nếu thông tin không chính xác
	 */
	public function verifyResponseURL($params = array())
	{
		if(empty($params['checksum'])){
			throw new VSException("Dữ liệu trả về từ cổng thanh toán rỗng",'order_baokim_empty_checksum');
		}

		$checksum = $params['checksum'];
		unset($params['checksum']);
		ksort($params);
// ddd($checksum,$params,$this->__makeHash($params));
		if(strcasecmp($checksum,$this->__makeHash($params))!==0) {
            throw new VSException("Dữ liệu trả về từ cổng thanh toán không hợp lệ",'order_baokim_invalid_checksum');
        }
	}

    /**
     * Process response data from Baokim and response to end-users.
     * @param  VSOrderPublicController $controller
     * @return VSOrderEntity
     */
    public function finalize(VSOrderPublicController $controller)
    {
        // Get response data
        $responseData = $controller->request->get();
        unset($responseData['vs']);

        // Verify checksum
        $this->verifyResponseURL($responseData);
        $orderId = $this->null2unknown($responseData["order_id"]);
        $order     = $this->checkOrder($controller, $orderId);
        // Set baokim payment type
        $data = array();
        // Check order status
        switch($responseData['transaction_status']) {
            // Need to check the order process case
            case '1': case '2': case '3':
                $data['status'] = VSOrderStatus::PENDING_UNPAID;
                break;
            // Order complete
            case '4': case '13':
                $data['status'] = VSOrderStatus::PENDING_PAID;
                break;
            default:
                $msg = $this->__getResponseDescription($responseData['transaction_status']);
                throw new VSException($msg);
                break;
        }

        $data['payment_type'] = VSPaymentType::BAOKIM;
        $data['transaction_id'] = $responseData['transaction_id'];

        // Update payment type & status
        $controller->model->edit($order->getId(), $data);
        $order->setPaymentType($data['payment_type']);
        $order->setTransactionId($data['transaction_id']);
        $order->setStatus($data['status']);

        return $order;
    }

    /**
     * Build Baokim URL & parameters to send to Baokim server.
     * @param  VSOrderPublicController $controller
     * @param  string                  $type       - Baokim payment type, local or international.
     * @param  string                  $vpcURL     - Baokim root URL.
     * @return string - Built URL.
     */
    private function __buildURL(VSOrderPublicController $controller, $type = "", $vpcURL = "")
    {
        // Get order
        // Get order id from url
        $orderId = intval($controller->request->vs(2));
        $order = $controller->model->getLastCheckingOut($orderId);
        //Version 2.0

        // *********************
        // START OF MAIN PROGRAM
        // *********************
        // Order reference
        $orderReference = VSDateTime::createFromFormat('Y-m-d H:i:s', $order->getCreatedAt())->format('YmdHis') . time();
        VSSession::set('vpc_MerchTxnRef', $orderReference);

        // Amount calculating with shipping fee
        $shippingFee = 0;
        if(VSSetting::s('payment_gateway_include_shipping_fee',1) && $order->getShippingFee() > 0) $shippingFee = $order->getShippingFee();

        $returnURL = VSURL::base() . VSSetting::s('payment_gateway_baokim_return_url', "order/paymentreturn/baokim");

        $params = array(
            'merchant_id'		=>	strval($this->__merchantId),
			'order_id'			=>	strval($order->getCode()),
			'business'			=>	strval($this->__email),
			'total_amount'		=>	strval(number_format($order->getTotal(),0,".","")),
			'shipping_fee'		=>  strval($shippingFee),
			'tax_fee'			=>  strval('0'),
			'order_description'	=>	strval('Thanh toán đơn hàng từ Website '. VSSetting::s('global_base_url','http://www.vietsol.net') . ' với mã đơn hàng ' . $order->getCode()),
			'url_success'		=>	strtolower($returnURL),
			'url_cancel'		=>	strtolower($returnURL),
			'url_detail'		=>	strtolower(''),
			'payer_name'		=>  strval($order->getBillingName()),
			'payer_email'		=> 	strval($order->getBillingEmail()),
			'payer_phone_no'	=> 	strval($order->getBillingPhone()),
			'shipping_address'  =>  strval($order->getReceiverAddress()),
			'currency' => strval('VND'), // End of Baokim
        );
        ksort($params);

        $params['checksum'] = $this->__makeHash($params);
// ddd($params);
        //Kiểm tra  biến $redirectURL xem có '?' không, nếu không có thì bổ sung vào
		$redirectURL = $this->__URL;// . BAOKIM_API_PAYMENT;
		if (strpos($redirectURL, '?') === false)
		{
			$redirectURL .= '?';
		}
		else if (substr($redirectURL, strlen($redirectURL)-1, 1) != '?' && strpos($redirectURL, '&') === false)
		{
			// Nếu biến $redirectURL có '?' nhưng không kết thúc bằng '?' và có chứa dấu '&' thì bổ sung vào cuối
			$redirectURL .= '&';
		}

		// Tạo đoạn url chứa tham số
		$urlParams = '';
		foreach ($params as $key=>$value)
		{
			if ($urlParams == '')
				$urlParams .= $key . '=' . urlencode($value);
			else
				$urlParams .= '&' . $key . '=' . urlencode($value);
		}
		return $redirectURL.$urlParams;
    }
    /**
     * Make hash string from hash data.
     * @param  string $hashData - String of hash data.
     * @return string         - Encoded hash string.
     */
    private function __makeHash($params = array())
    {
        return hash_hmac('SHA1',implode('',$params),$this->__secureSecret);
    }

    /**
     * Process the payment and send to gateway.
     * @param  VSOrderPublicController $controller
     */
    public function process(VSOrderPublicController $controller)
    {
        $URL = $this->__buildURL($controller);
        VSRedirect::to($URL);
    }

    public function queryDR($controller) {
        $type = $controller->request->post('type');

        switch ($type) {
            case 'intl':
                $URL = VSSetting::s('payment_gateway_baokim_intl_query_url', 'https://mtf.baokim.vn/vpcpay/Vpcdps.op') . "?";
                break;
            case 'local':
                $URL = VSSetting::s('payment_gateway_baokim_local_query_url', 'https://mtf.baokim.vn/onecomm-pay/vpc.op') . "?";
                break;
            default:
                throw new VSException("Không xác định được phương thức thanh toán Baokim", 'order_baokim_unidentify_type');
                break;
        }

        $this->__init($type);
    }

    private function __init()
    {
        // Mật khẩu website được cung cấp bởi Bảo Kim sau khi đăng ký website
        $this->__secureSecret = VSSetting::s('payment_gateway_baokim_secret', "abcdef0123456789");
        // Mã website
        $this->__merchantId   = VSSetting::s('payment_gateway_baokim_merchant', "12345");
        // Bảo Kim API Username
        // $this->__username   = VSSetting::s('payment_gateway_baokim_username', "tenwebsite");
        // Bảo Kim API Password
        // $this->__password = VSSetting::s('payment_gateway_baokim_password','password');
        // Email đăng ký Bảo Kim
        $this->__email = VSSetting::s('payment_gateway_baokim_email','abc@abc.com');
        // Live url: https://www.baokim.vn/payment/order/version11
        $this->__URL = VSSetting::s('payment_gateway_baokim_url','https://www.baokim.vn/payment/order/version11');
    }
}
