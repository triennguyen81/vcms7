<?php
/**
 * Class VSStock
 * Library class for stock.
 * @category Module
 * @package Stock
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2020 VCMS Team
 * @version 1.0
 * @since VCMS 7.5.4
 */

class VSStock
{
    public static function crawlStockGeneralInfo(VSStockCodeEntity $code) {
        // Crawl volume
        $url = 'https://finance.vietstock.vn/'.$code->getCode().'/ho-so-doanh-nghiep.htm';
        $rawData = VSRequest::doGet($url);
        $domHTML = VSHTML::domLoad($rawData->body);
        // ddd($domHTML);
        // ddd($domHTML->find('p.i-b')[0]->getChildren()[2]->find('.pull-right')[3]->text());
        $currentPrice = VSString::replace($domHTML->getElementsByClass('price')->text(),',');
        $currentStock = VSString::replace($domHTML->find('p.i-b')[0]->getChildren()[2]->find('.pull-right')[3]->text(),',');

        return new class($currentPrice, $currentStock) {
            private $__currentPrice;
            private $__currentStock;

            public function getCurrentPrice() {
                return $this->__currentPrice;
            }

            public function getCurrentStock() {
                return $this->__currentStock;
            }

            public function __construct($currentPrice, $currentStock) {
                $this->__currentPrice = $currentPrice;
                $this->__currentStock = $currentStock;
            }
        };
    }

    public static function getRatioFunctions()
    {
        return [
            'cost_management' => 'getCostManagementRatio,percent',
            'cost_management_growth' => 'getCostManagementGrowthRatio,percent',
            'cost_management_growth3' => 'getCostManagementGrowth3Ratio,percent',
            'revenue_growth_previous' => 'getRevenueGrowthPreviousRatio,percent',
            'revenue_growth_previous3' => 'getRevenueGrowthPrevious3Ratio,percent',
            'lng_vcsh' => 'getLngVcshRatio,percent',
            'lng_vcsh_growth' => 'getLngVcshGrowthRatio,percent',
            'lng_vcsh_growth3' => 'getLngVcshGrowth3Ratio,percent',
            'gross_profit' => 'getGrossProfitRatio,percent',
            'gross_profit_growth' => 'getGrossProfitGrowthRatio,percent',
            'gross_profit_growth3' => 'getGrossProfitGrowth3Ratio,percent',
            'operating_profit' => 'getOperatingProfitRatio,percent',
            'operating_profit_growth' => 'getOperatingProfitGrowthRatio,percent',
            'operating_profit_growth3' => 'getOperatingProfitGrowth3Ratio,percent',
            'net_profit' => 'getNetProfitRatio,percent',
            'tax' => 'getTaxRatio,percent',
            'interest_coverage' => 'getInterestCoverageRatio,number',
            'sga' => 'getSGARatio,percent',
            'rd' => 'getRDRatio,percent',
            'dep_amort' => 'getDARatio,percent',
            'unusual_expense' => 'getUnusualExpenseRatio,percent',
            'other' => 'getOtherOperatingExpenseRatio,percent',
            'interest' => 'getInterestRatio,percent',
            'extraordinary_items' => 'getExtraordinaryItems,percent',
            'quick' => 'getQuickRatio,number',
            'quick_growth' => 'getQuickGrowthRatio,number',
            'quick_growth3' => 'getQuickGrowth3Ratio,number',
            'current' => 'getCurrentRatio,number',
            'total_asset_turnover' => 'getTotalAssetTurnoverRatio,number',
            'net_asset_turnover' => 'getNetAssetTurnoverRatio,number',
            'inventory_turnover' => 'getInventoryTurnoverRatio,number',
            'inventory_turnover_growth' => 'getInventoryTurnoverGrowthRatio,number',
            'inventory_turnover_growth3' => 'getInventoryTurnoverGrowth3Ratio,number',
            'inventory_days' => 'getInventoryDaysRatio,number',
            'accounts_receivable' => 'getAccountsReceivableRatio,number',
            'accounts_receivable_growth' => 'getAccountsReceivableGrowthRatio,number',
            'accounts_receivable_growth3' => 'getAccountsReceivableGrowth3Ratio,number',
            'accounts_receivable_days' => 'getAccountsReceivableDaysRatio,number',
            'accounts_payable' => 'getAccountsPayableRatio,number',
            'accounts_payable_days' => 'getAccountsPayableDaysRatio,number',
            'ppe_turnover' => 'getPPETurnoverRatio,number',
            'working_capital_turnover' => 'getWorkingCapitalTurnoverRatio,number',
            'cash_turnover' => 'getCashTurnoverRatio,number',
            'debt_to_equity' => 'getDebtEquityRatio,percent',
            'debt_to_capital' => 'getDebtCapitalRatio,percent',
            'deb_to_tangible_net_worth' => 'getDebtTangibleNetWorthRatio,percent',
            'total_liabilities_to_equity' => 'getTotalLiabilitiesEquityRatio,percent',
            'total_assets_to_equity' => 'getTotalAssetsEquityRatio,percent',
            'debt_to_ebitda' => 'getDebtEbitdaRatio,number',
            'capital_structure_impact' => 'getCapitalStructureImpactRatio,percent',
            'acid_test' => 'getAcidTestRatio,number',
            'return_on_equity' => 'getReturnEquityRatio,percent',
            'return_on_equity_growth' => 'getReturnEquityGrowthRatio,percent',
            'return_on_equity_growth3' => 'getReturnEquityGrowth3Ratio,percent',
            'return_on_assets' => 'getReturnAssetsRatio,percent',
            'return_on_assets_growth' => 'getReturnAssetsGrowthRatio,percent',
            'return_on_assets_growth3' => 'getReturnAssetsGrowth3Ratio,percent',
        ];
    }

    public static function getRatioFields()
    {
        return [
            'Income Statement',
            'cost_management' => 'Cost Management',
            'cost_management_growth' => 'Cost Management Growth from Previous Period',
            'cost_management_growth3' => 'Cost Management Growth by 4 years',
            'revenue_growth_previous' => 'Revenue Growth from Previous Period',
            'revenue_growth_previous3' => 'Avg. Revenue Growth by 4 years',
            'lng_vcsh' => 'LNG/VCSH',
            'lng_vcsh_growth' => 'LNG/VCSH Growth from Previous Period',
            'lng_vcsh_growth3' => 'LNG/VCSH Growth by 4 years',
            'gross_profit' => 'Gross Profit Ratio',
            'gross_profit_growth' => 'Gross Profit Ratio Growth',
            'gross_profit_growth3' => 'Gross Profit Ratio Growth by 4 years',
            'operating_profit' => 'Operating Profit Ratio',
            'operating_profit_growth' => 'Operating Profit Ratio Growth',
            'operating_profit_growth3' => 'Operating Profit Ratio Growth by 4 years',
            'net_profit' => 'Net Profit Ratio',
            'tax' => 'Tax Ratio',
            'interest_coverage' => 'Interest Coverage Ratio',
            'sga' => 'SG & A',
            'rd' => 'R & D',
            'dep_amort' => 'Dep. & Amort.',
            'unusual_expense' => 'Unusual Expenses',
            'other' => 'Other',
            'interest' => 'Interest',
            'extraordinary_items' => 'Extraordinary Items',
            'Balance Sheet',
            'quick' => 'Quick Ratio',
            'quick_growth' => 'Quick Ratio Growth',
            'quick_growth3' => 'Quick Ratio Growth by 4 years',
            'current' => 'Current Ratio',
            'total_asset_turnover' => 'Total Asset Turnover Ratio',
            'net_asset_turnover' => 'Net Asset Turnover Ratio',
            'Efficiency',
            'inventory_turnover' => 'Inventory Turnover Ratio',
            'inventory_turnover_growth' => 'Inventory Turnover Ratio Growth',
            'inventory_turnover_growth3' => 'Inventory Turnover Ratio by 4 years',
            'inventory_days' => 'Inventory Days',
            'accounts_receivable' => 'Accounts Receivable Ratio',
            'accounts_receivable_growth' => 'Accounts Receivable Ratio Growth',
            'accounts_receivable_growth3' => 'Accounts Receivable Ratio Growth by 4 years',
            'accounts_receivable_days' => 'Accounts Receivable Days',
            'accounts_payable' => 'Accounts Payable Ratio',
            'accounts_payable_days' => 'Accounts Payable Days',
            'ppe_turnover' => 'PP&E Turnover Ratio',
            'working_capital_turnover' => 'Working Capital Turnover',
            'cash_turnover' => 'Cash Turnover',
            'Leverage & Solvency',
            'debt_to_equity' => 'Debt to Equity',
            'debt_to_capital' => 'Debt to Capital',
            'deb_to_tangible_net_worth' => 'Debt to Tangible Net Worth',
            'total_liabilities_to_equity' => 'Total Liabilities to Equity',
            'total_assets_to_equity' => 'Total Assets to Equity',
            'debt_to_ebitda' => 'Debt to EBITDA',
            'capital_structure_impact' => 'Capital Structure Impact',
            'acid_test' => 'Acid Test',
            'Rates of Return',
            'return_on_equity' => 'Return on Equity',
            'return_on_equity_growth' => 'Return on Equity Growth',
            'return_on_equity_growth3' => 'Return on Equity Growth by 4 years',
            'return_on_assets' => 'Return on Assets',
            'return_on_assets_growth' => 'Return on Assets Growth',
            'return_on_assets_growth3' => 'Return on Assets Growth by 4 years',
        ];
    }

    /**
     * Validate stock code if it is valid.
     *
     * @param string $code
     * @return string - Validated and filtered valid code.
     * @throws VSException
     */
    public static function validateCode($code = '')
    {
        // Just allow alphanumeric
        $code = VSString::alphaNumeric($code);

        $lang = VSLanguage::currentApp();
        // Empty after filtered?
        if (empty($code)) {
            throw new VSException(
                $lang->t('stock_code_empty', 'Mã chứng khoán rỗng hoặc không hợp lệ')
            );
        }

        if (VSString::length($code) != 3) {
            throw new VSException(
                $lang->t('stock_length_error', 'Hệ thống chỉ chấp nhận loại mã CK 3 ký tự')
            );
        }

        return $code;
    }

    public static function getCashFlowReportFields()
    {
        return [
            // OPERATING ACTIVITIES
            'operating_activities',
            'operating_profit', // Lợi nhuận/(lỗ) kế toán trước thuế
            'adjustment',
            'operating_depreciation', // Khấu hao tài sản cố định ("TSCĐ") và bất động sản đầu tư
            'operating_provision', // Các khoản dự phòngCác khoản dự phòng
            'operating_linked_investing', // Lãi/lỗ  đầu tư vào công ty liên kết
            'operating_foreign_exchange', // (Lãi)/lỗ chênh lệch tỷ giá hối đoái do đánh giá lại các khoản mục tiền tệ có gốc ngoại tệ
            'operating_investing', // (Lãi)/lỗ từ hoạt động đầu tư
            'operating_interest_expense', // Chi phí lãi vay
            'operating_other_adjustment', // Các khoản điều chỉnh khác
            'operating_income_interest', // Thu nhập từ lãi tiền gửi
            'operating_distribution', // Phân bổ lợi thế thương mại
            'operating_asset_liquidation', // Lãi/lỗ thanh lý tài sản cố định
            'operating_profit_before_change', // Lợi nhuận/(lỗ) từ hoạt động kinh doanh trước những thay đổi vốn lưu động
            'operating_receivable', // (Tăng)/giảm các khoản phải thu
            'operating_trading_security', // (Tăng)/giảm chứng khoán kinh doanh
            'operating_inventory', // (Tăng)/giảm hàng tồn kho
            'operating_payable', // Tăng/(giảm) các khoản phải trả [không kể lãi vay phải trả, thuế TNDN phải nộp]
            'operating_prepaid_expense', // (Tăng)/giảm chi phí trả trước
            // 'operating_trading_security', // Not found on cafef
            'operating_interest_paid', // Tiền lãi vay đã trả
            'operating_bit_paid', // Thuế TNDN đã nộp
            'operating_activity_receipt', // Tiền thu khác từ hoạt động kinh doanh
            'operating_activity_payment', // Tiền chi khác từ hoạt động kinh doanh
            'operating_other_st_assets', // Tăng tài sản ngắn hạn khác
            'operating_dif_foreign_exchange', // Chênh lệch tỷ giá trong giai đoạn đầu tư
            'operating_cashflow', // Lưu chuyển tiền thuần từ hoạt động kinh doanh
            // INVESTMENT
            'invest_cashflow', // LƯU CHUYỂN TIỀN TỪ HOẠT ĐỘNG ĐẦU TƯ
            'invest_purchase_fixed_lt_assets', // Tiền chi để mua sắm, xây dựng TSCĐ và các tài sản dài hạn khác
            'invest_disposal_fixed_lt_assets', // Tiền thu từ thanh lý, nhượng bán TSCĐ và tài sản dài hạn khác
            'invest_loan_granted', // Tiền chi cho vay, mua các công cụ nợ của đơn vị khác
            'invest_loan_collection', // Tiền thu hồi cho vay, bán lại các công cụ nợ của đơn vị khác
            'invest_investment', // Tiền chi đầu tư góp vốn vào đơn vị khác
            'invest_divestment', // Tiền thu hồi đầu tư góp vốn vào đơn vị khác
            'invest_receive_divindend', // Tiền thu lãi cho vay, cổ tức và lợi nhuận được chia
            'invest_building_facility', // Tiền đầu tư xây dựng nhà xưởng
            'invest_minor_shareholder_increased', // Tăng lợi ích cổ đông thiểu số khi hợp nhất công ty con
            'invest_minor_shareholder_deducted', // Loại trừ lợi ích của cổ đông thiểu số khi thanh lý công ty con
            'invest_subsidiaries_cash', // Tiền mặt tại công ty con mua trong năm
            'invest_subsidiaries_receive', // Tiền thu do nhượng bán các khoản đầu tư vào công ty con
            'invest_st_payment', // Tiền chi gửi ngắn hạn
            'invest_st_receipt', // Tiền thu lãi từ gửi ngắn hạn
            'invest_assets_others', // Tiền chi mua tài sản khác
            'invest_bank_decreased', // Giảm tiền gửi ngân hàng có kỳ hạn
            'invest_subsidiaries_buy_stock', // Tiền chi để mua thêm cổ phần của công ty con
            'invest_lt_fund_receipt', // Tiền thu từ các khoản ký gửi, ký quỹ dài hạn
            'invest_st_bank', // Tiền gửi ngắn hạn
            'invest_st_bank_withdraw', // Rút tiền gửi ngắn hạn
            'invest_project_funding_income', // Tiền thu từ chuyển quyền góp vốn vào dự án
            'invest_net_cashflow', // Lưu chuyển tiền thuần từ hoạt động đầu tư
            // FINANCING ACTIVITIES
            'finance_cashflow_title',
            'finance_share_issuance_receipt', // Tiền thu từ phát hành cổ phiếu, nhận vốn góp của chủ sở hữu
            'finance_share_return', // Tiền chi trả vốn góp cho các chủ sở hữu, mua lại cổ phiếu đã phát hành
            'finance_funding_venture', // Tiền thu từ nhận góp vốn liên doanh
            'finance_loan_receivable', // Tiền vay ngắn hạn, dài hạn nhận được
            'finance_borrowing_repayment', // Tiền chi trả nợ gốc vay
            'finance_principal_repayment', // Tiền chi trả nợ gốc thuê tài chính
            'finance_st_invest_payment', // Tiền chi cho đầu tư ngắn hạn
            'finance_dividend_paid', // Tiền cổ tức, lợi nhuận đã trả cho chủ sở hữu
            'finance_major_shareholder_paid', // Cổ tức, lợi nhuận đã trả cho cổ đông thiểu số
            'finance_major_shareholder_receive', // Nhận vốn góp của cổ đông thiểu số
            'finance_undistributed_paid', // Chi khác từ lợi nhuận chưa phân phối
            'finance_receive_bank_interest', // Tiền thu từ lãi tiền gửi
            'finance_cashflow', // Lưu chuyển tiền thuần từ hoạt động tài chính
            'net_cashflow', // Lưu chuyển tiền thuần trong [kỳ/năm]
            'beginning_cash_equivalent', // Tiền và tương đương tiền đầu [kỳ/năm]
            'foreign_exchange_effect', // Ảnh hưởng của thay đổi tỷ giá hối đoái quy đổi ngoại tệ
            'foreign_exchange_dif', // Chênh lệch tỷ giá chuyển đối báo cáo tài chính
            'end_cash_equivalent', // Tiền và tương đương tiền cuối [kỳ/năm]
        ];
    }

    public static function getBusinessReportFieldsAfter2014()
    {
        return [
            // INCOME STATEMENT
            'income_sale_revenue', // Revenue from sales of goods and rendering of services
            'income_deduction', // Less deductions
            'income_sale_revenue_net', // Net revenue from sales of goods and rendering of services
            'income_cost', // Cost of goods sold and services rendered
            'income_gross_profit', // Gross profit/(loss) from sales of goods and rendering of services
            'income_financial', // Financial income
            'income_expense', // Financial expenses
            'income_expense_interest', // - Including: Interest expense
            'income_joint_venture', // Profit/loss from joint venture
            'income_expense_selling', // Selling expenses
            'income_expense_general', // General and administration expenses
            'income_operating_profit', // Net operating profit/(loss)
            'income_other_income', // Other income
            'income_other_expense', // Other expenses
            'income_net_other', // Net other income/(expenses)
            'income_net_profit', // Net accounting profit/(loss) before tax
            'income_tax', // Business income tax (“BIT”) - current
            'income_deferred', // BIT - deferred
            'income_net_profit_after_tax', // Net profit/(loss) after tax
            'income_non_control_interest', // Non-Controlling Interests
            'income_holding_company', // Profit after tax from holding company
            'income_net_profit_per_share', // Net profit per share
            'income_dividend', // Dividends
            'income_deluted_earning_per_share', // Diluted earnings per share
        ];
    }

    public static function getBusinessReportFields()
    {
        return [
            // INCOME STATEMENT
            'income_sale_revenue', // Revenue from sales of goods and rendering of services
            'income_deduction', // Less deductions
            'income_sale_revenue_net', // Net revenue from sales of goods and rendering of services
            'income_cost', // Cost of goods sold and services rendered
            'income_gross_profit', // Gross profit/(loss) from sales of goods and rendering of services
            'income_financial', // Financial income
            'income_expense', // Financial expenses
            'income_expense_interest', // - Including: Interest expense
            'income_expense_selling', // Selling expenses
            'income_expense_general', // General and administration expenses
            'income_operating_profit', // Net operating profit/(loss)
            'income_other_income', // Other income
            'income_other_expense', // Other expenses
            'income_net_other', // Net other income/(expenses)
            'income_joint_venture',
            'income_net_profit', // Net accounting profit/(loss) before tax
            'income_tax', // Business income tax (“BIT”) - current
            'income_deferred', // BIT - deferred
            'income_net_profit_after_tax', // Net profit/(loss) after tax
            'income_non_control_interest', // Non-Controlling Interests
            'income_holding_company', // Profit after tax from holding company
            'income_net_profit_per_share', // Net profit per share
            'income_dividend', // Dividends
            'income_deluted_earning_per_share', // Diluted earnings per share
        ];
    }

    public static function getFinancialReportFieldsAfter2014()
    {
        return [
            /**
             * ASSETS
             */
            // SHORT TERM ASSETS
            'asset_st', // Asset
            // Cash and cash equivalents
            'asset_st_cash_and_equivalent',
            'asset_st_cash', // Cash
            'asset_st_equivalent', // Cash equivalents
            // Short-term investments
            'asset_st_invest',
            'asset_st_invest_trading', // >= 2015, Trading securities
            'asset_st_invest_trading_provision', // >= 2015, Provision for diminution in value of trading securities
            'asset_st_invest_held', // >= 2015, Investment held to maturity, this field is missing in excel
            // Short-term receivables
            'asset_st_receivable',
            'asset_st_trade', // Short-term trade accounts receivable
            'asset_st_prepayment', // Short-term prepayments to suppliers
            'asset_st_intercompany', // Short-term intercompany receivables
            'asset_st_construction', // Construction contract-in-progress receivables
            'asset_st_lending', // >= 2015, Short-term lendings
            'asset_st_other', // Other short-term receivables
            'asset_st_provision', // Provision for doubtful debts - short-term
            'asset_st_shortage', // >= 2015, Shortage of assets awaiting resolution
            // Inventory
            'asset_st_inventory_total',
            'asset_st_inventory', // Inventories
            'asset_st_inventory_provision', // Provision for decline in value of inventories
            // Other shorterm asset
            'asset_st_other_total',
            'asset_st_other_prepaid', // Short-term prepaid expenses
            'asset_st_other_reclaimed_vat', // VAT to be reclaimed
            'asset_st_other_tax', // Tax and other receivables from the State
            'asset_st_other_gov_bond', // Government bonds under repurchase agreements
            'asset_st_other_other', // Other current assets
            // LONG TERM ASSETS
            'asset_lt',
            // Long-term receivables
            'asset_lt_receivable',
            'asset_lt_trade', // Long-term trade accounts receivable
            'asset_lt_prepayment', // >= 2015, Long-term prepayments to suppliers
            'asset_lt_dependent_unit', // Capital provided to dependent units
            'asset_lt_intercompany', // Long-term intercompany receivables
            'asset_lt_lending', // >= 2015, Long-term lendings
            'asset_lt_receivable_other', // Other long-term receivables
            'asset_lt_provision', // Provision for doubtful debts - long-term
            // Fixed assets
            'asset_lt_fixed',
            'asset_lt_fixed_tangible', // Tangible fixed assets
            'asset_lt_fixed_tangible_cost', // Historical cost
            'asset_lt_fixed_tangible_depreciation', // Accumulated depreciation
            'asset_lt_fixed_f_lease', // Finance lease fixed assets
            'asset_lt_fixed_f_lease_cost', // Historical cost
            'asset_lt_fixed_f_lease_depreciation', // Accumulated depreciation
            'asset_lt_fixed_intangible', // Tangible fixed assets
            'asset_lt_fixed_intangible_cost', // Historical cost
            'asset_lt_fixed_intangible_depreciation', // Accumulated depreciation
            // Investment properties
            'asset_lt_property',
            'asset_lt_property_cost', // Historical cost
            'asset_lt_property_depreciation', // Accumulated depreciation
            // Long-term assets in progress
            'asset_lt_ip',
            'asset_lt_ip_work', // Long-term work in progress
            'asset_lt_ip_construction', // <= 2015, this above asset_lt_advantage, Construction in progress
            // Long-term investments
            'asset_lt_investment',
            'asset_lt_investment_subsidiaries', // Investments in subsidiaries
            'asset_lt_investment_associates', // Investments in associates and joint ventures
            'asset_lt_investment_other', // Investments in other entities
            'asset_lt_investment_provision', // Provision for long-term investments
            'asset_lt_investment_held', // >= 2015, Investments held-to-maturity
            // Other long-term assets
            'asset_lt_other',
            'asset_lt_other_prepaid', // Long-term prepaid expenses
            'asset_lt_other_deferred_tax', // Deferred income tax assets
            'asset_lt_other_equipment', // Long-term spare equipment parts, supplies and parts equipment
            'asset_lt_other_other', // Other long-term assets
            'asset_lt_other_funding', // This just for shifting row
            'asset_lt_advantage',
            // TOTAL ASSETS
            'asset_total',
            // LIABILITIES
            'liability',
            // Short-term liabilities
            'liability_st',
            'liability_st_trade_account', // Short-term trade accounts payable
            'liability_st_from_customer', // Short-term advances from customers
            'liability_st_tax_other', // Tax and other payables to the State
            'liability_st_employee', // Payables to employees
            'liability_st_expense', // Short-term accrued expenses
            'liability_st_intercompany', // Short-term intercompany payables
            'liability_st_construction', // Construction contract-in-progress payables
            'liability_st_unearned', // Short-term unearned revenue
            'liability_st_other', // <= 2015, this one above liability_st_unearned, Other short-term payables
            'liability_st_borrow', // <= 2015, this one below liability_st, Short-term borrowings and finance lease liabilities
            'liability_st_provision', // Provision for short-term liabilities
            'liability_st_bonus', // Bonus and welfare fund
            'liability_st_stable', // Price stabilisation fund
            'liability_st_govbond', // Government bonds under repurchase agreements
            // Long-term liabilities
            'liability_lt',
            'liability_lt_trade_account', // Long-term trade accounts payable
            'liability_lt_from_customer', // Long-term advances from customers
            'liability_lt_expense', // Long-term accrued expenses
            'liability_lt_contribution', // Intercompany payables on capital contributions
            'liability_lt_intercompany', // Long-term intercompany payables
            'liability_lt_unearned', // Long-term unearned revenue
            'liability_lt_other', // Other long-term payables
            'liability_lt_borrow', // Long-term borrowings and finance lease liabilities
            'liability_lt_bond', // Convertible bonds
            // 'liability_lt_share', // Preference shares
            'liability_lt_deferred_tax', // Deferred income tax liabilities
            'liability_lt_provision', // Provision for long-term liabilities
            'liability_lt_dev_fund', // Fund for scientific and technological development
            // OWNER'S EQUITY
            'owner',
            // Capital and reserves
            'owner_reserve',
            'owner_capital', // Owners’ capital
            'owner_capital_ordinary', // >= 2015, - Ordinary shares with voting rights
            'owner_capital_preference', // >= 2015, - Preference shares
            'owner_capital_preference1', // Just for shifting
            'owner_share_premium', // Share premium
            'owner_share_bond', // >= 2015, Share conversion options on convertible bonds
            'owner_other', // Owners’ other capital
            'owner_share_treasury', // Treasury shares
            'owner_asset_revaluation', // Differences upon asset revaluation
            'owner_foreign_exchange', // Foreign exchange differences
            'owner_fund_dev', // Investment and development fund
            'owner_fund_assistance', // Enterprise reorganisation assistance fund
            'owner_fund_other', // Other funds
            'owner_earning', // Undistributed earnings/(Accumulated losses)
            'owner_earning_previous', // - Undistributed post-tax profits/ (Accumulated losses) of previous years
            'owner_earning_current', // - Post-tax profit/(post-tax loss) of current period/year
            'owner_capital_fund', // Capital expenditure fund
            'owner_uncontrol_shareholder', // Benefit of uncontrol shareholders
            'owner_subsidiary_consolidation', // Subsidiary consolidation
            'owner_other_source', // Budget sources and other funds
            'owner_budget', // Budget sources
            'owner_fixed_asset', // Funds used to form fixed assets
            'minor_shareholder_benefit', // Benefit of minor shareholders
            'total_resource', // TOTAL RESOURCES
        ];
    }

    public static function getFinancialReportFields()
    {
        return [
            /**
             * ASSETS
             */
            // SHORT TERM ASSETS
            'asset_st', // Asset
            // Cash and cash equivalents
            'asset_st_cash_and_equivalent',
            'asset_st_cash', // Cash
            'asset_st_equivalent', // Cash equivalents
            // Short-term investments
            'asset_st_invest',
            'asset_st_invest_investment',
            'asset_st_invest_provision',
            // Short-term receivables
            'asset_st_receivable',
            'asset_st_trade', // Short-term trade accounts receivable
            'asset_st_prepayment', // Short-term prepayments to suppliers
            'asset_st_intercompany', // Short-term intercompany receivables
            'asset_st_construction', // Construction contract-in-progress receivables
            'asset_st_other', // Other short-term receivables
            'asset_st_provision', // Provision for doubtful debts - short-term
            // Inventory
            'asset_st_inventory_total',
            'asset_st_inventory', // Inventories
            'asset_st_inventory_provision', // Provision for decline in value of inventories
            // Other shorterm asset
            'asset_st_other_total',
            'asset_st_other_prepaid', // Short-term prepaid expenses
            'asset_st_other_reclaimed_vat', // VAT to be reclaimed
            'asset_st_other_tax', // Tax and other receivables from the State
            'asset_st_other_gov_bond', // Government bonds under repurchase agreements
            'asset_st_other_other', // Other current assets
            // LONG TERM ASSETS
            'asset_lt',
            // Long-term receivables
            'asset_lt_receivable',
            'asset_lt_trade', // Long-term trade accounts receivable
            'asset_lt_dependent_unit', // Capital provided to dependent units
            'asset_lt_intercompany', // Long-term intercompany receivables
            'asset_lt_receivable_other', // Other long-term receivables
            'asset_lt_provision', // Provision for doubtful debts - long-term
            // Fixed assets
            'asset_lt_fixed',
            'asset_lt_fixed_tangible', // Tangible fixed assets
            'asset_lt_fixed_tangible_cost', // Historical cost
            'asset_lt_fixed_tangible_depreciation', // Accumulated depreciation
            'asset_lt_fixed_f_lease', // Finance lease fixed assets
            'asset_lt_fixed_f_lease_cost', // Historical cost
            'asset_lt_fixed_f_lease_depreciation', // Accumulated depreciation
            'asset_lt_fixed_intangible', // Tangible fixed assets
            'asset_lt_fixed_intangible_cost', // Historical cost
            'asset_lt_fixed_intangible_depreciation', // Accumulated depreciation
            'asset_lt_ip_construction', // Construction in progress
            'asset_lt_advantage', // Advantage
            // Investment properties
            'asset_lt_property',
            'asset_lt_property_cost', // Historical cost
            'asset_lt_property_depreciation', // Accumulated depreciation
            // Long-term investments
            'asset_lt_investment',
            'asset_lt_investment_subsidiaries', // Investments in subsidiaries
            'asset_lt_investment_associates', // Investments in associates and joint ventures
            'asset_lt_investment_other', // Investments in other entities
            'asset_lt_investment_provision', // Provision for long-term investments
            // Other long-term assets
            'asset_lt_other',
            'asset_lt_other_prepaid', // Long-term prepaid expenses
            'asset_lt_other_deferred_tax', // Deferred income tax assets
            'asset_lt_other_equipment', // Long-term spare equipment parts, supplies and parts equipment
            'asset_lt_other_other', // Other long-term assets
            // TOTAL ASSETS
            'asset_total',
            // LIABILITIES
            'liability',
            // Short-term liabilities
            'liability_st',
            'liability_st_borrow', // Short-term borrowings and finance lease liabilities
            'liability_st_trade_account', // Short-term trade accounts payable
            'liability_st_from_customer', // Short-term advances from customers
            'liability_st_tax_other', // Tax and other payables to the State
            'liability_st_employee', // Payables to employees
            'liability_st_expense', // Short-term accrued expenses
            'liability_st_intercompany', // Short-term intercompany payables
            'liability_st_construction', // Construction contract-in-progress payables
            'liability_st_other', // Other short-term payables
            'liability_st_provision', // Provision for short-term liabilities
            'liability_st_bonus', // Bonus and welfare fund
            'liability_st_govbond', // Government bonds under repurchase agreements
            'liability_st_unearned', // Short-term unearned revenue
            'liability_st_stable', // Price stabilisation fund

            // Long-term liabilities
            'liability_lt',
            'liability_lt_trade_account', // Long-term trade accounts payable
            'liability_lt_intercompany', // Long-term intercompany payables
            'liability_lt_other', // Other long-term payables
            'liability_lt_borrow', // Long-term borrowings and finance lease liabilities
            'liability_lt_deferred_tax', // Deferred income tax liabilities
            'liability_lt_jobloss_provision', // Job loss provision
            'liability_lt_provision', // Provision for long-term liabilities
            'liability_lt_unearned', // Long-term unearned revenue
            'liability_lt_dev_fund', // Fund for scientific and technological development

            // OWNER'S EQUITY
            'owner',
            // Capital and reserves
            'owner_reserve',
            'owner_capital', // Owners’ capital
            // 'owner_capital_ordinary', // - Ordinary shares with voting rights
            // 'owner_capital_preference', // - Preference shares
            'owner_share_premium', // Share premium
            // 'owner_share_bond', // Share conversion options on convertible bonds
            'owner_other', // Owners’ other capital
            'owner_share_treasury', // Treasury shares
            'owner_asset_revaluation', // Differences upon asset revaluation
            'owner_foreign_exchange', // Foreign exchange differences
            'owner_fund_dev', // Investment and development fund
            'owner_fund_provision', // Provision of finance
            'owner_fund_other', // Other funds
            'owner_earning', // Undistributed earnings/(Accumulated losses)
            'owner_capital_fund', // Capital expenditure fund
            'owner_fund_assistance', // Enterprise reorganisation assistance fund
            // 'owner_earning_previous', // - Undistributed post-tax profits/ (Accumulated losses) of previous years
            // 'owner_earning_current', // - Post-tax profit/(post-tax loss) of current period/year
            'owner_fund_reserved_capital', // <= 2014, has field but no value
            'owner_other_source', // Budget sources and other funds
            'owner_fund_bonus', // Budget sources
            'owner_budget', // Budget sources
            'owner_fixed_asset', // Funds used to form fixed assets
            'minor_shareholder_benefit', // Has field but no value
            'total_resource', // TOTAL RESOURCES
            // INCOME STATEMENT
            'income_sale_revenue', // Revenue from sales of goods and rendering of services
            'income_deduction', // Less deductions
            'income_sale_revenue_net', // Net revenue from sales of goods and rendering of services
            'income_cost', // Cost of goods sold and services rendered
            'income_gross_profit', // Gross profit/(loss) from sales of goods and rendering of services
            'income_financial', // Financial income
            'income_expense', // Financial expenses
            'income_expense_interest', // - Including: Interest expense
            'income_expense_selling', // Selling expenses
            'income_expense_general', // General and administration expenses
            'income_operating_profit', // Net operating profit/(loss)
            'income_other_income', // Other income
            'income_other_expense', // Other expenses
            'income_net_other', // Net other income/(expenses)
            'income_net_profit', // Net accounting profit/(loss) before tax
            'income_tax', // Business income tax (“BIT”) - current
            'income_deferred', // BIT - deferred
            'income_net_profit_after_tax', // Net profit/(loss) after tax
            'income_non_control_interest', // Non-Controlling Interests
            'income_holding_company', // Profit after tax from holding company
            'income_net_profit_per_share', // Net profit per share
            'income_deluted_earning_per_share', // Diluted earnings per share
            'income_dividend', // Dividends
        ];
    }
}

class VSStockFinancialReportingFormat
{
    const NORMAL = 0;
    const BANK = 1;
    const LIFE_INSURRANCE = 2;
    const NLIFE_INSURRANCE = 3;
    const SECURITY = 4;
}
