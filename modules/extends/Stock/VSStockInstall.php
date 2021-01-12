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
        $this->_setVersion('1.1.3'); // Declare current version of module, this should be version of module source code package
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
            // ->addTable('stock_cash_flows')
            //     ->addColumn('code_id')->setInt()->unsigned()->addComment('Mã CK')
            //     ->addColumn('year')->setSmallInt()->unsigned()->addComment('Năm')
            //     ->addColumn('operating_profit')
            //     ->addColumn('operating_depreciation')
            //     ->addColumn('operating_provision')
            //     ->addColumn('operating_foreign_exchange')
            //     ->addColumn('operating_investing')
            //     ->addColumn('operating_interest_expensde')
            //     ->addColumn('operating_other_adjustment')
            //     ->addColumn('operating_income_interest')
            //     ->addColumn('operating_distribution')
            //     ->addColumn('operating_asset_liquidation')
            //     ->addColumn('operating_profit_before_change')
            //     ->addColumn('operating_receivable')
            //     ->addColumn('operating_inventory')
            //     ->addColumn('operating_payable')
            //     ->addColumn('operating_prepaid_expense')
            //     ->addColumn('operating_trading_security')
            //     ->addColumn('operating_interest_paid')
            //     ->addColumn('operating_bit_paid')
            //     ->addColumn('operating_activity_receipt')
            //     ->addColumn('operating_activity_payment')
            //     ->addColumn('operating_other_st_assets')
            //     ->addColumn('operating_dif_foreign_exchange')
            //     ->addColumn('operating_from_activity')
            //     ->addColumn('invest_purchase_fixed_lt_assets')
            //     ->addColumn('invest_disposal_fixed_lt_assets')
            //     ->addColumn('invest_loan_granted')
            //     ->addColumn('invest_loan_collection')
            //     ->addColumn('invest_investment')
            //     ->addColumn('invest_divestment')
            //     ->addColumn('invest_receive_divindend')
            //     ->addColumn('finance_')
            // ->addTable('stock_code_financial_reports')
        
                ;
        parent::_init();
    }

    public function initData()
    {

    }

}
