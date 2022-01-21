<?php
/**
 * Class VSOnepay
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 */
class VSOnepay extends VSPaymentGateway implements VSGatewayInterface
{
    private static $__instance = null;
    /**
     * This is secret for encoding the MD5 hash
     * This secret will vary from merchant to merchant
     * To not create a secure hash, let SECURE_SECRET be an empty string - ''
     * @var string
     */
    private $__secureSecret = '';
    private $__merchantId   = '';
    private $__accessCode   = '';

    /**
     * List of defined response code.
     * @var array
     */
    private $__responseCode = array(
        'intl'  => array(
            '0'  => 'Transaction Successful',
            '?'  => 'Transaction status is unknown',
            '1'  => 'Bank system reject',
            '2'  => 'Bank Declined Transaction',
            '3'  => 'No Reply from Bank',
            '4'  => 'Expired Card',
            '5'  => 'Insufficient funds',
            '6'  => 'Error Communicating with Bank',
            '7'  => 'Payment Server System Error',
            '8'  => 'Transaction Type Not Supported',
            '9'  => 'Bank declined transaction (Do not contact Bank)',
            'A'  => 'Transaction Aborted',
            'C'  => 'Transaction Cancelled',
            'D'  => 'Deferred transaction has been received and is awaiting processing',
            'F'  => '3D Secure Authentication failed',
            'I'  => 'Card Security Code verification failed',
            'L'  => 'Shopping Transaction Locked (Please try the transaction again later)',
            'N'  => 'Cardholder is not enrolled in Authentication scheme',
            'P'  => 'Transaction has been received by the Payment Adaptor and is being processed',
            'R'  => 'Transaction was not processed - Reached limit of retry attempts allowed',
            'S'  => 'Duplicate SessionID (OrderInfo)',
            'T'  => 'Address Verification Failed',
            'U'  => 'Card Security Code Failed',
            'V'  => 'Address Verification and Card Security Code Failed',
            '99' => 'User Cancel',
            'NA' => 'Unable to be determined',
        ),
        'local' => array(
            '0'  => 'Giao dịch thành công - Approved',
            '1'  => 'Ngân hàng từ chối giao dịch - Bank Declined',
            '3'  => 'Mã đơn vị không tồn tại - Merchant not exist',
            '4'  => 'Không đúng access code - Invalid access code',
            '5'  => 'Số tiền không hợp lệ - Invalid amount',
            '6'  => 'Mã tiền tệ không tồn tại - Invalid currency code',
            '7'  => 'Lỗi không xác định - Unspecified Failure ',
            '8'  => 'Số thẻ không đúng - Invalid card Number',
            '9'  => 'Tên chủ thẻ không đúng - Invalid card name',
            '10' => 'Thẻ hết hạn/Thẻ bị khóa - Expired Card',
            '11' => 'Thẻ chưa đăng ký sử dụng dịch vụ - Card Not Registed Service(internet banking)',
            '12' => 'Ngày phát hành/Hết hạn không đúng - Invalid card date',
            '13' => 'Vượt quá hạn mức thanh toán - Exist Amount',
            '21' => 'Số tiền không đủ để thanh toán - Insufficient fund',
            '99' => 'Người sủ dụng hủy giao dịch - User cancel',
            'NA' => 'Giao dịch thất bại - Failured',
        ),
    );

    /**
     * Parse data, if null return unknown with message 'No Value Returned'.
     * @param  string $data
     * @return string - Data if not null, otherwise return 'No Value Returned' string.
     */
    public function null2unknown($data)
    {
        if ($data == '') {
            return 'No Value Returned';
        } else {
            return $data;
        }
    }

    /**
     * Parsing response code to status message.
     * @param  string $type - Response code group or Onepay payment type.
     * @param  string $code - Response code.
     * @return string       - Status message.
     */
    private function __getResponseDescription($type, $code)
    {
        $lang = VSLanguagePublic::getInstance();

        if (isset($this->__responseCode[$type][$code])) {
            return $lang->t('onepay_code_' . $type . '_' . $code, $this->__responseCode[$type][$code]);
        }

        return $lang->t('onepay_code_' . $type . '_na', $this->__responseCode[$type]['NA']);
    }

    /**
     * Process Onepay response data and return Order entity if success.
     * @param  VSOrderPublicController $controller
     * @return VSOrderEntity
     */
    private function __processResponse(VSOrderPublicController $controller, $type, $responseData, $order)
    {
        // Secure secret checking
        if (empty($this->__secureSecret)) {
            throw new VSException(__METHOD__ . ' - Secure secret is empty');
        }

        // Define Variables
        // ----------------
        // Extract the available receipt fields from the VPC Response
        // If not present then let the value be equal to 'No Value Returned'
        // Standard Receipt Data
        // Amount calculating with shipping fee
        $amount = $order->getTotal();
        if ($order->getShippingFee() > 0) {
            $amount += $order->getShippingFee();
        }

        $amount = intval($amount * 100); // Convert for onepay

        $responseAmount = intval($this->null2unknown($responseData['vpc_Amount']));
        if (empty(VSSetting::s('payment_gateway_onepay_enable_promotion', 0))) {
            if ($amount != $responseAmount) {
                throw new VSException('Số tiền bạn đã thanh toán không trùng khớp với hoá đơn', 'order_paid_amount_not_match');
            }
        } else {
            $promotionHandler = VSPromotionHandler::getInstance();
            if($promotionHandler->hasOnePay()) {
                $cart     = VSModel::load('Cart')->get();
                $products = VSModel::load('Product')->getByIds($cart->productIds());
                $cart->addProducts($products);
                $cart->calculateTotal();
                $onepayDiscountAmount = $promotionHandler->totalDiscountByOnepay($cart) * 100;
                if($responseAmount != $amount) {
                    if($responseAmount != ($amount - $onepayDiscountAmount)) {
                        throw new VSException('Số tiền bạn đã thanh toán không trùng khớp với hoá đơn', 'order_paid_amount_not_match');
                    }

                    // In case with onepay promotion apply
                    $promotionHandler = VSPromotionHandler::getInstance();
                    if ($promotionHandler->hasOnePay()) {
                        $cart     = VSModel::load('Cart')->get();
                        $products = VSModel::load('Product')->getByIds($cart->productIds());
                        $cart->addProducts($products);
                        $cart->calculateTotal();
                        $onepayDiscountAmount = $promotionHandler->totalDiscountByOnepay($cart) * 100;
                        if ($responseAmount != $amount) {
                            if ($responseAmount != ($amount - $onepayDiscountAmount)) {
                                throw new VSException('Số tiền bạn đã thanh toán không trùng khớp với hoá đơn', 'order_paid_amount_not_match');
                            }
                        }

                        // Reupdate order item notes ;(
                        $promotionHandler = VSPromotionHandler::getInstance();
                        $modelOrder       = VSModel::load('Order');
                        $modelOrderItem   = VSModel::load($modelOrder, 'Item');
                        $orderItems       = $modelOrderItem->loadByOrder($order, true);
                        $cartItems        = $cart->items();
                        foreach ($orderItems as $orderItemId => $orderItem) {
                            $cartItem = $cartItems[$orderItem->getProductId()];
                            // Prevent null errors && item has no product
                            if (null === $cartItem
                                || !$cartItem instanceof VSCartItemEntity
                                || !$cartItem->product() instanceof VSProductEntity) {
                                continue;
                            }

                            // Onepay promotion need to wait after finish payment to decide if it's really applied ;(
                            if ($promotionHandler->isProductApplyingOnepay($cartItem->product())) {
                                $onepayPromotion = $promotionHandler->getOnepay();
                                $discountNote    = $cartItem->getDiscountNote()->add(
                                    'onepay',
                                    $onepayPromotion->discount($cartItem->product())
                                )->toDBDataType();

                                $modelOrderItem->edit($orderItemId, [
                                    'discount_note' => $discountNote
                                ]);
                            }
                        }
                    }
                }
            }
        }

        // $receiptNo = $this->null2unknown($responseData['vpc_ReceiptNo']);
        $merchTxnRef = $this->null2unknown($responseData['vpc_MerchTxnRef']);
        if ($merchTxnRef != VSSession::get('vpc_MerchTxnRef')) {
            throw new VSException('Mã tham chiếu hoá đơn không hợp lệ', 'order_invalid_merchref');
        }

        // get and remove the vpc_TxnResponseCode code from the response fields as we
        // do not want to include this field in the hash calculation
        $vpc_Txn_Secure_Hash = $responseData['vpc_SecureHash'];
        unset($responseData['vpc_SecureHash']);
        ksort($responseData);

        // Build hash data
        $md5HashData = $this->__buildHashData($responseData);
        // Hash compare
        if (strtoupper($vpc_Txn_Secure_Hash) != $this->__makeHash($md5HashData)) {
            // Secure Hash validation failed, add a data field to be displayed later.
            // $hashValidated = 'INVALID HASH';
            $order->setStatus(VSOrderStatus::PENDING_UNPAID);
        } else {
            $order->setStatus(VSOrderStatus::PENDING_PAID);
            if ($amount != $responseAmount
                && !empty(VSSetting::s('payment_gateway_onepay_enable_promotion', 0))) {
                $lang    = VSLanguagePublic::getInstance();
                $notes[] = $lang->t('order_onepay_promotion_note', 'Đơn hàng có áp dụng khuyến mãi Onepay');
                if (!empty($order->getNote())) {
                    $notes[] = $order->getNote();
                }

                $order->setNote(VSString::implode($notes, '<br />'));

                $orderTotal = $responseAmount/100 - $order->getShippingFee();
                $order->setTotal($orderTotal);
            }

        }

        // Transaction id on payment gateway
        if (!empty($responseData['vpc_TransactionNo'])) {
            $order->setTransactionId($responseData['vpc_TransactionNo']);
        }

        return $order;
    }

    /**
     * IPN response error.
     * @param  VSOrderPublicController $controller
     */
    public function ipnError(VSOrderPublicController $controller)
    {
        echo 'responsecode=0';
        exit();
    }

    private function __validateResponseCode($controller, $type, $responseData = []) {
        // If response code not returned
        $txnResponseCode = $this->null2unknown($responseData['vpc_TxnResponseCode']);
        if ($txnResponseCode == 'No Value Returned') {
            $lang    = VSLanguagePublic::getInstance();
            $message = $lang->t('onepay_no_value_return', 'Không có giá trị nào được trả về')
            . ': ' . $this->null2unknown($responseData['vpc_Message']);
            throw new VSException($message);
        }

        // Transaction fail
        if ($txnResponseCode !== '0') {
            // Message from payment gateway
            $message = $this->null2unknown($responseData['vpc_Message']);
            throw new VSException($this->__getResponseDescription($type, $txnResponseCode) . ': ' . $message);
        }

        $orderInfo = $this->null2unknown($responseData['vpc_OrderInfo']);
        // $orderId   = VSString::replace($orderInfo, VSSetting::s('order_code_prefix', 'VSO'));
        $order = $this->checkOrder($controller, $orderInfo);

        return $order;
    }

    /**
     * IPN response data process from payment gateway.
     * @param  VSOrderPublicController $controller
     * @return VSOrderEntity
     */
    public function ipnProcess(VSOrderPublicController $controller)
    {
        $type = $controller->request->vs(3);
        if (empty($type)) {
            throw new VSException(__METHOD__ . ' - Onepay payment type is empty');
        }

        // Get response data
        $responseData = $controller->request->get();

        $order = $this->__validateResponseCode($controller, $type, $responseData);
        $this->__init($controller, $type, $order);
        $order = $this->__processResponse($controller, $type, $responseData, $order);

        $data = [];
        foreach ($order->getMappingData() as $k => $v) {
            $data[VSString::replace($k, 'orders_')] = $v;
        }

        // Update payment type
        $controller->model->edit($order->getId(), $data);

        if ($order->getStatus() == VSOrderStatus::PENDING_PAID) {
            echo 'responsecode=1&desc=confirm-success';
            exit();
        }
    }

    /**
     * Process response data from Onepay and response to end-users.
     * @param  VSOrderPublicController $controller
     * @return VSOrderEntity
     */
    public function finalize(VSOrderPublicController $controller)
    {
        // Set onepay payment type
        $type = $controller->request->vs(3);
        switch ($type) {
            case 'intl':
                $paymentType = VSPaymentType::ONEPAY_INTL;
                break;
            case 'local':
                $paymentType = VSPaymentType::ONEPAY_LOCAL;
                break;
            default:
                throw new VSException('Không xác định được phương thức thanh toán Onepay', 'onepay_unidentify_type');
                break;
        }

        // Get response data
        $responseData = $controller->request->get();
        $order = $this->__validateResponseCode($controller, $type, $responseData);
        $this->__init($controller, $type, $order);

        // Processing response data and return order if success
        $order = $this->__processResponse($controller, $type, $responseData, $order);
        $data                 = [];
        $data                 = $order->toArray(true);
        $data['payment_type'] = $paymentType;

        // if ($order->getStatus() == VSOrderStatus::PENDING_PAID) {
        //     // Change status from checking out to avoid order cleaning checking out later
        //     $data['status'] = VSOrderStatus::PENDING_UNPAID;
        // }

        // Update payment type
        $controller->model->edit($order->getId(), $data);
        $order->setPaymentType($data['payment_type']);

        return $order;
    }

    /**
     * Build has data from Onepay response data.
     * @param  array  $responseData
     * @return array - Hash data.
     */
    private function __buildHashData($responseData = [])
    {
        $md5HashData = '';
        // Sort all the incoming vpc response fields and leave out any with no value
        foreach ($responseData as $key => $value) {
            // Chỉ lấy các tham số bắt đầu bằng 'vpc_' hoặc 'user_' và khác trống và không phải chuỗi hash code trả về
            if ($key != 'vpc_SecureHash' && (strlen($value) > 0) && ((substr($key, 0, 4) == 'vpc_') || (substr($key, 0, 5) == 'user_'))) {
                $md5HashData .= $key . '=' . $value . '&';
            }
        }
        // Xóa dấu & thừa cuối chuỗi dữ liệu
        $md5HashData = rtrim($md5HashData, '&');

        return $md5HashData;
    }

    /**
     * Build Onepay URL & parameters to send to Onepay server.
     * @param  VSOrderPublicController $controller
     * @param  string                  $type       - Onepay payment type, local or international.
     * @param  string                  $vpcURL     - Onepay root URL.
     * @return string - Built URL.
     */
    private function __buildURL(VSOrderPublicController $controller, VSOrderEntity $order, $type = '', $vpcURL = '')
    {
        //Version 2.0

        // *********************
        // START OF MAIN PROGRAM
        // *********************
        // Order reference
        $orderReference = VSDateTime::createFromFormat('Y-m-d H:i:s', $order->getCreatedAt())->format('YmdHis') . time();
        VSSession::set('vpc_MerchTxnRef', $orderReference);

        // Receiver address
        $receiverAddresses = VSString::explode(VSString::stripUnicode($order->getReceiverAddress()), ',');
        $receiverAddresses = VSArray::trim($receiverAddresses);
        krsort($receiverAddresses);

        $receiverProvince = array_shift($receiverAddresses);
        $receiverDistrict = array_shift($receiverAddresses);
        krsort($receiverAddresses);

        // Billing address
        $billingAddresses = VSString::explode(VSString::stripUnicode($order->getBillingAddress()), ',');
        $billingAddresses = VSArray::trim($billingAddresses);
        krsort($billingAddresses);

        $billingProvince = array_shift($billingAddresses);
        $billingDistrict = array_shift($billingAddresses);
        krsort($billingAddresses);

        // Amount calculating with shipping fee
        $amount = $order->getTotal();
        if ($order->getShippingFee() > 0) {
            $amount += $order->getShippingFee();
        }

        $amount = intval($amount * 100); // Convert for onepay

        $postData = array(
            'AgainLink'          => urlencode(VSRequest::referrer()),
            'Title'              => VSSetting::s('payment_gateway_onepay_title', 'VPC 3-Party'),
            'vpc_Merchant'       => $this->__merchantId,
            'vpc_AccessCode'     => $this->__accessCode,
            'vpc_MerchTxnRef'    => $orderReference,
            'vpc_OrderInfo'      => $order->getCode(),
            'vpc_Amount'         => $amount,
            'vpc_ReturnURL'      => VSURL::base() . VSSetting::s('payment_gateway_onepay_return_url', 'order/paymentreturn/onepay') . '/' . $type,
            'vpc_Version'        => VSSetting::s('payment_gateway_onepay_version', 2),
            'vpc_Command'        => 'pay',
            'vpc_Locale'         => 'vn',
            'vpc_TicketNo'       => VSRequest::ip(),
            'vpc_SHIP_Street01'  => VSString::implode(', ', $receiverAddresses),
            'vpc_SHIP_Provice'   => $receiverProvince,
            'vpc_SHIP_City'      => $receiverDistrict,
            'vpc_SHIP_Country'   => 'Viet Nam',
            'vpc_Customer_Phone' => $order->getPhone(),
            'vpc_Customer_Email' => $order->getEmail(),
            'vpc_Customer_Id'    => $order->getEmail(),
            'AVS_Street01'       => VSString::implode(', ', $billingAddresses),
            'AVS_StateProv'      => $billingProvince,
            'AVS_City'           => $billingDistrict,
            'AVS_Country'        => 'Viet Nam',
            'AVS_PostCode'       => 10000,
            'display'            => '',
        );

        if ($type == 'local') {
            $postData['vpc_Currency'] = 'VND';
        }

        $md5HashData = '';

        $promotionHandler = VSPromotionHandler::getInstance();
        if ($promotionHandler->hasOnePay()) {
            // $postData['vpc_Promotion_List'] = VSSetting::s('payment_gateway_onepay_pr_default_promotion_pids', 'A57A96B7390309AD9FC02D4824C43B56');
            $strPromotionIds = trim($promotionHandler->getOnepay()->getOnepayPromotionId(),',');
            $postData['vpc_Promotion_List'] = $strPromotionIds;

            $cart     = VSModel::load('Cart')->get();
            $products = VSModel::load('Product')->getByIds($cart->productIds());
            $cart->addProducts($products);
            $cart->calculateTotal();
            $amountPromotion = $amount - ($promotionHandler->totalDiscountByOnepay($cart) * 100);
            $postData['vpc_Promotion_Amount_List'] = trim(str_repeat(','.$amountPromotion, count(explode(',', $strPromotionIds))),',');
            // ddd($postData);
        }

        ksort($postData);
        // ddd($promotionHandler->hasOnePay(),$postData);

        // set a parameter to show the first pair in the URL
        $appendAmp = 0;

        foreach ($postData as $key => $value) {

            // create the md5 input and URL leaving out any fields that have no value
            if (strlen($value) > 0) {

                // this ensures the first paramter of the URL is preceded by the '?' char
                if ($appendAmp == 0) {
                    $vpcURL .= urlencode($key) . '=' . urlencode($value);
                    $appendAmp = 1;
                } else {
                    $vpcURL .= '&' . urlencode($key) . '=' . urlencode($value);
                }
                //$md5HashData .= $value; sử dụng cả tên và giá trị tham số để mã hóa
                if ((strlen($value) > 0) && ((substr($key, 0, 4) == 'vpc_') || (substr($key, 0, 5) == 'user_'))) {
                    $md5HashData .= $key . '=' . $value . '&';
                }
            }
        }
        // Xóa ký tự & ở thừa ở cuối chuỗi dữ liệu mã hóa
        $md5HashData = rtrim($md5HashData, '&');
        // Create the secure hash and append it to the Virtual Payment Client Data if
        // the merchant secret has been provided.
        if (strlen($this->__secureSecret) > 0) {
            $vpcURL .= '&vpc_SecureHash=' . $this->__makeHash($md5HashData);
        }

        return $vpcURL;
    }
    /**
     * Make hash string from hash data.
     * @param  string $hashData - String of hash data.
     * @return string         - Encoded hash string.
     */
    private function __makeHash($hashData = '')
    {
        return strtoupper(hash_hmac('SHA256', $hashData, pack('H*', $this->__secureSecret)));
    }

    /**
     * Process the payment and send to gateway.
     * @param  VSOrderPublicController $controller
     */
    public function process(VSOrderPublicController $controller)
    {
        $type = $controller->request->post('type');

        // Get order
        // Get order id from url
        $orderId = intval($controller->request->vs(2));
        $order   = $controller->model->getLastCheckingOut($orderId);

        $this->__init($controller, $type, $order);

        $URL    = $this->__getURL($type);
        $vpcURL = $this->__buildURL($controller, $order, $type, $URL);
        // ddd($vpcURL);
        VSRedirect::to($vpcURL);
    }

    public function queryDR($controller)
    {
        $type = $controller->request->post('type');
        $this->__init($controller, $type, $order);

        // This function is not complete yet
    }

    private function __getURL($type = '')
    {
        switch ($type) {
            case 'intl':
                $promotionHandler = VSPromotionHandler::getInstance();
                if ($promotionHandler->hasOnePay()) {
                    // When enable Onepay promotion
                    $URL = VSSetting::s('payment_gateway_onepay_intl_pr_url', 'https://mtf.onepay.vn/promotion/vpcpr.op') . '?';
                } else {
                    $URL = VSSetting::s('payment_gateway_onepay_intl_url', 'https://mtf.onepay.vn/vpcpay/vpcpay.op') . '?';
                }

                break;
            case 'local':
                $URL = VSSetting::s('payment_gateway_onepay_local_url', 'https://mtf.onepay.vn/onecomm-pay/vpc.op') . '?';
                break;
            default:
                throw new VSException('Không xác định được phương thức thanh toán Onepay', 'order_onepay_unidentify_type');
                break;
        }

        return $URL;
    }

    private function __init(VSOrderPublicController $controller, $type = '', VSOrderEntity $order = null)
    {
        if(VSSetting::s('payment_gateway_single', 1)) {
            $this->__secureSecret = VSSetting::s('payment_gateway_onepay_secret_' . $type, '6D0870CDE5F24F34F3915FB0045120DB');
            $this->__merchantId   = VSSetting::s('payment_gateway_onepay_merchant_' . $type, 'TESTONEPAY');
            $this->__accessCode   = VSSetting::s('payment_gateway_onepay_accesscode_' . $type, '6BEB2546');
            
            return;
        }

        if(null !== $order) {
            // Get last area
            $lastArea = $controller->getLastArea($order->getReceiverProvince());
            // ddd($lastArea);
            if (null !== $lastArea) {
                $this->__merchantId   = VSSetting::s('payment_gateway_onepay_merchant_' . $lastArea->getId(), 'TESTONEPAY');
                $this->__accessCode   = VSSetting::s('payment_gateway_onepay_accesscode_' . $lastArea->getId(), '6BEB2546');
                $this->__secureSecret = VSSetting::s('payment_gateway_onepay_secure_' . $lastArea->getId(), '6D0870CDE5F24F34F3915FB0045120DB');
                
                return;
            }

            throw new VSException('Cannot indentify area number!');

            return;
        }

        throw new VSException('Order payment settings is invalid!');
    }

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    private function __construct()
    {
    }
}
