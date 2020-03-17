<?php

class VSSeller {
    /**
     * Check seller profile
     *
     * @param VSUserEntity $user
     * @return VSMarketplaceEntity
     * @throws VSException
     */
    public static function checkProfile(VSUserEntity $user):VSMarketplaceEntity {
        $modelSeller = VSModel::load('Marketplace');
        $sellerProfile = $modelSeller->loadSellerProfileByUser($user);

        try {
            if(null === $sellerProfile) {
                throw new VSException(
                    'Không tìm thấy tài khoản bán hàng của bạn, vui lòng đăng ký trước khi thực hiện chức năng yêu cầu.',
                    'marketplace_no_seller_account'
                );
            }
    
            if($sellerProfile->getStatus() == 0) {
                throw new VSException(
                    'Tài khoản bán hàng của bạn đang chờ duyệt để thực hiện chức năng yêu cầu',
                    'marketplace_seller_awaiting_approval'
                );
            }
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('user');
        }

        return $sellerProfile;
    }
}