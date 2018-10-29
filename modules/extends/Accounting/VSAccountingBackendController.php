<?php
/**
 * Class VSAccountingBackendController
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Accounting 1.0
 */

require_once __DIR__ . DS . 'Exception' . DS . 'VSAccountingException' . PHP_EXT;
require_once __DIR__ . DS . 'Exception' . DS . 'VSAccountingTransactionException' . PHP_EXT;

class VSAccountingBackendController extends VSControllerERP
{
    private static $__instance = null;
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

    public function __construct()
    {
        parent::__construct();
        $this->model            = VSModel::load($this);
        $this->modelTransaction = VSModel::load($this->model, 'Transaction/');
        $this->modelCategory    = VSModel::load($this->model, 'Transaction/TransactionCategory');
    }

    public function lock()
    {
        $accountingId = $this->request->vs(2);

        try {
            $accounting = null;
            $subText    = $this->lang->t('accounting_all_account', 'Tất cả sổ quỹ');
            if (!empty($accountingId)) {
                $accounting = $this->model->getItem($accountingId);
                $subText    = $this->lang->t('accounting_title', 'Sổ quỹ') . ' ' . $accounting->getTitle();
            }

            $this->modelTransaction->start();
            $this->modelTransaction->lock($accounting);
            $this->modelTransaction->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('accounting_lock_success', 'Khoá dữ liệu cho <b>%s</b> thành công'),
                $subText
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('accounting/transaction/view/' . $accountingId);
    }

    public function editCategory()
    {
        $categoryId = $this->request->vs(2);

        try {
            $category   = $this->modelCategory->getItem($categoryId);
            $categories = $this->modelCategory->getAll();

            $this->view->render('Accounting/Category/main', array(
                'category'   => $category,
                'categories' => $categories,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('accounting/categories');
        }
    }

    public function postSaveCategory()
    {
        $category = $this->_checkRequestId($this->modelCategory);

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                if (false === $category) {
                    $parentId = empty($data['parent_id']) ? null : $data['parent_id'];
                    $this->modelCategory->appendChild($parentId, $data);
                    $message = $this->lang->t('accounting_category_add_success', 'Hạng mục thu/chi được thêm vào thành công');
                } else {
                    $this->modelCategory->edit($category->getId(), $data);
                    $message = $this->lang->t('accounting_category_edit_success', 'Hạng mục thu/chi được chỉnh sửa thành công');
                }

                VSAlert::setSuccess($message);
                VSRedirect::to('accounting/categories');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            $categories = $this->modelCategory->getAll();
            $category   = $this->modelCategory->parseEntity($data);
            $this->view->render('Accounting/Category/main', array(
                'category'   => $category,
                'categories' => $categories,
            ));
        }
    }

    public function categories()
    {
        try {
            $categories = $this->modelCategory->getAll();

            $this->view->render('Accounting/Category/main', array(
                'categories' => $categories,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('accounting');
        }
    }

    public function postCategories()
    {
        $accountingId    = $this->request->post('accounting_id');
        $transactionType = $this->request->post('transaction_type');
        $result          = array('status' => true, 'message' => '');

        try {
            $accounting = $this->model->getItem($accountingId);
            $categories = $this->modelCategory->getByAccounting($accounting, $transactionType);
            $cs         = array();
            foreach ($categories as $category) {
                $cs[] = array('id' => $category->getId(), 'title' => $category->getTitle());
            }

            $result['categories'] = $cs;
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    /**
     * Suggest category.
     */
    public function suggestCategories()
    {
        $keyword         = $this->request->get('keyword');
        $page            = $this->request->get('page');
        $accountingId    = $this->request->vs(2);
        $transactionType = $this->request->vs(3);

        if (strlen($keyword) < 3) {
            return VSJson::response(array());
        }

        $categories = $this->modelCategory->suggest($keyword);
        $result     = array();

        foreach ($categories as $category) {
            $a['id']   = $category->getId();
            $a['text'] = $category->getTitle();

            $result[] = $a;
        }

        VSJson::response($result);
    }

    /**
     * Process submit delete category.
     */
    public function postDeleteCategory()
    {
        $categoryId    = $this->request->post('category_id');
        $destinationId = $this->request->post('destination');

        try {
            $this->model->start();
            if ($categoryId == $destinationId) {
                throw new VSException(
                    'Hạng mục mà bạn muốn xoá và hạng mục mà bạn chuyển giao dịch đến trùng nhau',
                    'accounting_category_delete_same_category'
                );
            }

            $category    = $this->modelCategory->getItem($categoryId);
            $destination = $this->modelCategory->getItem($destinationId);

            $this->modelCategory->doDelete($category, $destination);
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('accounting_delete_category_success', 'Xoá hạng mục #%d %s thành công'),
                $category->getId(), $category->getTitle()
            ));

            VSAlert::setInfo(VSString::format(
                $this->lang->t('accounting_delete_category_info', 'Các giao dịch thuộc hạng mục %s đã được chuyển đến %s'),
                $category->getTitle(), $destination->getTitle()
            ));

            VSRedirect::to('accounting/categories');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('accounting/deletecategory/' . $categoryId);
        }
    }

    /**
     * Remove category process
     */
    public function deleteCategory()
    {
        $categoryId = $this->request->vs(2);

        try {
            $categories = $this->modelCategory->getAll();

            if (!isset($categories[$categoryId])) {
                throw new VSException(
                    'Hạng mục mà bạn muốn xoá không tồn tại',
                    'accounting_category_delete_not_exist'
                );
            }

            $category = $categories[$categoryId];
            if (!$category->isLeaf()) {
                throw new VSException(
                    'Không thể xoá hạng mục có chứa hạng mục con',
                    'accounting_category_delete_not_leaf'
                );
            }

            $this->view->render('Accounting/Category/remove', array(
                'category'   => $category,
                'categories' => $categories,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('accounting/categories');
        }
    }

    private function __postViewTransactions()
    {
        $accountingId = $this->request->vs(3);
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to('accounting/transaction/view/' . $accountingId . '&' . $paramsString);
    }

    /**
     * View accounting transaction and statistic.
     */
    private function __viewTransactions()
    {
        $accountingId = $this->request->vs(3);
        $filters      = $this->request->get();

        try {
            $dateRange = $this->getDateRange();

            $dataEvent = VSEvent::trigger('admin/accounting/list');
            $filters   = array();
            foreach ($dataEvent as $data) {
                $filters = VSArray::merge($data, $filters);
            }

            $accountings = $this->model->getAll($filters);
            $accounting  = null;
            if (!empty($accountingId)) {
                $accounting = $accountings[$accountingId];
            }

            // Get transaction in date range
            if (null === $accounting) {
                $transactions = $this->modelTransaction->getAll();
            } else {
                $transactions = $this->modelTransaction->getByAccounting($accounting, $dateRange, $filters);
            }

            // Categories
            $categories      = array();
            $transactionType = null;
            if (!empty($filters['transaction_type'])) {
                $transactionType = $filters['transaction_type'];
            }

            if (null !== $accounting) {
                $categories = $this->modelCategory->getByAccounting($accounting, $transactionType);
            }

            $this->view->render('Accounting/Transaction/view', array(
                'accountings'  => $accountings,
                'accounting'   => $accounting,
                'transactions' => $transactions,
                'dateRange'    => $dateRange,
                'categories'   => $categories,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('accounting');
        }
    }

    /**
     * Get accounting account. If not redirect to index.
     * @param  integer $accountingId
     * @return VSAccountingEntity
     */
    private function __getAccounting($accountingId = 0)
    {
        try {
            return $this->model->getItem($accountingId);
        } catch (VSAccountingException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('accounting');
        }
    }

    private function __saveTransaction()
    {
        $transactionId = $this->request->vs(3);

        $accountingId = $this->request->post('accounting_id');
        $accounting   = $this->__getAccounting($accountingId);

        $data = $this->validate->run($this->request->post(), array(
            'amount'      => 'required',
            'category'    => 'required',
            'description' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->model->start();
                if (empty($transactionId)) {
                    $transaction = $this->model->addTransaction($accounting, $data);
                    $this->model->end();

                    $message = VSString::format(
                        $this->lang->t('accounting_add_transaction_success', 'Thêm giao dịch %s (#%d) vào tài khoản %s (#%d) thành công'),
                        $transaction->category()->getTitle(), $transaction->getId(), $accounting->getTitle(), $accounting->getId()
                    );

                    // Set success message
                    VSAlert::setSuccess($message);
                    VSRedirect::to('accounting/transaction/create/' . $data['accounting_id']);
                } else {
                    $transaction = $this->model->editTransaction($accounting, $transactionId, $data);
                    $this->model->end();

                    $message = VSString::format(
                        $this->lang->t('accounting_edit_transaction_success', 'Giao dịch %s (#%d) được chỉnh sửa thành công'),
                        $transaction->category()->getTitle(), $transaction->getId()
                    );

                    VSAlert::setSuccess($message);
                    // Redirect to list of view transaction of accounting account
                    VSRedirect::to('accounting/transaction/view/' . $transaction->getAccountingId());
                }
            }
            // Accounting exception
             catch (VSAccountingException $e) {
                VSAlert::setError($e->message());
                VSRedirect::to('accounting');
            } catch (VSAccountingTransactionException $e) {
                VSAlert::setError($e->message());
                VSRedirect::to('accounting');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $this->view->render('accounting/Transaction/form', array(
                'accounting'  => $accounting,
                'transaction' => $this->modelTransaction->parseInput($this->request->post()),
            ));
        }
    }

    /**
     * Process to add new transaction to an accounting account.
     */
    public function postTransaction()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'save':
                $this->__saveTransaction();
                break;
            case 'view':
                $this->__postViewTransactions();
                break;
        }
    }

    private function __editTransaction()
    {
        $transactionId = $this->request->vs(3);

        try {
            $transaction = $this->modelTransaction->getItem($transactionId);
            $accounting  = $this->model->getItem($transaction->getAccountingId());

            $this->view->render('accounting/Transaction/form', array(
                'accounting'  => $accounting,
                'transaction' => $transaction,
            ));
        } catch (VSAccountingException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('accounting');
        } catch (VSAccountingTransactionException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('accounting');
        }
    }

    private function __createTransaction()
    {
        $accountingId = $this->request->vs(3);

        try {
            $accounting = $this->model->getItem($accountingId);
            $this->view->render('accounting/Transaction/form', array(
                'accounting' => $accounting,
            ));
        } catch (VSAccountingException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('accounting');
        }
    }

    private function __deleteTransaction()
    {
        $transactionId = $this->request->vs(3);

        try {
            $this->model->start();

            $transaction = $this->modelTransaction->getItem($transactionId);
            $accounting  = $this->__getAccounting($transaction->getAccountingId());
            $this->model->removeTransaction($accounting, $transactionId);

            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('accounting_transaction_delete_success', 'Giao dịch %s (#%d) đã bị xoá khỏi hệ thống'),
                $transaction->category()->getTitle() . ': ' . $transaction->getDescription(), $transaction->getId()
            ));
        } catch (VSAccountingTransactionException $e) {
            VSRedirect::to('accounting');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('accounting/transaction/view/' . $transaction->getAccountingId());
    }

    public function transaction()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'create':
                $this->__createTransaction();
                break;
            case 'edit':
                $this->__editTransaction();
                break;
            case 'view':
                $this->__viewTransactions();
                break;
            case 'delete':
                $this->__deleteTransaction();
                break;
        }
    }

    public function index()
    {
        $dataEvent = VSEvent::trigger('admin/accounting/list');
        $filters   = array();
        foreach ($dataEvent as $data) {
            $filters = VSArray::merge($data, $filters);
        }

        $accountings = $this->model->getAll($filters);
        $this->view->make(array(
            'accountings' => $accountings,
        ));
    }

    public function create()
    {
        $modelCurrency = VSModel::load('Currency');
        $currencies    = $modelCurrency->getAll();

        $this->view->render('Accounting/form', [
            'currencies' => $currencies,
        ]);
    }

    public function edit()
    {
        $accountingId = $this->request->vs(2);

        try {
            $accounting = $this->model->getItem($accountingId);
            $this->view->render('Accounting/form', array(
                'accounting' => $accounting,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('accounting');
        }
    }
    // public function postSave(){
    //     $pos = $this->_checkRequestId();
    //
    //     $data = $this->request->post();
    //
    //     $postData = $this->validate->run($data, array(
    //         'name' => 'required',
    //     ), false);
    //
    //     $errors = $this->validate->getErrors($this);
    //
    //     if(empty($errors)) {
    //         try {
    //             if(false === $pos) {
    //                 $posId = $this->model->add($data);
    //                 $msg = $this->lang->t('pos_add_success', "Thêm cửa hàng mới thành công!");
    //             }
    //             else {
    //                 $this->model->edit($pos->getId(), $data);
    //                 $msg = sprintf(
    //                     $this->lang->t('pos_edit_success', "Chỉnh sửa cửa hàng %s (#%d) thành công!"),
    //                     $pos->getName(), $pos->getId()
    //                 );
    //             }
    //
    //             VSAlert::setSuccess($msg);
    //             VSRedirect::to('pos');
    //         }
    //         catch(VSException $e) {
    //             $errors[] = $e->message();
    //         }
    //     }
    //
    //     if(!empty($errors)) {
    //         $groups = $this->__getGroups();
    //         VSAlert::setError($errors);
    //         $this->view->render('pos/form', array(
    //             'pos'      => $this->model->parseEntity($data),
    //             'groups'     => $groups
    //         ));
    //     }
    // }
}
