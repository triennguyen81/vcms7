<?php
/**
 * Class VSPromotionPublicModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'Trait' . DS . 'VSModel.php';
require_once __DIR__ . DS . 'Type' . DS . 'VSLoader' . PHP_EXT;
require_once __DIR__ . DS . 'VSPromotionHandler' . PHP_EXT;
require_once __DIR__ . DS . 'Exception' . DS . 'VSInvalidCouponCodeException' . PHP_EXT;
require_once __DIR__ . DS . 'Exception' . DS . 'VSInvalidOnepayException' . PHP_EXT;

class VSPromotionPublicModel extends VSModelPublic
{
    protected $_tableName   = TABLE_PREFIX . 'promotions';
    protected $_primaryKey  = 'promotions_id';
    protected $_fieldPrefix = 'promotions_';

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity           = VSEntity::getInstance()->load($this);
        $this->modelCouponCode = VSModel::load($this, 'CouponCode/');
        $this->__modelQuantity   = VSModel::load($this, 'Quantity/');
    }

    /**
     * Get a promotion by coupon code.
     * @param  VSPromotionCouponCodeEntity $couponCode
     * @return VSPromotionEntity
     */
    public function getByCouponCode($code = '')
    {
        if (empty($code)) {
            throw new VSException('Bạn phải nhập vào mã khuyến mãi', 'promotion_coupon_code_emtpy');
        }

        $sql = 'SELECT p.*, cc.* FROM ' . $this->_tableName . ' p
            LEFT JOIN ' . $this->_tableCouponCode . ' cc
            ON cc.' . $this->_prefixCouponCode . 'promotion_id = p.' . $this->_primaryKey . '
            WHERE p.' . $this->_fieldPrefix . 'status > 0
            AND cc.' . $this->_prefixCouponCode . 'code=' . $this->doQuote($code) . '
            ORDER BY ' . $this->_fieldPrefix . 'start DESC';
        // Save this later reference, don't know why it's case sensitive select
        // 'AND BINARY cc.' . $this->_prefixCouponCode . 'code=' . $this->doQuote($code) . ' ' .

        $data = $this->query($sql);

        if (empty($data)) {
            return false;
        }

        $promotion  = $this->parseEntity(current($data));
        $couponCode = $this->modelCouponCode->parseEntity(current($data));
        $promotion->setTypeEntity($couponCode);

        $this->loadProducts($promotion);
        if ($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
            $this->loadUsers($promotion);
        }

        return $promotion;
    }

    private function __validatePromotion(VSPromotionEntity $promotion) {
        // Check valid time
        $isValid = $promotion->isValidNow();
        if ($isValid !== true) {
            if ($isValid == 1) {
                throw new VSInvalidCouponCodeException(
                    'Chương trình khuyến mãi với mã bạn nhập vào chưa đến. Thời gian áp dụng khuyến mãi bắt đầu từ lúc %s.',
                    'promotion_not_come', $promotion->start()->format('d/m/Y H:i')
                );
            }
            if ($isValid == 2) {
                throw new VSInvalidCouponCodeException(
                    'Chương trình khuyến mãi với mã bạn nhập vào đã hết hạn. Thời gian kết thúc chương trình từ lúc %s.',
                    'promotion_expired', $promotion->end()->format('d/m/Y H:i')
                );
            }
        }

        // Getting cart to validate if cart total meet the minimum value
        $modelCart = VSModel::load('Cart');
        $cart      = $modelCart->get();
        // Load products to cart
        $modelProduct        = VSModel::load('Product');
        $products            = $modelProduct->getByIds($cart->productIds());
        $modelUserGroupPrice = VSModel::load($modelProduct, 'UserGroupPrice');
        $modelUserGroupPrice->loadForProducts($products);
        $cart->addProducts($products);

        $minValueText = number_format($promotion->getMinValue()) . ' ' . $this->lang->t('global_currency', 'VNĐ');
        if ($cart->total() < $promotion->getMinValue()) {
            throw new VSInvalidCouponCodeException(
                'Giá trị đơn hàng chưa đủ điều kiện áp dụng mã khuyến mãi <b>%s</b>. Để áp dụng mã này, đơn hàng của bạn phải có giá trị tối thiểu <b>%s</b>.',
                'promotion_min_value_not_meet', $code, $minValueText
            );
        }
    }

    public function validateOnepay($promotionId = 0) {
        if(empty($promotionId)) {
            throw new VSInvalidOnepayException('Chương trình mà bạn áp dụng không tồn tại', 'promotion_onepay_not_existed');
        }

        $promotion = $this->getItem($promotionId);
        $this->__validatePromotion($promotion);

        return $promotion;
    }

    public function validateCouponCode($code = '') {
        // Empty coupon code
        if (empty(VSString::trim($code))) {
            throw new VSInvalidCouponCodeException('Bạn phải nhập vào mã khuyến mãi', 'promotion_coupon_code_empty');
        }

        // Get promotion by coupon code
        $promotion = $this->getByCouponCode($code);
        if (false === $promotion) {
            throw new VSInvalidCouponCodeException(
                'Mã khuyến mãi mà bạn sử dụng không hoạt động',
                'promotion_coupon_code_disabled'
            );
        }

        $this->__validatePromotion($promotion);

        // Get coupon code
        $couponCode = $promotion->typeEntity();
        $couponCode->setPromotion($promotion);
        switch($couponCode->getType()) {
            case VSPromotionCouponCodeType::PRIVATE_CODE:
                $this->modelCouponCode->privateTypeValidate($couponCode);
                break;

            case VSPromotionCouponCodeType::PUBLIC_MCODE:
                $this->modelCouponCode->publicTypeValidate($couponCode);
                break;

            default:
                throw new VSInvalidCouponCodeException(
                    'Loại mã khuyến mãi không hợp lệ để xác thực', 'promotion_invalid_coupon_code'
                );
        }

        return $promotion;
    }

    /**
     * Validate and apply coupon code to cart.
     * @param  string $code
     * @throws VSUnauthenticatedUserException - When user not logged in and using private code.
     * @throws VSInvalidCouponCodeException - when coupon code validate fail.
     * @return VSPromotionCouponCodeEntity
     */
    public function applyCouponCode($code = '')
    {


        // Check coupon code log
        $modelCouponCodeLog = VSModel::load($this->modelCouponCode, 'CouponCodeLog');
        //  else {
        //     $collaboratorIds = $this->modelCouponCode->getObjectIds($couponCode->getId(), 'Collaborator');
        //     if (empty($collaboratorIds)) {
        //         throw new VSInvalidCouponCodeException('Mã khuyến mãi %s chưa được kích hoạt sử dụng', 'promotion_multi_code_not_linked_collaborator', $couponCode->getCode());
        //     }
        //
        //     // Check limit if coupon code is multi code
        //     if (!empty($couponCode->getLimit()) && $couponCode->getLimit() == $modelCouponCodeLog->countCodeUsedByUser($couponCode->getId(), $user->getId())) {
        //         throw new VSInvalidCouponCodeException(
        //             'Mã khuyến mãi mà bạn nhập vào đã vượt quá số lần sử dụng cho phép',
        //             'promotion_coupon_code_over_limit'
        //         );
        //     }
        // }

        // VSPromotionHandler::getInstance()->addInputCouponCodePromotion($promotion);
        // $modelCart->save();

        return $couponCode;
    }

    /**
     * Get public coupon codes by list of products' id.
     * @param  array  $productIds - Products' id.
     * @return array - List of promotions.
     */
    public function getActivePublicCodeByProductIds($productIds = [])
    {
        if (empty($productIds)) {
            return [];
        }

        $sql = 'SELECT cc.*,cl.*,p.*,po.' . $this->_prefixObject . 'object_id AS product_id FROM ' . $this->_tableName . ' p
            LEFT JOIN ' . $this->_tableObject . ' po
                ON po.' . $this->_prefixObject . 'promotion_id = p.' . $this->_primaryKey . '
            LEFT JOIN ' . $this->_tableCouponCode . ' cc
                ON p.' . $this->_primaryKey . ' = cc.' . $this->_prefixCouponCode . 'promotion_id
            LEFT JOIN ' . $this->_tableLimit . ' cl
                ON cl.' . $this->_limitPrefix . 'code_id = cc.' . $this->_prefixCouponCode . 'id
            WHERE po.' . $this->_prefixObject . 'object_id IN (' . VSString::implode(',', VSArray::parseInt( $productIds)) . ')
                AND po.' . $this->_prefixObject . 'object_type = ' . $this->doQuote('Product') . '
                AND cc.' . $this->_prefixCouponCode . 'type = ' . VSPromotionCouponCodeType::PUBLIC_MCODE . '
                AND p.' . $this->_fieldPrefix . 'start < NOW()
                AND p.' . $this->_fieldPrefix . 'end > NOW()
                AND p.' . $this->_fieldPrefix . 'status = 1
            GROUP BY ' . $this->_primaryKey . '
            ORDER BY p.' . $this->_fieldPrefix . 'start DESC';

        $data = $this->query($sql);

        $promotions = [];
        foreach ($data as $row) {
            // Get the coupon code
            $couponCode = $this->modelCouponCode->parseEntity($row);
            $couponCode->setLimit($row[$this->_limitPrefix . 'limit']);
            $couponCode->setUsedQuantity($row[$this->_limitPrefix . 'used_quantity']);
            if (!empty($couponCode->getLimit())
                && $couponCode->getLimit() <= $couponCode->getUsedQuantity()) {
                continue;
            }
            // Get promotion
            $promotion                       = $this->parseEntity($row);
            $promotions[$promotion->getId()] = $promotion;
            $promotion->setTypeEntity($couponCode);
        }

        $this->_items += $promotions;

        return $promotions;
    }

    /**
     * Load coupon codes by specified promotions.
     * @param  array  $promotions
     * @return array
     */
    public function loadCouponCodes($promotions = []) {
        if(empty($promotions)) return [];

        $couponCodes = $this->modelCouponCode->loadByPromotions($promotions);

        return $couponCodes;
    }

    public function mapProducts($products = []) {
        if(empty($products)) return;

        $promotionHandler = VSPromotionHandler::getInstance();
        $promotions = $promotionHandler->getPromotions();

        if(empty($promotions)) return;

        $sql = 'SELECT po.* FROM '. $this->_tableObject . ' po
            RIGHT JOIN '.$this->_tableName.' pr
                ON po.'.$this->_prefixObject.'promotion_id = pr.'.$this->_primaryKey.'
            RIGHT JOIN '.$this->_tableProduct.' p
                ON p.'.$this->_productPrefix.'id = po.'.$this->_prefixObject.'object_id
            WHERE po.' . $this->_prefixObject . 'promotion_id IN (' . VSString::implode(', ', VSArray::keys($promotions)) . ')' . '
                AND po.' . $this->_prefixObject . 'object_type = ' . $this->doQuote('Product').'
                AND (
                    (pr.'.$this->_fieldPrefix.'product_list_type = 0 AND '.$this->_prefixObject.'object_id IN('.VSString::implode(', ', VSArray::keys($products)).'))
                    OR (pr.'.$this->_fieldPrefix.'product_list_type = 1 AND '.$this->_prefixObject.'object_id NOT IN('.VSString::implode(', ', VSArray::keys($products)).'))
                    )';
        $data = $this->query($sql);

        if(empty($data)) return;

        foreach($data as $row) {
            if(!isset($products[$row[$this->_prefixObject.'object_id']])) continue;

            $products[$row[$this->_prefixObject.'object_id']]
                ->addPromotion($promotions[$row[$this->_prefixObject.'promotion_id']]);
        }
    }

    public function getActiveOnepay(VSDateTime $dt = null) {
        if (null === $dt) {
            return;
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' pr
            WHERE pr.' . $this->_fieldPrefix . 'start <= ' . $this->doQuote($dt->format(VSDateTime::DB_DATETIME)) . '
                AND pr.' . $this->_fieldPrefix . 'end >= ' . $this->doQuote($dt->format(VSDateTime::DB_DATETIME)) . '
                AND pr.' . $this->_fieldPrefix . 'status > 0
                AND pr.'.$this->_fieldPrefix.'type = '.VSPromotionType::ONEPAY.'
            ORDER BY ' . $this->_fieldPrefix . 'start DESC';
        $data = $this->query($sql);

        if (empty($data)) {
            return false;
        }

        $promotions = $this->parseEntities($data);

        return $promotions;
    }

    public function getActivePublicCouponCodes(VSDateTime $dt = null)
    {
        if (null === $dt) {
            return;
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' pr
            LEFT JOIN '.$this->_tableCouponCode.' cc
                ON cc.'.$this->_prefixCouponCode.'promotion_id = pr.'.$this->_primaryKey.'
            WHERE pr.' . $this->_fieldPrefix . 'start <= ' . $this->doQuote($dt->format(VSDateTime::DB_DATETIME)) . '
                AND pr.' . $this->_fieldPrefix . 'end >= ' . $this->doQuote($dt->format(VSDateTime::DB_DATETIME)) . '
                AND pr.' . $this->_fieldPrefix . 'status > 0
                AND pr.'.$this->_fieldPrefix.'type = '.VSPromotionType::COUPON_CODE.'
                AND cc.'.$this->_prefixCouponCode.'type IN('.VSPromotionCouponCodeType::PUBLIC_MCODE.')
            ORDER BY ' . $this->_fieldPrefix . 'start DESC';
        $data = $this->query($sql);

        if (empty($data)) {
            return false;
        }

        $promotions = $this->parseEntities($data);

        return $promotions;
    }

    /**
     * Get all active coupon code by list of products.
     * @param  array  $products
     * @param  string $timestamp
     * @return array - List of VSPromotionEntity
     */
    public function loadActiveByProducts($products = [], $timestamp = '')
    {
        if (empty($products) || empty($timestamp)) {
            return false;
        }

        $sql = 'SELECT po.*, pr.* FROM ' . $this->_tableName . ' pr
            RIGHT JOIN ' . $this->_tableObject . ' po
                ON ' . $this->_prefixObject . 'promotion_id = ' . $this->_primaryKey . '
            WHERE pr.' . $this->_fieldPrefix . 'start <= ' . $this->doQuote($timestamp) . '
                AND pr.' . $this->_fieldPrefix . 'end >= ' . $this->doQuote($timestamp) . '
                AND pr.' . $this->_fieldPrefix . 'status > 0
                AND po.' . $this->_prefixObject . 'object_type = ' . $this->doQuote('Product') . '
                AND (
                    (pr.'.$this->_fieldPrefix.'product_list_type = 0 AND po.' . $this->_prefixObject . 'object_id IN (' . VSString::implode(', ', VSArray::keys($products)) . ')' . ')
                    OR (pr.'.$this->_fieldPrefix.'product_list_type = 1 AND po.' . $this->_prefixObject . 'object_id NOT IN (' . VSString::implode(', ', VSArray::keys($products)) . ')' . ')
                )
            ORDER BY ' . $this->_fieldPrefix . 'start DESC';
        $data = $this->query($sql);

        if (empty($data)) {
            return false;
        }

        $promotionHandler = VSPromotionHandler::getInstance();
        $promotions       = [];

        foreach ($data as $row) {
            $promotion = $promotionHandler->getByPromotionId($row[$this->_primaryKey]);
            if (false === $promotion) {
                // $promotion = $this->getItem($row[$this->_primaryKey]);
                $promotion = $this->parseEntity($row);

                if ($promotion->getType() == VSPromotionType::PRODUCT_GROUP) {
                    $this->loadProductsQuantities($promotion);
                }

                $promotionHandler->addPromotion($promotion);
            }

            $promotions[$promotion->getId()] = $promotion;
            $promotion->addProduct($products[$row[$this->_prefixObject . 'object_id']]);
        }

        // Load quantity configuration for promotion
        $quantityPromotions = $promotionHandler->getQuantityPromotions();
        if (!empty($quantityPromotions)) {
            $this->__modelQuantity->getForPromotions($quantityPromotions);
        }

        return $promotions;
    }

    //  /**
    //   * Get active coin promotion at specific time.
    //   * @param  string $timestamp
    //   * @return VSPromotionEntity - Coin promotion
    //   */
    //  public function getActiveCoinPromotionsByTime($timestamp = '') {
    //      $sql = 'SELECT * FROM '.$this->_tableName.
    //          ' WHERE '.$this->_fieldPrefix.'start <= '.$this->doQuote($timestamp).
    //          ' AND '.$this->_fieldPrefix.'end >= '.$this->doQuote($timestamp).
    //          ' AND ('.$this->_fieldPrefix.'type = '.VSPromotionType::USE_COIN.
    //          ' OR '.$this->_fieldPrefix.'type = '.VSPromotionType::EARN_COIN.')'.
    //          ' ORDER BY '.$this->_fieldPrefix.'value DESC';
    //      $data = $this->query($sql);
    //
    //      if(empty($data)) return [];
    //      $promotions = $this->parseEntities($data);
    //
    //      // Load products for earning coin promotion
    //      $sqlProduct = 'SELECT * FROM '.$this->_tableObject.
    //         ' WHERE '.$this->_prefixObject.'promotion_id IN ('.VSString::implode(',', VSArray::parseInt( VSArray::keys($promotions))).')';
    //      $dataProduct = $this->query($sqlProduct);
    //      foreach($dataProduct as $row) {
    //          $promotions[$row[$this->_prefixObject.'promotion_id']]->addObjectId('Product',$row[$this->_prefixObject.'object_id']);
    //      }
    //
    //      return $promotions;
    //  }

    public function getAll($limit = 10)
    {
        $currentTimeString = VSDateTime::create()->format(VSDateTime::DB_DATETIME);

        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'lang = ' . $this->doQuote($this->lang->getLanguage()->getCode()) . '
                AND ' . $this->_fieldPrefix . 'status = 1
            ORDER BY ' . $this->_primaryKey . ' DESC';

        $data = $this->getPagingByCustomSQL($sql, $limit, true);

        return $this->parseEntities($data);
    }

    use VSPromotionModelTrait;
}
