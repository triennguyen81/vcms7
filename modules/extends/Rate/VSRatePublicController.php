<?php
/**
 * Class VSRatePublicController
 * @category Module
 * @package Rate
 * @author Asmking (Dinh Nguyen) <nguyen.dn@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSRatePublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;

    /**
     * GetInstance
     * @return $__instance
     */

    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();

        $this->model     = VSModel::load($this);
        $this->modelUser = VSModel::load('User');
    }

    /**
     * Check login.
     */
    public function checkLogin()
    {
        if (!($user = $this->modelUser->getLoggedIn())) {
            return $this->lang->t('rate_require_login', 'Bạn cần phải đăng nhập để thực hiện chức năng yêu cầu.');
        }

        return $user;
    }

    public function postLike()
    {
        VSJson::process(function () {
            $user = $this->checkLogin();

            if (!($user instanceof VSUserEntity)) {
                return ['status' => false, 'message' => $user, 'login' => true];
            }

            $object      = $this->request->post('object');
            $objectId    = $this->request->post('object_id');
            $objectModel = VSModel::load($object);
            $objectItem  = $objectModel->getItem($objectId); // throw vsexception if object id not exist

            // If user has liked, then unlike
            if (($rateId = $this->model->checkUserLiked($user->getId(), $object, $objectId)) !== false) {
                $this->model->start();
                $this->model->delete($rateId);
                $this->model->end();
            } else {
                $data = [
                    'user_id'     => $user->getId(),
                    'type'        => VSRateType::LIKE,
                    'object_type' => $object,
                    'object_id'   => $objectId,
                ];

                $this->model->start();
                $this->model->add($data);
                $this->model->end();
            }

            return ['like' => $this->model->countLikeByObject($object, $objectId)];
        });
    }

    public function postWishList()
    {
        VSJson::process(function () {
            $user = $this->checkLogin();

            if (!($user instanceof VSUserEntity)) {
                return ['status' => false, 'message' => $user, 'login' => true];
            }

            $object      = $this->request->post('object');
            $objectId    = $this->request->post('object_id');
            $objectModel = VSModel::load($object);
            $objectItem  = $objectModel->getItem($objectId); // throw vsexception if object id not exist

            // If object has belong in wishlish, then remove it
            if (($rateId = $this->model->inWishList($user->getId(), $object, $objectId)) !== false) {
                $this->model->start();
                $this->model->delete($rateId);
                $this->model->end();

                return ['wishlist' => false];
            } else {
                $data = array(
                    'user_id'     => $user->getId(),
                    'type'        => VSRateType::WISHLIST,
                    'object_type' => $object,
                    'object_id'   => $objectId,
                );

                $this->model->start();
                $this->model->add($data);
                $this->model->end();

                return ['wishlist' => true];
            }
        });
    }

    public function postPoint()
    {
        VSJson::process(function () {
            $user = $this->checkLogin();

            if (!($user instanceof VSUserEntity)) {
                return ['status' => false, 'message' => $user, 'login' => true];
            }

            $object      = $this->request->post('object');
            $objectId    = $this->request->post('object_id');
            $objectModel = VSModel::load($object);
            $objectItem  = $objectModel->getItem($objectId); // throw vsexception if object id not exist
            $point       = $this->request->post('point');
            $rate        = $this->model->getPoint($user, $object, $objectId);
            // If user has rated point, then update new point
            if (($rate = $this->model->getPoint($user, $object, $objectId)) !== false) {
                if (VSSetting::s($object . '_allow_update_rate_point', 1)) {
                    $this->model->start();
                    $this->model->updatePoint($rate->getId(), $point);
                    $this->model->end();
                } else {
                    return array(
                        'status'  => false,
                        'message' => $this->lang->t('rate_error_point_duplicate', 'Bạn đã đánh giá đối tượng này rồi'),
                    );
                }
            } else {
                $data = array(
                    'user_id'     => $user->getId(),
                    'type'        => VSRateType::POINT,
                    'object_type' => $object,
                    'object_id'   => $objectId,
                );

                $this->model->start();
                $rateId = $this->model->add($data);
                $this->model->addPoint($rateId, $point);
                $this->model->end();
            }

            $average = $this->model->getPointAverage($object, $objectId);
            $total   = $this->model->countRatedPoint($object, $objectId);

            return array(
                'message' => sprintf($this->lang->t('rate_point', '%s điểm/%d người đánh giá'), $average, $total),
                'average' => $average,
                'total'   => $total,
            );
        });
    }
}
