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
    private function __getResponseDescription($type, $code)
    {
        $lang = VSLanguagePublic::getInstance();

        if (isset($this->__responseCode[$type][$code])) {
            return $lang->t('baokim_code_' . $type . '_' . $code, $this->__responseCode[$type][$code]);
        }

        return $lang->t('baokim_code_' . $type . '_na', $this->__responseCode[$type]['NA']);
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
        $responseData = $controller->request->get();
        $this->verifyResponseURL($responseData);

        // If response code not returned
        $txnResponseCode = $this->null2unknown($responseData["transaction_status"]);
        if ($txnResponseCode == "No Value Returned") {
            $lang    = VSLanguagePublic::getInstance();
            $message = $lang->t('baokim_no_status_return', "Không xác định được trạng thái giao dịch");
            throw new VSException($message);
        }

        // Transaction fail
        // Need more info from Baokim
        // if ($txnResponseCode !== "0") {
        //     throw new VSException($this->__getResponseDescription($type, $txnResponseCode) . ": " . $message);
        // }

        $orderId = $this->null2unknown($responseData["order_id"]);
        $order     = $this->checkOrder($controller, $orderId);
        // Define Variables
        // ----------------
        // Extract the available receipt fields from the VPC Response
        // If not present then let the value be equal to 'No Value Returned'
        // Standard Receipt Data
        // $amount = $this->null2unknown($responseData["vpc_Amount"]);
        // if (intval($order->getTotal() * 100) != $amount) {
        //     throw new VSException("Số tiền bạn đã thanh toán không trùng khớp với hoá đơn", 'order_paid_amount_not_match');
        // }

        // $receiptNo = $this->null2unknown($responseData["vpc_ReceiptNo"]);
        // $merchTxnRef = $this->null2unknown($responseData["vpc_MerchTxnRef"]);
        // if ($merchTxnRef != VSSession::get('vpc_MerchTxnRef')) {
        //     throw new VSException("Mã tham chiếu hoá đơn không hợp lệ", 'order_invalid_merchref');
        // }

        // get and remove the vpc_TxnResponseCode code from the response fields as we
        // do not want to include this field in the hash calculation
        // $vpc_Txn_Secure_Hash = $responseData["vpc_SecureHash"];
        // unset($responseData["vpc_SecureHash"]);
        // ksort($responseData);

        // Build hash data
        // $md5HashData = $this->__buildHashData($responseData);
        // // Hash compare
        // if (strtoupper($vpc_Txn_Secure_Hash) != $this->__makeHash($md5HashData)) {
            // Secure Hash validation failed, add a data field to be displayed later.
            // $hashValidated = "INVALID HASH";
            // $order->setStatus(VSOrderStatus::PENDING_UNPAID);
        // } else {
            $order->setStatus(VSOrderStatus::PENDING_PAID);
        // }

        // Transaction id on payment gateway
        if(!empty($responseData["transaction_id"])) {
            $order->setTransactionId($responseData["transaction_id"]);
        }

        return $order;
    }

    /**
	 * Hàm thực hiện xác minh tính chính xác thông tin trả về từ BaoKim.vn
	 * @param $url_params chứa tham số trả về trên url
	 * @return true nếu thông tin là chính xác, false nếu thông tin không chính xác
	 */
	public function verifyResponseURL($params = array())
	{
		if(empty($params['checksum'])){
			throw new VSException("Dữ liệu trả về từ cổng thanh toán không hợp lệ",'order_baokim_invalid_checksim');
		}

		$checksum = $params['checksum'];
		unset($params['checksum']);
		ksort($params);

		if(strcasecmp($checksum,hash_hmac('SHA1',implode('',$params),SECURE_PASS))!==0) {
            throw new VSException("Dữ liệu trả về từ cổng thanh toán không hợp lệ",'order_baokim_invalid_checksim');
        }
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

        return $order;
    }

    /**
     * Process response data from Baokim and response to end-users.
     * @param  VSOrderPublicController $controller
     * @return VSOrderEntity
     */
    public function finalize(VSOrderPublicController $controller)
    {
        // Set baokim payment type
        $data = array();
        $data['payment_type'] = VSPaymentType::BAOKIM;
        // Processing response data and return order if success
        $order = $this->__processResponse($controller);

        // Update payment type
        $controller->model->edit($order->getId(), $data);
        $order->setPaymentType($data['payment_type']);

        return $order;
    }

    /**
     * Build has data from Baokim response data.
     * @param  array  $responseData
     * @return array - Hash data.
     */
    private function __buildHashData($responseData = array())
    {
        $md5HashData = "";
        // Sort all the incoming vpc response fields and leave out any with no value
        foreach ($responseData as $key => $value) {
            // Chỉ lấy các tham số bắt đầu bằng "vpc_" hoặc "user_" và khác trống và không phải chuỗi hash code trả về
            if ($key != "vpc_SecureHash" && (strlen($value) > 0) && ((substr($key, 0, 4) == "vpc_") || (substr($key, 0, 5) == "user_"))) {
                $md5HashData .= $key . "=" . $value . "&";
            }
        }
        // Xóa dấu & thừa cuối chuỗi dữ liệu
        $md5HashData = rtrim($md5HashData, "&");

        return $md5HashData;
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
        $orderReference = VSDatetime::createFromFormat('Y-m-d H:i:s', $order->getCreatedAt())->format('YmdHis') . time();
        VSSession::set('vpc_MerchTxnRef', $orderReference);

        // Amount calculating with shipping fee
        $shippingFee = 0;
        if($order->getShippingFee() > 0) $shippingFee = $order->getShippingFee();

        $returnURL = VSUrl::base() . VSSetting::s('payment_gateway_baokim_return_url', "order/paymentreturn/baokim");

        $params = array(
            'merchant_id'		=>	strval($this->__merchantId),
			'order_id'			=>	strval($order->getCode()),
			'business'			=>	strval($this->__email),
			'total_amount'		=>	strval($order->getTotal()),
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

        $params['checksum']=$this->__makeHash($params);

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
        $this->__secureSecret = VSSetting::s('payment_gateway_baokim_secret_', "6D0870CDE5F24F34F3915FB0045120DB");
        $this->__merchantId   = VSSetting::s('payment_gateway_baokim_merchant_', "TESTONEPAY");
        $this->__accessCode   = VSSetting::s('payment_gateway_baokim_accesscode_', "6BEB2546");
        $this->__email = VSSetting::s('payment_gateway_baokim_email','');
        $this->__URL = VSSetting::s('payment_gateway_baokim_url','https://www.baokim.vn/payment/order/version11');
    }
}
