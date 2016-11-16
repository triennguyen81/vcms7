<?php
/**
 * Class VSOnepay
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSOnepay implements VSGatewayInterface
{
	private $__responseCode = array(
		'visa' => array(
	        "0" => "Transaction Successful",
	        "?" => "Transaction status is unknown",
	        "1" => "Bank system reject",
	        "2" => "Bank Declined Transaction",
	        "3" => "No Reply from Bank",
	        "4" => "Expired Card",
	        "5" => "Insufficient funds",
	        "6" => "Error Communicating with Bank",
	        "7" => "Payment Server System Error",
	        "8" => "Transaction Type Not Supported",
	        "9" => "Bank declined transaction (Do not contact Bank)",
	        "A" => "Transaction Aborted",
	        "C" => "Transaction Cancelled",
	        "D" => "Deferred transaction has been received and is awaiting processing",
	        "F" => "3D Secure Authentication failed",
	        "I" => "Card Security Code verification failed",
	        "L" => "Shopping Transaction Locked (Please try the transaction again later)",
	        "N" => "Cardholder is not enrolled in Authentication scheme",
	        "P" => "Transaction has been received by the Payment Adaptor and is being processed",
	        "R" => "Transaction was not processed - Reached limit of retry attempts allowed",
	        "S" => "Duplicate SessionID (OrderInfo)",
	        "T" => "Address Verification Failed",
	        "U" => "Card Security Code Failed",
	        "V" => "Address Verification and Card Security Code Failed",
			"99" => "User Cancel"
		),
		'atm' => array(
			"0" => "Giao dịch thành công - Approved",
			"1" => "Ngân hàng từ chối giao dịch - Bank Declined",
			"3" => "Mã đơn vị không tồn tại - Merchant not exist",
			"4" => "Không đúng access code - Invalid access code",
			"5" => "Số tiền không hợp lệ - Invalid amount",
			"6" => "Mã tiền tệ không tồn tại - Invalid currency code",
			"7" => "Lỗi không xác định - Unspecified Failure ",
			"8" => "Số thẻ không đúng - Invalid card Number",
			"9" => "Tên chủ thẻ không đúng - Invalid card name",
			"10" => "Thẻ hết hạn/Thẻ bị khóa - Expired Card",
			"11" => "Thẻ chưa đăng ký sử dụng dịch vụ - Card Not Registed Service(internet banking)",
			"12" => "Ngày phát hành/Hết hạn không đúng - Invalid card date",
			"13" => "Vượt quá hạn mức thanh toán - Exist Amount",
			"21" => "Số tiền không đủ để thanh toán - Insufficient fund",
			"99" => "Người sủ dụng hủy giao dịch - User cancel"
		)
	);

	public function null2unknown($data) {
		if ($data == "") {
			return "No Value Returned";
		} else {
			return $data;
		}
	}

	private function __getResponseDescription($type,$code) {
		$lang = VSLanguagePublic::getInstance();

		if(isset($this->__responseCode[$type][$code])) {
			return $lang->t('onepay_code_'.$type.'_'.$code,$this->__responseCode[$type][$code]);
		}

		return $lang->t('onepay_code_null',"Unable to be determined");
	}

	public function finalize(VSOrderPublicController $controller) {
		$data = array('orders_status' => VSOrderStatus::PENDING_PAID);

		$type = $controller->request->vs(3);
		switch($type) {
			case 'visa':
				$data['orders_payment_type'] = VSPaymentType::ONEPAY_INTL;
			break;
			case 'atm':
				$data['orders_payment_type'] = VSPaymentType::ONEPAY_LOCAL;
			break;
			default:
				throw new VSException("Không xác định được phương thức thanh toán Onepay",'onepay_unidentify_type');
			break;
		}

		$SECURE_SECRET = VSSetting::s('payment_gateway_onepay_secret',"6D0870CDE5F24F34F3915FB0045120DB");
		if(empty($SECURE_SECRET)) {
			throw new VSException(__METHOD__." - Secure secret is empty");
		}

		$responseData = $controller->request->get();
		$txnResponseCode = $this->null2unknown($responseData["vpc_TxnResponseCode"]);
		if($txnResponseCode == "No Value Returned") {
			throw new VSException("Không có giá trị nào được trả về",'onepay_no_value_return');
		}

		if($txnResponseCode != 0) {
			// Message from payment gateway
			$message = $this->null2unknown($responseData["vpc_Message"]);
			throw new VSException($this->__getResponseDescription($type,$txnResponseCode).": ".$message);
		}

		// get and remove the vpc_TxnResponseCode code from the response fields as we
		// do not want to include this field in the hash calculation
		$vpc_Txn_Secure_Hash = $responseData["vpc_SecureHash"];
		unset($responseData["vpc_SecureHash"]);
	    ksort($responseData);
	    //$md5HashData = $SECURE_SECRET;
	    //khởi tạo chuỗi mã hóa rỗng
	    $md5HashData = "";
	    // sort all the incoming vpc response fields and leave out any with no value
	    foreach ($responseData as $key => $value) {
	//        if ($key != "vpc_SecureHash" or strlen($value) > 0) {
	//            $md5HashData .= $value;
	//        }
	//      chỉ lấy các tham số bắt đầu bằng "vpc_" hoặc "user_" và khác trống và không phải chuỗi hash code trả về
	        if ($key != "vpc_SecureHash" && (strlen($value) > 0) && ((substr($key, 0,4)=="vpc_") || (substr($key,0,5) =="user_"))) {
			    $md5HashData .= $key . "=" . $value . "&";
			}
	    }
	//  Xóa dấu & thừa cuối chuỗi dữ liệu
	    $md5HashData = rtrim($md5HashData, "&");

	//    if (strtoupper ( $vpc_Txn_Secure_Hash ) == strtoupper ( md5 ( $md5HashData ) )) {
	//    Thay hàm tạo chuỗi mã hóa
		if (strtoupper ( $vpc_Txn_Secure_Hash ) != strtoupper(hash_hmac('SHA256', $md5HashData, pack('H*',$SECURE_SECRET)))) {
			// Secure Hash validation failed, add a data field to be displayed
			// later.
			// $hashValidated = "INVALID HASH";
			throw new VSException("Mã giao dịch không hợp lệ",'onepay_invalid_hash');
	    }

		$orderId = $controller->request->vs(4);
		$order = $this->checkOrder($controller,$orderId);
		// Define Variables
		// ----------------
		// Extract the available receipt fields from the VPC Response
		// If not present then let the value be equal to 'No Value Returned'
		// Standard Receipt Data
		$amount = $this->null2unknown($responseData["vpc_Amount"]);
		if(intval($order->getTotal()*100) != $amount) {
			throw new VSException("Số tiền bạn đã thanh toán không trùng khớp với hoá đơn",'order_paid_amount_not_match');
		}

		$orderInfo = $this->null2unknown($responseData["vpc_OrderInfo"]);
		$orderCode = VSSetting::s('order_code_prefix',"VSO").$order->getId();
		if($orderCode != $orderInfo) {
			throw new VSException("Mã hoá đơn không hợp lệ",'order_invalid_code');
		}

		// $receiptNo = $this->null2unknown($responseData["vpc_ReceiptNo"]);
		$merchTxnRef = $this->null2unknown($responseData["vpc_MerchTxnRef"]);
		if($merchTxnRef != VSSession::get('vpc_MerchTxnRef')) {
			throw new VSException("Mã tham chiếu hoá đơn không hợp lệ",'order_invalid_merchref');
		}

		// Transaction id on payment gateway
		// $transactionNo = $this->null2unknown($responseData["vpc_TransactionNo"]);
        $controller->model->edit($order->getId(),$data);

        return $order;
	}

	private function __buildURL(VSOrderPublicController $controller, $type = "", $vpcURL = "") {
		// Get order
		$order = $controller->model->getLastCheckingOut($controller->request->vs(2));
		//Version 2.0

	   // *********************
	   // START OF MAIN PROGRAM
	   // *********************

	   // Define Constants
	   // ----------------
	   // This is secret for encoding the MD5 hash
	   // This secret will vary from merchant to merchant
	   // To not create a secure hash, let SECURE_SECRET be an empty string - ""
	   // $SECURE_SECRET = "secure-hash-secret";
	   $SECURE_SECRET = VSSetting::s('payment_gateway_onepay_secret',"6D0870CDE5F24F34F3915FB0045120DB");
	   $orderReference = VSDatetime::createFromFormat('Y-m-d H:i:s',$order->getCreatedAt())->format('YmdHis').time();
	   VSSession::set('vpc_MerchTxnRef',$orderReference);

	   // Receiver address
	   $receiverAddresses = VSString::explode(VSString::stripUnicode($order->getReceiverAddress()),",");
	   $receiverAddresses = VSArray::trim($receiverAddresses);
	   rsort($receiverAddresses);

	   $receiverProvince = array_shift($receiverAddresses);
	   $receiverDistrict = array_shift($receiverAddresses);
	   // Billing address
	   $billingAddresses = VSString::explode(VSString::stripUnicode($order->getBillingAddress()),",");
	   $billingAddresses = VSArray::trim($billingAddresses);
	   rsort($billingAddresses);

	   $billingProvince = array_shift($billingAddresses);
	   $billingDistrict = array_shift($billingAddresses);

	   $postData = array(
		   'AgainLink' => urlencode(VSRequest::referrer()),
		   'Title' => "VPC 3-Party",
		   'vpc_Merchant' => VSSetting::s('payment_gateway_onepay_merchent',"TESTONEPAY"),
		   'vpc_AccessCode' => VSSetting::s('payment_gateway_onepay_accesscode',"6BEB2546"),
		   'vpc_MerchTxnRef' => $orderReference,
		   'vpc_OrderInfo' => VSSetting::s('order_code_prefix',"VSO").$order->getId(),
		   'vpc_Amount' => intval($order->getTotal()*100),
		   'vpc_ReturnURL' => VSUrl::base().VSSetting::s('payment_gateway_onepay_return_url',"order/paymentreturn/onepay")."/".$type."/".$order->getId(),
		   'vpc_Version' => VSSetting::s('payment_gateway_onepay_version',2),
		   'vpc_Command' => 'pay',
		   'vpc_Locale' => VSSetting::s('payment_gateway_onepay_locale',"en"),
		   'vpc_TicketNo' => VSRequest::ip(),
		   'vpc_SHIP_Street01' => VSString::implode(", ",$receiverAddresses),
		   'vpc_SHIP_Provice' => $receiverDistrict,
		   'vpc_SHIP_City' => $receiverProvince,
		   'vpc_SHIP_Country' => 'Viet Nam',
		   'vpc_Customer_Phone' => $order->getPhone(),
		   'vpc_Customer_Email' => $order->getEmail(),
		   'vpc_Customer_Id' => $order->getEmail(),
		   'AVS_Street01' => VSString::implode(", ",$billingAddresses),
		   'AVS_StateProv' => $billingDistrict,
		   'AVS_City' => $billingProvince,
		   'AVS_Country' => 'Viet Nam',
		   'AVS_PostCode' => 10000,
		   'display' => ""
	   );

	   $md5HashData = "";

	   ksort ($postData);

	   // set a parameter to show the first pair in the URL
	   $appendAmp = 0;

	   foreach($postData as $key => $value) {

	       // create the md5 input and URL leaving out any fields that have no value
	       if (strlen($value) > 0) {

	           // this ensures the first paramter of the URL is preceded by the '?' char
	           if ($appendAmp == 0) {
	               $vpcURL .= urlencode($key) . '=' . urlencode($value);
	               $appendAmp = 1;
	           } else {
	               $vpcURL .= '&' . urlencode($key) . "=" . urlencode($value);
	           }
	           //$md5HashData .= $value; sử dụng cả tên và giá trị tham số để mã hóa
	           if ((strlen($value) > 0) && ((substr($key, 0,4)=="vpc_") || (substr($key,0,5) =="user_"))) {
	   		    $md5HashData .= $key . "=" . $value . "&";
	   		}
	       }
	   }
	   //xóa ký tự & ở thừa ở cuối chuỗi dữ liệu mã hóa
	   $md5HashData = rtrim($md5HashData, "&");
	   // Create the secure hash and append it to the Virtual Payment Client Data if
	   // the merchant secret has been provided.
	   if (strlen($SECURE_SECRET) > 0) {
	       //$vpcURL .= "&vpc_SecureHash=" . strtoupper(md5($md5HashData));
	       // Thay hàm mã hóa dữ liệu
	       $vpcURL .= "&vpc_SecureHash=" . strtoupper(hash_hmac('SHA256', $md5HashData, pack('H*',$SECURE_SECRET)));
	   }

	   return $vpcURL;
	}

	public function process(VSOrderPublicController $controller) {
        $type = $controller->request->post('type');

		switch($type) {
			case 'visa':
				$URL = VSSetting::s('payment_gateway_onepay_intl_url','https://mtf.onepay.vn/vpcpay/vpcpay.op')."?";
				break;
			case 'atm':
				$URL = VSSetting::s('payment_gateway_onepay_local_url','https://mtf.onepay.vn/vpcpay/vpcpay.op')."?";
				break;
			default:
				throw new VSException("Không xác định được phương thức thanh toán Onepay",'order_onepay_unidentify_type');
				break;
		}

		$vpcURL = $this->__buildURL($controller,$type,$URL);
		VSRedirect::to($vpcURL);
    }
}
