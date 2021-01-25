<?php
/**
 * Class VSStockInstall
 * @category Module
 * @package Stock
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4
 */
class VSStockInstall extends VSInstaller implements VSInstallerInterface
{
    private static $__instance = null;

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
        // These must be declared, the latest info of module
        $this->_setTitle('Stock');
        $this->_setDescription('Thị trường chứng khoán.');
        $this->_setClass($this);
        $this->_setVersion('1.1.4'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        $this->_setDependencies('Admin');
        // ->_setDependencies(['dep1','dep2']);

        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Stock', 'stock')->setIcon('line-chart');
        // Adding settings
        // Table schema
        // Note folders
        $this->_installerData->addVersion('1.0')
            ->addTable('stock_exchanges')->setPrimaryKey('id')->setSmallInt()->unsigned()
                ->addColumn('code')->setVarchar(32)->addComment('Mã sàn')
                ->addColumn('name')->setVarchar(32)->addComment('Tên sàn')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả')
                ->addCreatedAt()->addUpdatedAt()
            ->addTable('stock_codes')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('exchange_id')->setSmallInt()->unsigned()->addComment('Id sàn')
                ->addColumn('code')->setVarchar(3)->addComment('Mã CK')
                ->addColumn('name')->setVarchar(3)->addComment('Tên CK')
                ->addColumn('full_name')->setVarchar(3)->addComment('Tên đầy đủ')
                ->addColumn('description')->setVarchar(128)->addComment('Mô tả')
                ->addColumn('stock_no')->setVarchar(20)->addComment('Mã số')
                ->addColumn('client_name')->setVarchar(128)->addComment('Tên công ty')
                ->addColumn('client_name_en')->setVarchar(128)->addComment('Tên tiếng Anh')
                ->addIndex('code')
                ->addIndex('exchange_id')
                ->addForeignKey('exchange_id','id','stock_exchanges')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ->addVersion('1.1')
            ->addTable('stock_codes')
                ->addIndex(['client_name','client_name_en'],'stock_code_ft_search')->fullText()
        ->addVersion('1.1.1')
            ->addTable('stock_annual_reports')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('code_id')->setInt()->unsigned()->addComment('Mã CK')
                ->addColumn('year')->setSmallInt()->unsigned()->addComment('Năm')
                /**
                 * ASSETS
                 */ 
                // SHORT TERM ASSETS
                ->addColumn('asset_st')->setBigInt() // Asset
                // Cash and cash equivalents
                ->addColumn('asset_st_cash_and_equivalent')->setBigInt()
                ->addColumn('asset_st_cash')->setBigInt() // Cash
                ->addColumn('asset_st_equivalent')->setBigInt() // Cash equivalents
                // Short-term investments
                ->addColumn('asset_st_invest')->setBigInt()
                ->addColumn('asset_st_invest_investment')->setBigInt() // <= 2014
                ->addColumn('asset_st_invest_provision')->setBigInt() // <= 2014 Provision for diminution in value of trading securities
                ->addColumn('asset_st_invest_trading')->setBigInt() // >= 2015, Trading securities
                ->addColumn('asset_st_invest_trading_provision')->setBigInt() // >= 2015, Provision for diminution in value of trading securities
                ->addColumn('asset_st_invest_held')->setBigInt() // >= 2015, Investment held to maturity, this field is missing in excel
                // Short-term receivables
                ->addColumn('asset_st_receivable')->setBigInt()
                ->addColumn('asset_st_trade')->setBigInt() // Short-term trade accounts receivable
                ->addColumn('asset_st_prepayment')->setBigInt() // Short-term prepayments to suppliers
                ->addColumn('asset_st_intercompany')->setBigInt() // Short-term intercompany receivables
                ->addColumn('asset_st_construction')->setBigInt() // Construction contract-in-progress receivables
                ->addColumn('asset_st_lending')->setBigInt() // >= 2015, Short-term lendings
                ->addColumn('asset_st_other')->setBigInt() // Other short-term receivables
                ->addColumn('asset_st_provision')->setBigInt() // Provision for doubtful debts - short-term
                ->addColumn('asset_st_shortage')->setBigInt() // >= 2015, Shortage of assets awaiting resolution
                // Inventory
                ->addColumn('asset_st_inventory_total')->setBigInt()
                ->addColumn('asset_st_inventory')->setBigInt() // Inventories
                ->addColumn('asset_st_inventory_provision')->setBigInt() // Provision for decline in value of inventories
                // Other shorterm asset
                ->addColumn('asset_st_other_total')->setBigInt()
                ->addColumn('asset_st_other_prepaid')->setBigInt() // Short-term prepaid expenses
                ->addColumn('asset_st_other_reclaimed_vat')->setBigInt() // VAT to be reclaimed
                ->addColumn('asset_st_other_tax')->setBigInt() // Tax and other receivables from the State
                ->addColumn('asset_st_other_gov_bond')->setBigInt() // Government bonds under repurchase agreements
                ->addColumn('asset_st_other_other')->setBigInt() // Other current assets
                // LONG TERM ASSETS
                ->addColumn('asset_lt')->setBigInt()
                // Long-term receivables
                ->addColumn('asset_lt_receivable')->setBigInt()
                ->addColumn('asset_lt_trade')->setBigInt() // Long-term trade accounts receivable
                ->addColumn('asset_lt_prepayment')->setBigInt() // >= 2015, Long-term prepayments to suppliers
                ->addColumn('asset_lt_dependent_unit')->setBigInt() // Capital provided to dependent units
                ->addColumn('asset_lt_intercompany')->setBigInt() // Long-term intercompany receivables
                ->addColumn('asset_lt_lending')->setBigInt() // >= 2015, Long-term lendings
                ->addColumn('asset_lt_receivable_other')->setBigInt() // Other long-term receivables
                ->addColumn('asset_lt_provision')->setBigInt() // Provision for doubtful debts - long-term
                // Fixed assets
                ->addColumn('asset_lt_fixed')->setBigInt()
                ->addColumn('asset_lt_fixed_tangible')->setBigInt() // Tangible fixed assets
                ->addColumn('asset_lt_fixed_tangible_cost')->setBigInt() // Historical cost
                ->addColumn('asset_lt_fixed_tangible_depreciation')->setBigInt() // Accumulated depreciation
                ->addColumn('asset_lt_fixed_f_lease')->setBigInt() // Finance lease fixed assets
                ->addColumn('asset_lt_fixed_f_lease_cost')->setBigInt() // Historical cost
                ->addColumn('asset_lt_fixed_f_lease_depreciation')->setBigInt() // Accumulated depreciation
                ->addColumn('asset_lt_fixed_intangible')->setBigInt() // Tangible fixed assets
                ->addColumn('asset_lt_fixed_intangible_cost')->setBigInt() // Historical cost
                ->addColumn('asset_lt_fixed_intangible_depreciation')->setBigInt() // Accumulated depreciation
                // Advantages
                ->addColumn('asset_lt_advantage')->setBigInt() // <= 2014, from 2015 it's end of asset_lt_other
                // Investment properties
                ->addColumn('asset_lt_property')->setBigInt()
                ->addColumn('asset_lt_property_cost')->setBigInt() // Historical cost
                ->addColumn('asset_lt_property_depreciation')->setBigInt() // Accumulated depreciation 
                // Long-term assets in progress
                ->addColumn('asset_lt_ip')->setBigInt()
                ->addColumn('asset_lt_ip_work')->setBigInt() // Long-term work in progress
                ->addColumn('asset_lt_ip_construction')->setBigInt() // <= 2015, this above asset_lt_advantage, Construction in progress
                // Long-term investments
                ->addColumn('asset_lt_investment')->setBigInt()
                ->addColumn('asset_lt_investment_subsidiaries')->setBigInt() // Investments in subsidiaries
                ->addColumn('asset_lt_investment_associates')->setBigInt() // Investments in associates and joint ventures
                ->addColumn('asset_lt_investment_other')->setBigInt() // Investments in other entities
                ->addColumn('asset_lt_investment_provision')->setBigInt() // Provision for long-term investments
                ->addColumn('asset_lt_investment_held')->setBigInt() // >= 2015, Investments held-to-maturity
                // Other long-term assets
                ->addColumn('asset_lt_other')->setBigInt()
                ->addColumn('asset_lt_other_prepaid')->setBigInt() // Long-term prepaid expenses
                ->addColumn('asset_lt_other_deferred_tax')->setBigInt() // Deferred income tax assets
                ->addColumn('asset_lt_other_equipment')->setBigInt() // Long-term spare equipment parts, supplies and parts equipment
                ->addColumn('asset_lt_other_other')->setBigInt() // Other long-term assets
                // TOTAL ASSETS
                ->addColumn('asset_total')->setBigInt()
                // LIABILITIES
                ->addColumn('liability')->setBigInt()
                // Short-term liabilities
                ->addColumn('liability_st')->setBigInt()
                ->addColumn('liability_st_trade_account')->setBigInt() // Short-term trade accounts payable
                ->addColumn('liability_st_from_customer')->setBigInt() // Short-term advances from customers
                ->addColumn('liability_st_tax_other')->setBigInt() // Tax and other payables to the State 
                ->addColumn('liability_st_employee')->setBigInt() // Payables to employees
                ->addColumn('liability_st_expense')->setBigInt() // Short-term accrued expenses
                ->addColumn('liability_st_intercompany')->setBigInt() // Short-term intercompany payables
                ->addColumn('liability_st_construction')->setBigInt() // Construction contract-in-progress payables
                ->addColumn('liability_st_unearned')->setBigInt() // Short-term unearned revenue
                ->addColumn('liability_st_other')->setBigInt() // <= 2015, this one above liability_st_unearned, Other short-term payables
                ->addColumn('liability_st_borrow')->setBigInt() // <= 2015, this one below liability_st, Short-term borrowings and finance lease liabilities
                ->addColumn('liability_st_provision')->setBigInt() // Provision for short-term liabilities
                ->addColumn('liability_st_bonus')->setBigInt() // Bonus and welfare fund
                ->addColumn('liability_st_stable')->setBigInt() // Price stabilisation fund
                ->addColumn('liability_st_govbond')->setBigInt() // Government bonds under repurchase agreements
                // Long-term liabilities
                ->addColumn('liability_lt')->setBigInt()
                ->addColumn('liability_lt_trade_account')->setBigInt() // Long-term trade accounts payable
                ->addColumn('liability_lt_from_customer')->setBigInt() // Long-term advances from customers
                ->addColumn('liability_lt_expense')->setBigInt() // Long-term accrued expenses 
                ->addColumn('liability_lt_contribution')->setBigInt() // Intercompany payables on capital contributions
                ->addColumn('liability_lt_intercompany')->setBigInt() // Long-term intercompany payables
                ->addColumn('liability_lt_unearned')->setBigInt() // Long-term unearned revenue
                ->addColumn('liability_lt_other')->setBigInt() // Other long-term payables
                ->addColumn('liability_lt_borrow')->setBigInt() // Long-term borrowings and finance lease liabilities
                ->addColumn('liability_lt_bond')->setBigInt() // Convertible bonds
                ->addColumn('liability_lt_share')->setBigInt() // Preference shares
                ->addColumn('liability_lt_deferred_tax')->setBigInt() // Deferred income tax liabilities
                ->addColumn('liability_lt_jobloss_provision')->setBigInt() // <= 2014, Job loss provision
                ->addColumn('liability_lt_provision')->setBigInt() // Provision for long-term liabilities
                ->addColumn('liability_lt_dev_fund')->setBigInt() // Fund for scientific and technological development
                // OWNER'S EQUITY
                ->addColumn('owner')->setBigInt()
                // Capital and reserves
                ->addColumn('owner_reserve')->setBigInt()
                ->addColumn('owner_capital')->setBigInt() // Owners’ capital 
                ->addColumn('owner_capital_ordinary')->setBigInt() // >= 2015, - Ordinary shares with voting rights
                ->addColumn('owner_capital_preference')->setBigInt() // >= 2015, - Preference shares
                ->addColumn('owner_share_premium')->setBigInt() // Share premium
                ->addColumn('owner_share_bond')->setBigInt() // >= 2015, Share conversion options on convertible bonds
                ->addColumn('owner_other')->setBigInt() // Owners’ other capital
                ->addColumn('owner_share_treasury')->setBigInt() // Treasury shares
                ->addColumn('owner_asset_revaluation')->setBigInt() // Differences upon asset revaluation
                ->addColumn('owner_foreign_exchange')->setBigInt() // Foreign exchange differences
                ->addColumn('owner_fund_dev')->setBigInt() // Investment and development fund
                ->addColumn('owner_fund_provision')->setBigInt() // Financial provision
                ->addColumn('owner_fund_assistance')->setBigInt() // Enterprise reorganisation assistance fund
                ->addColumn('owner_fund_other')->setBigInt() // Other funds
                ->addColumn('owner_earning')->setBigInt() // Undistributed earnings/(Accumulated losses)
                ->addColumn('owner_earning_previous')->setBigInt() // - Undistributed post-tax profits/ (Accumulated losses) of previous years 
                ->addColumn('owner_earning_current')->setBigInt() // - Post-tax profit/(post-tax loss) of current period/year
                ->addColumn('owner_capital_fund')->setBigInt() // Capital expenditure fund
                ->addColumn('owner_uncontrol_shareholder')->setBigInt() // Benefit of uncontrol share holders
                ->addColumn('owner_subsidiary_consolidation')->setBigInt() // Subsidiary consolidation
                ->addColumn('owner_other_source')->setBigInt() // Budget sources and other funds
                ->addColumn('owner_fund_bonus')->setBigInt() // <= 2014, Fund for bonus and benefit
                ->addColumn('owner_budget')->setBigInt() // Budget sources
                ->addColumn('owner_fixed_asset')->setBigInt() // Funds used to form fixed assets
                ->addColumn('minor_shareholder_benefit')->setBigInt() // Benefit of minor shareholders 
                ->addColumn('total_resource')->setBigInt() // TOTAL RESOURCES
                // INCOME STATEMENT
                ->addColumn('income_sale_revenue')->setBigInt() // Revenue from sales of goods and rendering of services
                ->addColumn('income_deduction')->setBigInt() // Less deductions 
                ->addColumn('income_sale_revenue_net')->setBigInt() // Net revenue from sales of goods and rendering of services
                ->addColumn('income_cost')->setBigInt() // Cost of goods sold and services rendered 
                ->addColumn('income_gross_profit')->setBigInt() // Gross profit/(loss) from sales of goods and rendering of services
                ->addColumn('income_financial')->setBigInt() // Financial income
                ->addColumn('income_expense')->setBigInt() // Financial expenses
                ->addColumn('income_expense_interest')->setBigInt() // - Including: Interest expense
                ->addColumn('income_expense_selling')->setBigInt() // Selling expenses
                ->addColumn('income_expense_general')->setBigInt() // General and administration expenses
                ->addColumn('income_operating_profit')->setBigInt() // Net operating profit/(loss) 
                ->addColumn('income_other_income')->setBigInt() // Other income
                ->addColumn('income_other_expense')->setBigInt() // Other expenses
                ->addColumn('income_net_other')->setBigInt() // Net other income/(expenses)
                ->addColumn('income_net_profit')->setBigInt() // Net accounting profit/(loss) before tax
                ->addColumn('income_tax')->setBigInt() // Business income tax (“BIT”) - current
                ->addColumn('income_deferred')->setBigInt() // BIT - deferred
                ->addColumn('income_net_profit_after_tax')->setBigInt() // Net profit/(loss) after tax
                ->addColumn('income_non_control_interest')->setBigInt() // Non-Controlling Interests
                ->addColumn('income_holding_company')->setBigInt() // Profit after tax from holding company
                ->addColumn('income_net_profit_per_share')->setBigInt() // Net profit per share
                ->addColumn('income_deluted_earning_per_share')->setBigInt() // Diluted earnings per share
                ->addColumn('income_dividend')->setBigInt() // Dividends
                ->addIndex(['code_id','year'])->unique()
                ->addForeignKey('code_id','id','stock_codes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.1.2')
            ->addTable('stock_codes')
                ->addColumn('format')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0) // Specify if code is bank or not
                ->addIndex('format')
            ->addTable('stock_annual_reports')
                ->addColumn('income_joint_venture')->setBigInt() // Profit/loss from joint venture
        ->addVersion('1.1.3')
            ->addTable('stock_quarter_reports')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('code_id')->setInt()->unsigned()->addComment('Mã CK')
                ->addColumn('year')->setSmallInt(4)->unsigned()->addComment('Năm')
                ->addColumn('quarter')->setTinyInt(1)->unsigned()->addComment('Quý') // Ví dụ: 20201
                /**
                 * ASSETS
                 */ 
                // SHORT TERM ASSETS
                ->addColumn('asset_st')->setBigInt() // Asset
                // Cash and cash equivalents
                ->addColumn('asset_st_cash_and_equivalent')->setBigInt()
                ->addColumn('asset_st_cash')->setBigInt() // Cash
                ->addColumn('asset_st_equivalent')->setBigInt() // Cash equivalents
                // Short-term investments
                ->addColumn('asset_st_invest')->setBigInt()
                ->addColumn('asset_st_invest_investment')->setBigInt() // <= 2014
                ->addColumn('asset_st_invest_provision')->setBigInt() // <= 2014 Provision for diminution in value of trading securities
                ->addColumn('asset_st_invest_trading')->setBigInt() // >= 2015, Trading securities
                ->addColumn('asset_st_invest_trading_provision')->setBigInt() // >= 2015, Provision for diminution in value of trading securities
                ->addColumn('asset_st_invest_held')->setBigInt() // >= 2015, Investment held to maturity, this field is missing in excel
                // Short-term receivables
                ->addColumn('asset_st_receivable')->setBigInt()
                ->addColumn('asset_st_trade')->setBigInt() // Short-term trade accounts receivable
                ->addColumn('asset_st_prepayment')->setBigInt() // Short-term prepayments to suppliers
                ->addColumn('asset_st_intercompany')->setBigInt() // Short-term intercompany receivables
                ->addColumn('asset_st_construction')->setBigInt() // Construction contract-in-progress receivables
                ->addColumn('asset_st_lending')->setBigInt() // >= 2015, Short-term lendings
                ->addColumn('asset_st_other')->setBigInt() // Other short-term receivables
                ->addColumn('asset_st_provision')->setBigInt() // Provision for doubtful debts - short-term
                ->addColumn('asset_st_shortage')->setBigInt() // >= 2015, Shortage of assets awaiting resolution
                // Inventory
                ->addColumn('asset_st_inventory_total')->setBigInt()
                ->addColumn('asset_st_inventory')->setBigInt() // Inventories
                ->addColumn('asset_st_inventory_provision')->setBigInt() // Provision for decline in value of inventories
                // Other shorterm asset
                ->addColumn('asset_st_other_total')->setBigInt()
                ->addColumn('asset_st_other_prepaid')->setBigInt() // Short-term prepaid expenses
                ->addColumn('asset_st_other_reclaimed_vat')->setBigInt() // VAT to be reclaimed
                ->addColumn('asset_st_other_tax')->setBigInt() // Tax and other receivables from the State
                ->addColumn('asset_st_other_gov_bond')->setBigInt() // Government bonds under repurchase agreements
                ->addColumn('asset_st_other_other')->setBigInt() // Other current assets
                // LONG TERM ASSETS
                ->addColumn('asset_lt')->setBigInt()
                // Long-term receivables
                ->addColumn('asset_lt_receivable')->setBigInt()
                ->addColumn('asset_lt_trade')->setBigInt() // Long-term trade accounts receivable
                ->addColumn('asset_lt_prepayment')->setBigInt() // >= 2015, Long-term prepayments to suppliers
                ->addColumn('asset_lt_dependent_unit')->setBigInt() // Capital provided to dependent units
                ->addColumn('asset_lt_intercompany')->setBigInt() // Long-term intercompany receivables
                ->addColumn('asset_lt_lending')->setBigInt() // >= 2015, Long-term lendings
                ->addColumn('asset_lt_receivable_other')->setBigInt() // Other long-term receivables
                ->addColumn('asset_lt_provision')->setBigInt() // Provision for doubtful debts - long-term
                // Fixed assets
                ->addColumn('asset_lt_fixed')->setBigInt()
                ->addColumn('asset_lt_fixed_tangible')->setBigInt() // Tangible fixed assets
                ->addColumn('asset_lt_fixed_tangible_cost')->setBigInt() // Historical cost
                ->addColumn('asset_lt_fixed_tangible_depreciation')->setBigInt() // Accumulated depreciation
                ->addColumn('asset_lt_fixed_f_lease')->setBigInt() // Finance lease fixed assets
                ->addColumn('asset_lt_fixed_f_lease_cost')->setBigInt() // Historical cost
                ->addColumn('asset_lt_fixed_f_lease_depreciation')->setBigInt() // Accumulated depreciation
                ->addColumn('asset_lt_fixed_intangible')->setBigInt() // Tangible fixed assets
                ->addColumn('asset_lt_fixed_intangible_cost')->setBigInt() // Historical cost
                ->addColumn('asset_lt_fixed_intangible_depreciation')->setBigInt() // Accumulated depreciation
                // Advantages
                ->addColumn('asset_lt_advantage')->setBigInt() // <= 2014, from 2015 it's end of asset_lt_other
                // Investment properties
                ->addColumn('asset_lt_property')->setBigInt()
                ->addColumn('asset_lt_property_cost')->setBigInt() // Historical cost
                ->addColumn('asset_lt_property_depreciation')->setBigInt() // Accumulated depreciation 
                // Long-term assets in progress
                ->addColumn('asset_lt_ip')->setBigInt()
                ->addColumn('asset_lt_ip_work')->setBigInt() // Long-term work in progress
                ->addColumn('asset_lt_ip_construction')->setBigInt() // <= 2015, this above asset_lt_advantage, Construction in progress
                // Long-term investments
                ->addColumn('asset_lt_investment')->setBigInt()
                ->addColumn('asset_lt_investment_subsidiaries')->setBigInt() // Investments in subsidiaries
                ->addColumn('asset_lt_investment_associates')->setBigInt() // Investments in associates and joint ventures
                ->addColumn('asset_lt_investment_other')->setBigInt() // Investments in other entities
                ->addColumn('asset_lt_investment_provision')->setBigInt() // Provision for long-term investments
                ->addColumn('asset_lt_investment_held')->setBigInt() // >= 2015, Investments held-to-maturity
                // Other long-term assets
                ->addColumn('asset_lt_other')->setBigInt()
                ->addColumn('asset_lt_other_prepaid')->setBigInt() // Long-term prepaid expenses
                ->addColumn('asset_lt_other_deferred_tax')->setBigInt() // Deferred income tax assets
                ->addColumn('asset_lt_other_equipment')->setBigInt() // Long-term spare equipment parts, supplies and parts equipment
                ->addColumn('asset_lt_other_other')->setBigInt() // Other long-term assets
                // TOTAL ASSETS
                ->addColumn('asset_total')->setBigInt()
                // LIABILITIES
                ->addColumn('liability')->setBigInt()
                // Short-term liabilities
                ->addColumn('liability_st')->setBigInt()
                ->addColumn('liability_st_trade_account')->setBigInt() // Short-term trade accounts payable
                ->addColumn('liability_st_from_customer')->setBigInt() // Short-term advances from customers
                ->addColumn('liability_st_tax_other')->setBigInt() // Tax and other payables to the State 
                ->addColumn('liability_st_employee')->setBigInt() // Payables to employees
                ->addColumn('liability_st_expense')->setBigInt() // Short-term accrued expenses
                ->addColumn('liability_st_intercompany')->setBigInt() // Short-term intercompany payables
                ->addColumn('liability_st_construction')->setBigInt() // Construction contract-in-progress payables
                ->addColumn('liability_st_unearned')->setBigInt() // Short-term unearned revenue
                ->addColumn('liability_st_other')->setBigInt() // <= 2015, this one above liability_st_unearned, Other short-term payables
                ->addColumn('liability_st_borrow')->setBigInt() // <= 2015, this one below liability_st, Short-term borrowings and finance lease liabilities
                ->addColumn('liability_st_provision')->setBigInt() // Provision for short-term liabilities
                ->addColumn('liability_st_bonus')->setBigInt() // Bonus and welfare fund
                ->addColumn('liability_st_stable')->setBigInt() // Price stabilisation fund
                ->addColumn('liability_st_govbond')->setBigInt() // Government bonds under repurchase agreements
                // Long-term liabilities
                ->addColumn('liability_lt')->setBigInt()
                ->addColumn('liability_lt_trade_account')->setBigInt() // Long-term trade accounts payable
                ->addColumn('liability_lt_from_customer')->setBigInt() // Long-term advances from customers
                ->addColumn('liability_lt_expense')->setBigInt() // Long-term accrued expenses 
                ->addColumn('liability_lt_contribution')->setBigInt() // Intercompany payables on capital contributions
                ->addColumn('liability_lt_intercompany')->setBigInt() // Long-term intercompany payables
                ->addColumn('liability_lt_unearned')->setBigInt() // Long-term unearned revenue
                ->addColumn('liability_lt_other')->setBigInt() // Other long-term payables
                ->addColumn('liability_lt_borrow')->setBigInt() // Long-term borrowings and finance lease liabilities
                ->addColumn('liability_lt_bond')->setBigInt() // Convertible bonds
                ->addColumn('liability_lt_share')->setBigInt() // Preference shares
                ->addColumn('liability_lt_deferred_tax')->setBigInt() // Deferred income tax liabilities
                ->addColumn('liability_lt_jobloss_provision')->setBigInt() // <= 2014, Job loss provision
                ->addColumn('liability_lt_provision')->setBigInt() // Provision for long-term liabilities
                ->addColumn('liability_lt_dev_fund')->setBigInt() // Fund for scientific and technological development
                // OWNER'S EQUITY
                ->addColumn('owner')->setBigInt()
                // Capital and reserves
                ->addColumn('owner_reserve')->setBigInt()
                ->addColumn('owner_capital')->setBigInt() // Owners’ capital 
                ->addColumn('owner_capital_ordinary')->setBigInt() // >= 2015, - Ordinary shares with voting rights
                ->addColumn('owner_capital_preference')->setBigInt() // >= 2015, - Preference shares
                ->addColumn('owner_share_premium')->setBigInt() // Share premium
                ->addColumn('owner_share_bond')->setBigInt() // >= 2015, Share conversion options on convertible bonds
                ->addColumn('owner_other')->setBigInt() // Owners’ other capital
                ->addColumn('owner_share_treasury')->setBigInt() // Treasury shares
                ->addColumn('owner_asset_revaluation')->setBigInt() // Differences upon asset revaluation
                ->addColumn('owner_foreign_exchange')->setBigInt() // Foreign exchange differences
                ->addColumn('owner_fund_dev')->setBigInt() // Investment and development fund
                ->addColumn('owner_fund_provision')->setBigInt() // Financial provision
                ->addColumn('owner_fund_assistance')->setBigInt() // Enterprise reorganisation assistance fund
                ->addColumn('owner_fund_other')->setBigInt() // Other funds
                ->addColumn('owner_earning')->setBigInt() // Undistributed earnings/(Accumulated losses)
                ->addColumn('owner_earning_previous')->setBigInt() // - Undistributed post-tax profits/ (Accumulated losses) of previous years 
                ->addColumn('owner_earning_current')->setBigInt() // - Post-tax profit/(post-tax loss) of current period/year
                ->addColumn('owner_capital_fund')->setBigInt() // Capital expenditure fund
                ->addColumn('owner_uncontrol_shareholder')->setBigInt() // Benefit of uncontrol share holders
                ->addColumn('owner_subsidiary_consolidation')->setBigInt() // Subsidiary consolidation
                ->addColumn('owner_other_source')->setBigInt() // Budget sources and other funds
                ->addColumn('owner_fund_bonus')->setBigInt() // <= 2014, Fund for bonus and benefit
                ->addColumn('owner_budget')->setBigInt() // Budget sources
                ->addColumn('owner_fixed_asset')->setBigInt() // Funds used to form fixed assets
                ->addColumn('minor_shareholder_benefit')->setBigInt() // Benefit of minor shareholders 
                ->addColumn('total_resource')->setBigInt() // TOTAL RESOURCES
                // INCOME STATEMENT
                ->addColumn('income_sale_revenue')->setBigInt() // Revenue from sales of goods and rendering of services
                ->addColumn('income_deduction')->setBigInt() // Less deductions 
                ->addColumn('income_sale_revenue_net')->setBigInt() // Net revenue from sales of goods and rendering of services
                ->addColumn('income_cost')->setBigInt() // Cost of goods sold and services rendered 
                ->addColumn('income_gross_profit')->setBigInt() // Gross profit/(loss) from sales of goods and rendering of services
                ->addColumn('income_financial')->setBigInt() // Financial income
                ->addColumn('income_expense')->setBigInt() // Financial expenses
                ->addColumn('income_expense_interest')->setBigInt() // - Including: Interest expense
                ->addColumn('income_expense_selling')->setBigInt() // Selling expenses
                ->addColumn('income_expense_general')->setBigInt() // General and administration expenses
                ->addColumn('income_operating_profit')->setBigInt() // Net operating profit/(loss) 
                ->addColumn('income_other_income')->setBigInt() // Other income
                ->addColumn('income_other_expense')->setBigInt() // Other expenses
                ->addColumn('income_net_other')->setBigInt() // Net other income/(expenses)
                ->addColumn('income_net_profit')->setBigInt() // Net accounting profit/(loss) before tax
                ->addColumn('income_tax')->setBigInt() // Business income tax (“BIT”) - current
                ->addColumn('income_deferred')->setBigInt() // BIT - deferred
                ->addColumn('income_net_profit_after_tax')->setBigInt() // Net profit/(loss) after tax
                ->addColumn('income_non_control_interest')->setBigInt() // Non-Controlling Interests
                ->addColumn('income_holding_company')->setBigInt() // Profit after tax from holding company
                ->addColumn('income_net_profit_per_share')->setBigInt() // Net profit per share
                ->addColumn('income_deluted_earning_per_share')->setBigInt() // Diluted earnings per share
                ->addColumn('income_dividend')->setBigInt() // Dividends
                ->addIndex(['code_id','year','quarter'])->unique()
                ->addForeignKey('code_id','id','stock_codes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.1.4')
            ->addTable('stock_annual_cashflows')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('code_id')->setInt()->unsigned()->addComment('Mã CK')
                ->addColumn('year')->setSmallInt()->unsigned()->addComment('Năm')
                // OPERATING ACTIVITIES
                ->addColumn('operating_profit')->setBigInt() // Lợi nhuận/(lỗ) kế toán trước thuế
                ->addColumn('operating_depreciation')->setBigInt() // Khấu hao tài sản cố định ("TSCĐ") và bất động sản đầu tư
                ->addColumn('operating_provision')->setBigInt() // Các khoản dự phòngCác khoản dự phòng
                ->addColumn('operating_linked_investing')->setBigInt() // Lãi/lỗ  đầu tư vào công ty liên kết
                ->addColumn('operating_foreign_exchange')->setBigInt() // (Lãi)/lỗ chênh lệch tỷ giá hối đoái do đánh giá lại các khoản mục tiền tệ có gốc ngoại tệ
                ->addColumn('operating_investing')->setBigInt() // (Lãi)/lỗ từ hoạt động đầu tư
                ->addColumn('operating_interest_expense')->setBigInt() // Chi phí lãi vay
                ->addColumn('operating_other_adjustment')->setBigInt() // Các khoản điều chỉnh khác
                ->addColumn('operating_income_interest')->setBigInt() // Thu nhập từ lãi tiền gửi
                ->addColumn('operating_distribution')->setBigInt() // Phân bổ lợi thế thương mại
                ->addColumn('operating_asset_liquidation')->setBigInt() // Lãi/lỗ thanh lý tài sản cố định
                ->addColumn('operating_profit_before_change')->setBigInt() // Lợi nhuận/(lỗ) từ hoạt động kinh doanh trước những thay đổi vốn lưu động
                ->addColumn('operating_receivable')->setBigInt() // (Tăng)/giảm các khoản phải thu
                ->addColumn('operating_trading_security')->setBigInt() // (Tăng)/giảm chứng khoán kinh doanh
                ->addColumn('operating_inventory')->setBigInt() // (Tăng)/giảm hàng tồn kho
                ->addColumn('operating_payable')->setBigInt() // Tăng/(giảm) các khoản phải trả [không kể lãi vay phải trả, thuế TNDN phải nộp]
                ->addColumn('operating_prepaid_expense')->setBigInt() // (Tăng)/giảm chi phí trả trước
                // ->addColumn('operating_trading_security')->setBigInt() // Not found on cafef
                ->addColumn('operating_interest_paid')->setBigInt() // Tiền lãi vay đã trả
                ->addColumn('operating_bit_paid')->setBigInt() // Thuế TNDN đã nộp
                ->addColumn('operating_activity_receipt')->setBigInt() // Tiền thu khác từ hoạt động kinh doanh
                ->addColumn('operating_activity_payment')->setBigInt() // Tiền chi khác từ hoạt động kinh doanh
                ->addColumn('operating_other_st_assets')->setBigInt() // Tăng tài sản ngắn hạn khác
                ->addColumn('operating_dif_foreign_exchange')->setBigInt() // Chênh lệch tỷ giá trong giai đoạn đầu tư
                ->addColumn('operating_cashflow')->setBigInt() // Lưu chuyển tiền thuần từ hoạt động kinh doanh
                // INVESTMENT
                ->addColumn('invest_cashflow')->setBigInt()
                ->addColumn('invest_purchase_fixed_lt_assets')->setBigInt() // Tiền chi để mua sắm, xây dựng TSCĐ và các tài sản dài hạn khác
                ->addColumn('invest_disposal_fixed_lt_assets')->setBigInt() // Tiền thu từ thanh lý, nhượng bán TSCĐ và tài sản dài hạn khác
                ->addColumn('invest_loan_granted')->setBigInt() // Tiền chi cho vay, mua các công cụ nợ của đơn vị khác
                ->addColumn('invest_loan_collection')->setBigInt() // Tiền thu hồi cho vay, bán lại các công cụ nợ của đơn vị khác
                ->addColumn('invest_investment')->setBigInt() // Tiền chi đầu tư góp vốn vào đơn vị khác
                ->addColumn('invest_divestment')->setBigInt() // Tiền thu hồi đầu tư góp vốn vào đơn vị khác
                ->addColumn('invest_receive_divindend')->setBigInt() // Tiền thu lãi cho vay, cổ tức và lợi nhuận được chia
                ->addColumn('invest_building_facility')->setBigInt() // Tiền đầu tư xây dựng nhà xưởng
                ->addColumn('invest_minor_shareholder_increased')->setBigInt() // Tăng lợi ích cổ đông thiểu số khi hợp nhất công ty con
                ->addColumn('invest_minor_shareholder_deducted')->setBigInt() // Loại trừ lợi ích của cổ đông thiểu số khi thanh lý công ty con
                ->addColumn('invest_subsidiaries_cash')->setBigInt() // Tiền mặt tại công ty con mua trong năm
                ->addColumn('invest_subsidiaries_receive')->setBigInt() // Tiền thu do nhượng bán các khoản đầu tư vào công ty con
                ->addColumn('invest_st_payment')->setBigInt() // Tiền chi gửi ngắn hạn
                ->addColumn('invest_st_receipt')->setBigInt() // Tiền thu lãi từ gửi ngắn hạn
                ->addColumn('invest_assets_others')->setBigInt() // Tiền chi mua tài sản khác
                ->addColumn('invest_bank_decreased')->setBigInt() // Giảm tiền gửi ngân hàng có kỳ hạn
                ->addColumn('invest_subsidiaries_buy_stock')->setBigInt() // Tiền chi để mua thêm cổ phần của công ty con
                ->addColumn('invest_lt_fund_receipt')->setBigInt() // Tiền thu từ các khoản ký gửi, ký quỹ dài hạn 
                ->addColumn('invest_st_bank')->setBigInt() // Tiền gửi ngắn hạn
                ->addColumn('invest_st_bank_withdraw')->setBigInt() // Rút tiền gửi ngắn hạn
                ->addColumn('invest_project_funding_income')->setBigInt() // Tiền thu từ chuyển quyền góp vốn vào dự án
                ->addColumn('invest_net_cashflow')->setBigInt() // Lưu chuyển tiền thuần từ hoạt động đầu tư
                // FINANCING ACTIVITIES
                ->addColumn('finance_share_issuance_receipt')->setBigInt() // Tiền thu từ phát hành cổ phiếu, nhận vốn góp của chủ sở hữu
                ->addColumn('finance_share_return')->setBigInt() // Tiền chi trả vốn góp cho các chủ sở hữu, mua lại cổ phiếu đã phát hành
                ->addColumn('finance_funding_venture')->setBigInt() // Tiền thu từ nhận góp vốn liên doanh
                ->addColumn('finance_loan_receivable')->setBigInt() // Tiền vay ngắn hạn, dài hạn nhận được
                ->addColumn('finance_borrowing_repayment')->setBigInt() // Tiền chi trả nợ gốc vay
                ->addColumn('finance_principal_repayment')->setBigInt() // Tiền chi trả nợ gốc thuê tài chính
                ->addColumn('finance_st_invest_payment')->setBigInt() // Tiền chi cho đầu tư ngắn hạn
                ->addColumn('finance_dividend_paid')->setBigInt() // Tiền cổ tức, lợi nhuận đã trả cho chủ sở hữu
                ->addColumn('finance_major_shareholder_paid')->setBigInt() // Cổ tức, lợi nhuận đã trả cho cổ đông thiểu số
                ->addColumn('finance_major_shareholder_receive')->setBigInt() // Nhận vốn góp của cổ đông thiểu số
                ->addColumn('finance_undistributed_paid')->setBigInt() // Chi khác từ lợi nhuận chưa phân phối 
                ->addColumn('finance_receive_bank_interest')->setBigInt() // Tiền thu từ lãi tiền gửi
                ->addColumn('finance_cashflow')->setBigInt() // Lưu chuyển tiền thuần từ hoạt động tài chính
                ->addColumn('net_cashflow')->setBigInt() // Lưu chuyển tiền thuần trong [kỳ/năm]
                ->addColumn('beginning_cash_equivalent')->setBigInt() // Tiền và tương đương tiền đầu [kỳ/năm]
                ->addColumn('foreign_exchange_effect')->setBigInt() // Ảnh hưởng của thay đổi tỷ giá hối đoái quy đổi ngoại tệ 
                ->addColumn('foreign_exchange_dif')->setBigInt() // Chênh lệch tỷ giá chuyển đối báo cáo tài chính
                ->addColumn('end_cash_equivalent')->setBigInt() // Tiền và tương đương tiền cuối [kỳ/năm]
                ->addIndex(['code_id','year'])->unique()
                ->addForeignKey('code_id','id','stock_codes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('stock_quarter_cashflows')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('code_id')->setInt()->unsigned()->addComment('Mã CK')
                ->addColumn('year')->setSmallInt()->unsigned()->addComment('Năm')
                ->addColumn('quarter')->setTinyInt(1)->unsigned()->addComment('Quý')
                // OPERATING ACTIVITIES
                ->addColumn('operating_profit')->setBigInt() // Lợi nhuận/(lỗ) kế toán trước thuế
                ->addColumn('operating_depreciation')->setBigInt() // Khấu hao tài sản cố định ("TSCĐ") và bất động sản đầu tư
                ->addColumn('operating_provision')->setBigInt() // Các khoản dự phòngCác khoản dự phòng
                ->addColumn('operating_linked_investing')->setBigInt() // Lãi/lỗ  đầu tư vào công ty liên kết
                ->addColumn('operating_foreign_exchange')->setBigInt() // (Lãi)/lỗ chênh lệch tỷ giá hối đoái do đánh giá lại các khoản mục tiền tệ có gốc ngoại tệ
                ->addColumn('operating_investing')->setBigInt() // (Lãi)/lỗ từ hoạt động đầu tư
                ->addColumn('operating_interest_expense')->setBigInt() // Chi phí lãi vay
                ->addColumn('operating_other_adjustment')->setBigInt() // Các khoản điều chỉnh khác
                ->addColumn('operating_income_interest')->setBigInt() // Thu nhập từ lãi tiền gửi
                ->addColumn('operating_distribution')->setBigInt() // Phân bổ lợi thế thương mại
                ->addColumn('operating_asset_liquidation')->setBigInt() // Lãi/lỗ thanh lý tài sản cố định
                ->addColumn('operating_profit_before_change')->setBigInt() // Lợi nhuận/(lỗ) từ hoạt động kinh doanh trước những thay đổi vốn lưu động
                ->addColumn('operating_receivable')->setBigInt() // (Tăng)/giảm các khoản phải thu
                ->addColumn('operating_trading_security')->setBigInt() // (Tăng)/giảm chứng khoán kinh doanh
                ->addColumn('operating_inventory')->setBigInt() // (Tăng)/giảm hàng tồn kho
                ->addColumn('operating_payable')->setBigInt() // Tăng/(giảm) các khoản phải trả [không kể lãi vay phải trả, thuế TNDN phải nộp]
                ->addColumn('operating_prepaid_expense')->setBigInt() // (Tăng)/giảm chi phí trả trước
                // ->addColumn('operating_trading_security')->setBigInt() // Not found on cafef
                ->addColumn('operating_interest_paid')->setBigInt() // Tiền lãi vay đã trả
                ->addColumn('operating_bit_paid')->setBigInt() // Thuế TNDN đã nộp
                ->addColumn('operating_activity_receipt')->setBigInt() // Tiền thu khác từ hoạt động kinh doanh
                ->addColumn('operating_activity_payment')->setBigInt() // Tiền chi khác từ hoạt động kinh doanh
                ->addColumn('operating_other_st_assets')->setBigInt() // Tăng tài sản ngắn hạn khác
                ->addColumn('operating_dif_foreign_exchange')->setBigInt() // Chênh lệch tỷ giá trong giai đoạn đầu tư
                ->addColumn('operating_cashflow')->setBigInt() // Lưu chuyển tiền thuần từ hoạt động kinh doanh
                // INVESTMENT
                ->addColumn('invest_cashflow')->setBigInt()
                ->addColumn('invest_purchase_fixed_lt_assets')->setBigInt() // Tiền chi để mua sắm, xây dựng TSCĐ và các tài sản dài hạn khác
                ->addColumn('invest_disposal_fixed_lt_assets')->setBigInt() // Tiền thu từ thanh lý, nhượng bán TSCĐ và tài sản dài hạn khác
                ->addColumn('invest_loan_granted')->setBigInt() // Tiền chi cho vay, mua các công cụ nợ của đơn vị khác
                ->addColumn('invest_loan_collection')->setBigInt() // Tiền thu hồi cho vay, bán lại các công cụ nợ của đơn vị khác
                ->addColumn('invest_investment')->setBigInt() // Tiền chi đầu tư góp vốn vào đơn vị khác
                ->addColumn('invest_divestment')->setBigInt() // Tiền thu hồi đầu tư góp vốn vào đơn vị khác
                ->addColumn('invest_receive_divindend')->setBigInt() // Tiền thu lãi cho vay, cổ tức và lợi nhuận được chia
                ->addColumn('invest_building_facility')->setBigInt() // Tiền đầu tư xây dựng nhà xưởng
                ->addColumn('invest_minor_shareholder_increased')->setBigInt() // Tăng lợi ích cổ đông thiểu số khi hợp nhất công ty con
                ->addColumn('invest_minor_shareholder_deducted')->setBigInt() // Loại trừ lợi ích của cổ đông thiểu số khi thanh lý công ty con
                ->addColumn('invest_subsidiaries_cash')->setBigInt() // Tiền mặt tại công ty con mua trong năm
                ->addColumn('invest_subsidiaries_receive')->setBigInt() // Tiền thu do nhượng bán các khoản đầu tư vào công ty con
                ->addColumn('invest_st_payment')->setBigInt() // Tiền chi gửi ngắn hạn
                ->addColumn('invest_st_receipt')->setBigInt() // Tiền thu lãi từ gửi ngắn hạn
                ->addColumn('invest_assets_others')->setBigInt() // Tiền chi mua tài sản khác
                ->addColumn('invest_bank_decreased')->setBigInt() // Giảm tiền gửi ngân hàng có kỳ hạn
                ->addColumn('invest_subsidiaries_buy_stock')->setBigInt() // Tiền chi để mua thêm cổ phần của công ty con
                ->addColumn('invest_lt_fund_receipt')->setBigInt() // Tiền thu từ các khoản ký gửi, ký quỹ dài hạn 
                ->addColumn('invest_st_bank')->setBigInt() // Tiền gửi ngắn hạn
                ->addColumn('invest_st_bank_withdraw')->setBigInt() // Rút tiền gửi ngắn hạn
                ->addColumn('invest_project_funding_income')->setBigInt() // Tiền thu từ chuyển quyền góp vốn vào dự án
                ->addColumn('invest_net_cashflow')->setBigInt() // Lưu chuyển tiền thuần từ hoạt động đầu tư
                // FINANCING ACTIVITIES
                ->addColumn('finance_share_issuance_receipt')->setBigInt() // Tiền thu từ phát hành cổ phiếu, nhận vốn góp của chủ sở hữu
                ->addColumn('finance_share_return')->setBigInt() // Tiền chi trả vốn góp cho các chủ sở hữu, mua lại cổ phiếu đã phát hành
                ->addColumn('finance_funding_venture')->setBigInt() // Tiền thu từ nhận góp vốn liên doanh
                ->addColumn('finance_loan_receivable')->setBigInt() // Tiền vay ngắn hạn, dài hạn nhận được
                ->addColumn('finance_borrowing_repayment')->setBigInt() // Tiền chi trả nợ gốc vay
                ->addColumn('finance_principal_repayment')->setBigInt() // Tiền chi trả nợ gốc thuê tài chính
                ->addColumn('finance_st_invest_payment')->setBigInt() // Tiền chi cho đầu tư ngắn hạn
                ->addColumn('finance_dividend_paid')->setBigInt() // Tiền cổ tức, lợi nhuận đã trả cho chủ sở hữu
                ->addColumn('finance_major_shareholder_paid')->setBigInt() // Cổ tức, lợi nhuận đã trả cho cổ đông thiểu số
                ->addColumn('finance_major_shareholder_receive')->setBigInt() // Nhận vốn góp của cổ đông thiểu số
                ->addColumn('finance_undistributed_paid')->setBigInt() // Chi khác từ lợi nhuận chưa phân phối 
                ->addColumn('finance_receive_bank_interest')->setBigInt() // Tiền thu từ lãi tiền gửi
                ->addColumn('finance_cashflow')->setBigInt() // Lưu chuyển tiền thuần từ hoạt động tài chính
                ->addColumn('net_cashflow')->setBigInt() // Lưu chuyển tiền thuần trong [kỳ/năm]
                ->addColumn('beginning_cash_equivalent')->setBigInt() // Tiền và tương đương tiền đầu [kỳ/năm]
                ->addColumn('foreign_exchange_effect')->setBigInt() // Ảnh hưởng của thay đổi tỷ giá hối đoái quy đổi ngoại tệ 
                ->addColumn('foreign_exchange_dif')->setBigInt() // Chênh lệch tỷ giá chuyển đối báo cáo tài chính
                ->addColumn('end_cash_equivalent')->setBigInt() // Tiền và tương đương tiền cuối [kỳ/năm]
                ->addIndex(['code_id','year','quarter'])->unique()
                ->addForeignKey('code_id','id','stock_codes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.1.5')
            ->addTable('stock_bank_annual_reports')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('code_id')->setInt()->unsigned()->addComment('Mã CK')
                ->addColumn('year')->setSmallInt()->unsigned()->addComment('Năm')
                // ASSETS
                // ->addColumn('assets')
                ->addColumn('assets_cash') // Tiền mặt, vàng bạc, đá quý
                ->addColumn('assets_state_bank_balance') // Cam kết cho vay chưa giải ngân
                ->addColumn('assets_credit_payment') // Tiền gửi tại các TCTD khác 
                ->addColumn('assets_credit_placement_loan') // Tiền gửi và cho vay các tổ chức tín dụng khác
                ->addColumn('assets_credit_placement') // Tiền gửi tại các TCTD khác 
                ->addColumn('assets_credit_loan') // Cho vay các TCTD khác
                ->addColumn('assets_credit_provision') // Dự phòng rủi ro tiền gửi và cho vay các TCTD khác
                ->addColumn('assets_customer_total') // Cho vay khách hàng
                ->addColumn('assets_customer') // Cho vay khách hàng, fucking same name
                // ->addColumn('assets_customer_group') // Cơ cấu nợ theo nhóm
                ->addColumn('assets_customer_group_above_standard') // Nợ đủ tiêu chuẩn
                ->addColumn('assets_customer_group_attention') // Nợ cần chú ý
                ->addColumn('assets_customer_group_below_standard') // Nợ dưới tiêu chuẩn
                ->addColumn('assets_customer_group_doubt') // Nợ nghi ngờ
                ->addColumn('assets_customer_group_lostable') // Nợ có khả năng mất vốn
                // ->addColumn('assets_customer_period') // Cơ cấu nợ theo kỳ hạn
                ->addColumn('assets_customer_period_shorterm') // Ngắn hạn
                ->addColumn('assets_customer_period_midterm') // Trung hạn
                ->addColumn('assets_customer_period_longterm') // Dài hạn
                ->addColumn('assets_customer_provision') // Dự phòng rủi ro cho vay khách hàng
                ->addColumn('assets_trading_sec_total') // Chứng khoán kinh doanh
                ->addColumn('assets_trading_sec') // Chứng khoán kinh doanh 
                ->addColumn('assets_trading_sec_provision') // Dự phòng giảm giá chứng khoán kinh doanh
                ->addColumn('assets_investment_sec') // Chứng khoán đầu tư
                ->addColumn('assets_investment_sec_sale') // Chứng khoán đầu tư sẵn sàng để bán
                ->addColumn('assets_investment_sec_held') // Chứng khoán đầu tư giữ đến ngày đáo hạn
                ->addColumn('assets_investment_sec_provision') // Dự phòng giảm giá chứng khoán đầu tư
                ->addColumn('assets_financial_instrument') // Các công cụ tài chính phái sinh và các tài sản tài chính khác
                ->addColumn('assets_lt_investment') // Góp vốn, đầu tư dài hạn
                ->addColumn('assets_lt_investment_associate') // Đầu tư vào công ty liên kết
                ->addColumn('assets_lt_investment_other') // Đầu tư dài hạn khác
                ->addColumn('assets_lt_investment_provision') // Dự phòng giảm giá đầu tư dài hạn
                ->addColumn('assets_lt_investment_joint_venture') // Góp vốn liên doanh
                ->addColumn('assets_fixed') // Tài sản cố định
                ->addColumn('assets_fixed_tangible') // Tài sản cố định hữu hình
                ->addColumn('assets_fixed_tangible_cost') // Nguyên giá 
                ->addColumn('assets_fixed_tangible_depreciation') // Giá trị hao mòn lũy kế
                ->addColumn('assets_fixed_flease') // Tài sản cố định thuê tài chính
                ->addColumn('assets_fixed_flease_cost') // Nguyên giá     
                ->addColumn('assets_fixed_flease_depreciation') // Giá trị hao mòn lũy kế
                ->addColumn('assets_fixed_intangible') // Tài sản cố định vô hình
                ->addColumn('assets_fixed_intangible_cost') // Nguyên giá 
                ->addColumn('assets_fixed_intangible_depreciation') // Giá trị hao mòn lũy kế
                ->addColumn('assets_fixed_inprogress_building') // XDCB dở dang và mua sắm TSCĐ
                ->addColumn('assets_property') // Bất động sản đầu tư
                ->addColumn('assets_property_cost') // Nguyên giá     
                ->addColumn('assets_property_depreciation') // Giá trị hao mòn lũy kế
                ->addColumn('assets_other') // Tài sản Có khác
                ->addColumn('assets_total') // TỔNG TÀI SẢN CÓ
                // ->addColumn('resource') // NGUỒN VỐN
                ->addColumn('liability_gov_borrowing') // Các khoản nợ Chính phủ và Ngân hàng Nhà nước Việt Nam
                ->addColumn('liability_gov_deposit') // Tiền gửi của KBNN
                ->addColumn('liability_gov_borrowing_statebank') // Vay NHNN
                ->addColumn('liability_credit') // Tiền gửi và vay các tổ chức tín dụng khác
                ->addColumn('liability_credit_placement') // Tiền gửi của các TCTD khác
                ->addColumn('liability_credit_borrowing') // Vay các TCTD khác
                ->addColumn('liability_customer_deposit') // Tiền gửi của khách hàng
                ->addColumn('liability_financial_liability') // Các công cụ tài chính phái sinh và các khoản nợ tài chính khác
                ->addColumn('liability_capital') // Vốn tài trợ, ủy thác đầu tư, cho vay TCTD chịu rủi ro
                ->addColumn('liability_paper_issue') // Phát hành giấy tờ có giá
                ->addColumn('liability_paper_issue_tax') // Thuể TNDN
                ->addColumn('liability_other') // Các khoản nợ khác
                ->addColumn('liability_other_fee') // Các khoản lãi, phí phải trả 
                ->addColumn('liability_other_payment') // Các khoản phải trả và công nợ khác
                ->addColumn('liability_other_provision') // Dự phòng rủi ro khác
                ->addColumn('liability_other_tax') // Dự phòng rủi ro khác 
                ->addColumn('liability_other_tax_deferred') // Thuế TNDN hoãn lại phải trả
                ->addColumn('liability_other_total') // TỔNG NỢ PHẢI TRẢ
                ->addColumn('equity') // VỐN CHỦ SỞ HỮU
                ->addColumn('equity_capital') // Vốn của TCTD
                ->addColumn('equity_charter_capital') // Vốn điều lệ
                ->addColumn('equity_investment_construction') // Vốn đầu tư XDCB
                ->addColumn('equity_share_premium') // Thặng dư vốn cổ phần
                ->addColumn('equity_share_treasury') // Cổ phiếu quỹ
                ->addColumn('equity_share_preference') // Cổ phiếu ưu đãi 
                ->addColumn('equity_capital_other') // Vốn khác
                ->addColumn('equity_credit_fund') // Quỹ của TCTD
                ->addColumn('equity_credit_fund_reserve') // Các quỹ dự trữ
                ->addColumn('equity_undistributed_earning') // Lợi nhuận chưa phân phối/(Lỗ lũy kế)
                ->addColumn('equity_period_profit') // Lợi nhuận năm nay
                ->addColumn('equity_exchange_diff') // Chênh lệch tỷ giá hối đoái 
                ->addColumn('equity_major_shareholder_benefit') // Lợi ích của cổ đông thiểu số
                ->addColumn('equity_total') // TỔNG VỐN
                // ->addColumn('memorial') // Các khoản mục ghi nhớ
                ->addColumn('memorial_credit_letter_immediate') // Thư tin dụng trả ngay
                ->addColumn('memorial_credit_letter_deffered') // Thư tín dụng trả chậm
                ->addColumn('memorial_guarantee_payment') // Bảo lãnh thanh toán
                ->addColumn('memorial_guarantee_borrowing') // Bảo lãnh vốn vay
                ->addColumn('memorial_guarantee_other') // Bảo lãnh khác
                ->addColumn('memorial_undisbursed_loan') // Cam kết cho vay chưa giải ngân
                ->addColumn('net_interest_income') // Thu nhập lãi ròng
                ->addColumn('net_similar_income') // Thu nhập lãi và các khoản thu nhập tương tự
                ->addColumn('net_similar_expense') // Chi phí lãi và các chi phí tương tự
                ->addColumn('service') // Lãi/(lỗ) ròng từ hoạt động dịch vụ
                ->addColumn('service_income') // Thu nhập từ hoạt động dịch vụ 
                ->addColumn('service_expense') // Chi phí hoạt động dịch vụ
                ->addColumn('foreign_currency') // Lãi/ (lỗ) ròng từ hoạt động kinh doanh ngoại hối và vàng
                ->addColumn('trading_security') // Lãi/(lỗ) thuần từ mua bán chứng khoán kinh doanh
                ->addColumn('investment_security') // Lãi/(lỗ) thuần từ mua bán chứng khoán đầu tư
                ->addColumn('other_activity') // Lãi/(lỗ) thuần từ hoạt động khác
                ->addColumn('other_activity_income') // Thu nhập hoạt động khác 
                ->addColumn('other_activity_expense') // Chi phí hoạt động khác
                ->addColumn('investment_income') // Thu nhập từ góp vốn, mua cổ phần
                ->addColumn('total_income') // Tổng thu nhập kinh doanh
                ->addColumn('associated_income') // Lãi/lỗ công ty liên kết, liên doanh
                ->addColumn('activity_expense') // Chi phí hoạt động
                ->addColumn('activity_expense_employee') // Chi phí nhân viên
                ->addColumn('activity_expense_depreciation') // Chi phí khấu hao
                ->addColumn('activity_expense_other') // Chi phí hoạt động khác
                ->addColumn('profit_before_provision') // Lợi nhuận ròng từ hoạt động kinh doanh trước chi phí dự phòng rủi ro tín dụng
                ->addColumn('profit_before_provision_expense') // Chi phí dự phòng
                ->addColumn('profit_before_provision_credit') // Chi phí dự phòng rủi ro tín dụng
                ->addColumn('profit_before_provision_structure') // Các khoản xử lý theo đề tài cấu trúc Ngân hàng
                ->addColumn('profit_before_provision_commitment') // Dự phòng chung cho các khoản cam kết và nợ tiềm tàng
                ->addColumn('profit_before_provision_security') // Dự phòng giảm giá chứng khoán
                ->addColumn('profit_before_provision_loan') // Thu hồi nợ đã xử lý bằng nguồn dự phòng
                ->addColumn('accounting_profit') // Tổng lợi nhuận kế toán
                ->addColumn('accounting_profit_doubtful_debt') // Thu nhập từ các khoản nợ khó đòi
                ->addColumn('accounting_profit_associate') // Lợi nhuận được hưởng từ các công ty liên kết và liên doanh
                ->addColumn('profit_before_tax') // Tổng lợi nhuận trước thuế
                ->addColumn('profit_before_tax_expense') // Chi phí thuế TNDN
                ->addColumn('profit_before_tax_expense_current') // Chi phí thuế TNDN hiện hành
                ->addColumn('profit_before_tax_expense_deffered') // Chi phí thuế TNDN hoãn lại
                ->addColumn('profit_after_tax') // Lợi nhuận/(lỗ) sau thuế
                ->addColumn('profit_after_tax_major_shareholder') // Lợi ích cổ đông thiểu số
                ->addColumn('profit_after_tax_holding') // Lợi nhuận sau thuế của cổ đông công ty mẹ
                ->addColumn('profit_after_tax_holding_share') // Lãi cơ bản trên cổ phiếu
                ->addColumn('profit_after_tax_holding_decline') // Lãi suy giảm trên cổ phiếu
                ->addIndex(['code_id','year'])->unique()
                ->addForeignKey('code_id','id','stock_codes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            // ->addTable('stock_code_financial_reports')
        
                ;
        parent::_init();
    }

    public function initData()
    {

    }

}
