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

    public static function getBusinessReportFieldsAfter2014() {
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
            'income_joint_venture', // Profit/loss from joint venture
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

    public static function getBusinessReportFields() {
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

    public static function getFinancialReportFieldsAfter2014() {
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


class VSStockFinancialReportingFormat {
    const NORMAL = 0;
    const BANK = 1;
    const INSURRANCE = 2;
}