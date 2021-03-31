<?php

class VSStockAnnualReportEntity extends VSEntity {
    private $__cashflow = null;
    private $__config = null;
    private $__totalPoint = null;
    private $__previous = [];

    public function setPreviousReports($previousReports) {
        $this->__previous = $previousReports;
        return $this;
    }

    public function totalPoint() {
        if(null === $this->__totalPoint) {

        }

        return $this->__totalPoint;
    }

    public function setConfig($config) {
        $this->__config = $config;
        
        return $this;
    }

    public function calculateTotalPoint() {
        $strings = VSStock::getRatioFunctions();

        foreach($strings as $key => $string) {
            list($function, $type) = VSString::explode($string,',');
            $this->__totalPoint += $this->calculatePoint($function, $key, $type);
        }

        return $this->__totalPoint;
    }

    public function calculatePoint($function, $key, $type) {
        if(null === $this->__config) return 0;

        $value = number_format($this->$function(),3,'.','');
        $compareValues = $this->__config[$key]['values'];
        $operator = $this->__config[$key]['operator'];
        $points = $this->__config[$key]['points'];
        // $unitCompareValue = $compareValue/$point;
        
        if(empty($points)) return 0;
        
        if($type == 'percent') {
            $value = $value*100;
            // $unitCompareValue = $unitCompareValue / 100;
            // ddd($unitCompareValue);
        }

        // ddd($value, $type,$compareValues,$points);

        $exec = '$resultPoint = 0;
            foreach($compareValues as $key => $compareValue) {
                $point = $points[$key];
                if('.$value.$operator.'$compareValue) $resultPoint = $point;
                else break;
            }
            ';
        // ddd($exec);
        try {
            eval($exec);
        }
        catch(ParseError $e) {
            ddd($exec);
        }

        // ddd($exec,$resultPoint);

        return $resultPoint;
    }

    public function calculatePointByKey($key) {
        $string = VSStock::getRatioFunctions()[$key];
        list($function,$type) = VSString::explode($string,',');
       
        $this->__totalPoint += $resultPoint = $this->calculatePoint($function, $key, $type);

        return $resultPoint;
    }

    public function displayByKey($key) {
        $string = VSStock::getRatioFunctions()[$key];
        list($function,$type) = VSString::explode($string,',');

        $value = $this->$function();
        if($type == 'percent') return number_format($value*100,2).'%';

        return number_format($value,2);
    }

    public function getCostManagementGrowth3Ratio() {
        $totalRevenue = 0;
        $totalYear = 0;
        foreach($this->__previous as $previousReport) {
            $totalRevenue += $previousReport->getCostManagementRatio();
            $totalYear++;
        }
        
        if(empty($totalYear)) return 1;

        return $this->getCostManagementRatio()/($totalRevenue/$totalYear);
    }

    public function getCostManagementGrowthRatio() {
        $previousReport = VSArray::first($this->__previous);
        if(empty($previousReport)) return 1;

        return $this->getCostManagementRatio()/$previousReport->getCostManagementRatio();
    }

    public function getCostManagementRatio() {
        return $this->getIncomeGrossProfit() 
        / ($this->getIncomeExpenseSelling() + $this->getIncomeExpenseGeneral());
    }

    public function getReturnAssetsGrowth3Ratio() {
        $totalRevenue = 0;
        $totalYear = 0;
        foreach($this->__previous as $previousReport) {
            $totalRevenue += $previousReport->getReturnAssetsRatio();
            $totalYear++;
        }
        
        if(empty($totalYear)) return 1;

        return $this->getReturnAssetsRatio()/($totalRevenue/$totalYear);
    }

    public function getReturnEquityGrowth3Ratio() {
        $totalRevenue = 0;
        $totalYear = 0;
        foreach($this->__previous as $previousReport) {
            $totalRevenue += $previousReport->getReturnEquityRatio();
            $totalYear++;
        }
        
        if(empty($totalYear)) return 1;

        return $this->getReturnEquityRatio()/($totalRevenue/$totalYear);
    }

    public function getAccountsReceivableGrowth3Ratio() {
        $totalRevenue = 0;
        $totalYear = 0;
        foreach($this->__previous as $previousReport) {
            $totalRevenue += $previousReport->getAccountsReceivableRatio();
            $totalYear++;
        }
        
        if(empty($totalYear)) return 1;

        return $this->getAccountsReceivableRatio()/($totalRevenue/$totalYear);
    }

    public function getInventoryTurnoverGrowth3Ratio() {
        $totalRevenue = 0;
        $totalYear = 0;
        foreach($this->__previous as $previousReport) {
            $totalRevenue += $previousReport->getInventoryTurnoverRatio();
            $totalYear++;
        }
        
        if(empty($totalYear)) return 1;

        return $this->getInventoryTurnoverRatio()/($totalRevenue/$totalYear);
    }

    public function getQuickGrowth3Ratio() {
        $totalRevenue = 0;
        $totalYear = 0;
        foreach($this->__previous as $previousReport) {
            $totalRevenue += $previousReport->getQuickRatio();
            $totalYear++;
        }
        
        if(empty($totalYear)) return 1;

        return $this->getQuickRatio()/($totalRevenue/$totalYear);
    }

    public function getOperatingProfitGrowth3Ratio() {
        $totalRevenue = 0;
        $totalYear = 0;
        foreach($this->__previous as $previousReport) {
            $totalRevenue += $previousReport->getOperatingProfitRatio();
            $totalYear++;
        }
        
        if(empty($totalYear)) return 1;

        return $this->getOperatingProfitRatio()/($totalRevenue/$totalYear);
    }

    public function getGrossProfitGrowth3Ratio() {
        $totalRevenue = 0;
        $totalYear = 0;
        foreach($this->__previous as $previousReport) {
            $totalRevenue += $previousReport->getGrossProfitRatio();
            $totalYear++;
        }
        
        if(empty($totalYear)) return 1;

        return $this->getGrossProfitRatio()/($totalRevenue/$totalYear);
    }

    public function getReturnAssetsGrowthRatio() {
        $previousReport = VSArray::first($this->__previous);
        if(empty($previousReport)) return 1;

        return $this->getReturnAssetsRatio()/$previousReport->getReturnAssetsRatio();
    }

    public function getReturnEquityGrowthRatio() {
        $previousReport = VSArray::first($this->__previous);
        if(empty($previousReport)) return 1;

        return $this->getReturnEquityRatio()/$previousReport->getReturnEquityRatio();
    }

    public function getAccountsReceivableGrowthRatio() {
        $previousReport = VSArray::first($this->__previous);
        if(empty($previousReport)) return 1;

        return $this->getAccountsReceivableRatio()/$previousReport->getAccountsReceivableRatio();
    }

    public function getInventoryTurnoverGrowthRatio() {
        $previousReport = VSArray::first($this->__previous);
        if(empty($previousReport)) return 1;

        return $this->getInventoryTurnoverRatio()/$previousReport->getInventoryTurnoverRatio();
    }

    public function getQuickGrowthRatio() {
        $previousReport = VSArray::first($this->__previous);
        if(empty($previousReport)) return 1;

        return $this->getQuickRatio()/$previousReport->getQuickRatio();
    }
    
    public function getOperatingProfitGrowthRatio() {
        $previousReport = VSArray::first($this->__previous);
        if(empty($previousReport)) return 1;

        return $this->getOperatingProfitRatio()/$previousReport->getOperatingProfitRatio();
    }

    public function getGrossProfitGrowthRatio() {
        $previousReport = VSArray::first($this->__previous);
        if(empty($previousReport)) return 1;

        return $this->getGrossProfitRatio()/$previousReport->getGrossProfitRatio();
    }

    public function getRevenueGrowthPrevious3Ratio() {
        $totalRevenue = 0;
        $totalYear = 0;
        foreach($this->__previous as $previousReport) {
            $totalRevenue += $previousReport->getIncomeSaleRevenue();
            $totalYear++;
        }
        
        if(empty($totalYear)) return 1;

        return $this->getIncomeSaleRevenue()/($totalRevenue/$totalYear);
    }

    public function getRevenueGrowthPreviousRatio() {
        $previousReport = VSArray::first($this->__previous);
        if(empty($previousReport)) return 1;

        return $this->getIncomeSaleRevenue()/$previousReport->getIncomeSaleRevenue();
    }

    public function getLngVcshGrowth3Ratio() {
        $totalRevenue = 0;
        $totalYear = 0;
        foreach($this->__previous as $previousReport) {
            $totalRevenue += $previousReport->getIncomeGrossProfit();
            $totalYear++;
        }
        
        if(empty($totalYear)) return 1;

        return $this->getIncomeGrossProfit()/($totalRevenue/$totalYear);
    }

    public function getLngVcshGrowthRatio() {
        $previousReport = VSArray::first($this->__previous);
        if(empty($previousReport)) return 1;

        return $this->getIncomeGrossProfit()/$previousReport->getIncomeGrossProfit();
    }

    /**
     * Lợi nhuận gộp/Vốn chủ sở hữu
     *
     * @return void
     */
    public function getLngVcshRatio() {
        return $this->getIncomeGrossProfit()/$this->getOwner();
    }
    
    /**
     * Return on Assets
     *
     * @return float
     */
    public function getReturnAssetsRatio() {
        return $this->getNetIncome() / $this->getTotalAssets();
    }

    /**
     * Return on Equity
     *
     * @return float
     */
    public function getReturnEquityRatio() {
        return $this->getNetIncome() / $this->getTotalShareholdersEquity();
    }

    public function getAcidTestRatio() {
        return ($this->getCurrentAssets() - $this->getInventories())/$this->getCurrentLiabilities();
    }

    /**
     * Capital Structure Impact
     *
     * @return float
     */
    public function getCapitalStructureImpactRatio() {
        return $this->getIncomeBeforeTax() / $this->getOperatingIncome();
    }

    /**
     * Debt to EBITDA
     *
     * @return float
     */
    public function getDebtEbitdaRatio() {
        // No Depreciation/Amortization function
        return $this->getTotalDebt() / ($this->getOperatingIncome() + 0);
    }

    /**
     * Total assets to Equity
     *
     * @return float
     */
    public function getTotalAssetsEquityRatio() {
        return $this->getTotalAssets() / $this->getTotalShareholdersEquity();
    }

    /**
     * Total liabilities, current and non current
     *
     * @return integer
     */
    public function getTotalLiabilities() {
        return $this->getNonCurrentLiabilities() + $this->getCurrentLiabilities();
    }

    /**
     * Non-current liabilities
     *
     * @return integer
     */
    public function getNonCurrentLiabilities() {
        return $this->getLongTermDebt() + $this->getOtherLongTermLiabilities();
    }

    /**
     * Total Liabilities to Equity
     *
     * @return float
     */
    public function getTotalLiabilitiesEquityRatio() {
        return $this->getTotalLiabilities() / $this->getTotalShareholdersEquity();
    }

    /**
     * Debt to Tangible Net Worth
     *
     * @return float
     */
    public function getDebtTangibleNetWorthRatio() {
        return $this->getTotalDebt()
        / ($this->getTotalShareholdersEquity() - $this->getIntangibleAssets());
    }

    /**
     * Debt to Capital
     *
     * @return float
     */
    public function getDebtCapitalRatios() {
        return $this->getTotalDebt()
        / ($this->getTotalDebt() + $this->getTotalShareholdersEquity());
    }

    /**
     * Total Debt, long term and short term
     *
     * @return void
     */
    public function getTotalDebt() {
        return $this->getShortTermDebt() + $this->getLongTermDebt();
    }

    /**
     * Debt to Equity
     *
     * @return float
     */
    public function getDebtEquityRatio() {
        return $this->getTotalDebt() / $this->getTotalShareholdersEquity();
    }

    /**
     * Cash Turnover
     *
     * @return float
     */
    public function getCashTurnoverRatio() {
        return $this->getRevenue() / $this->getCash();
    }

    /**
     * Working Capital Turnover
     *
     * @return float
     */
    public function getWorkingCapitalTurnoverRatio() {
        return $this->getRevenue()
        / ($this->getAccountsReceivable() + $this->getInventories() - $this->getAccountsPayable());
    }

    /**
     * PP&E Turnover Ratio
     *
     * @return float
     */
    public function getPPETurnoverRatio() {
        return $this->getRevenue() / $this->getPropertyPlantAndEquipment();
    }
    
    /**
     * Accounts Payable Days
     *
     * @return float
     */
    public function getAccountsPayableDaysRatio() {
        return $this->getAccountsPayable() * 365 / $this->getTotalCostOfRevenue();
    }

    /**
     * Accounts Payable Ratio
     *
     * @return float
     */
    public function getAccountsPayableRatio() {
        return $this->getTotalCostOfRevenue() / $this->getAccountsPayable();
    }

    /**
     * Accounts Receivable Days
     *
     * @return float
     */
    public function getAccountsReceivableDaysRatio() {
        $this->getAccountsReceivable() * 365 / $this->getRevenue();
    }

    /**
     * Account Receivable Ratio
     *
     * @return float
     */
    public function getAccountsReceivableRatio() {
        return $this->getRevenue() / $this->getAccountsReceivable();
    }

    /**
     * Inventory days ratio
     *
     * @return float
     */
    public function getInventoryDaysRatio() {
        return $this->getInventories() * 365 / $this->getTotalCostOfRevenue();
    }

    /**
     * Inventory Turnover Ratio
     *
     * @return float
     */
    public function getInventoryTurnoverRatio() {
        return $this->getTotalCostOfRevenue() / $this->getInventories();
    }

    /**
     * Net asset Turnover Ratio
     *
     * @return float
     */
    public function getNetAssetTurnoverRatio() {
        return $this->getRevenue()
        / ($this->getTotalAssets() - $this->getCurrentLiabilities());
    }

    /**
     * Total Asset Turnover Ratio
     *
     * @return float
     */
    public function getTotalAssetTurnoverRatio() {
        return $this->getRevenue() / $this->getTotalAssets();
    }

    /**
     * Total assets
     *
     * @return integer
     */
    public function getTotalAssets() {
        return $this->getCurrentAssets() + $this->getNonCurrentAssets();
    }

    /**
     * Non current assets
     *
     * @return integer
     */
    public function getNonCurrentAssets() {
        return $this->getPropertyPlantAndEquipment() + $this->getIntangibleAssets()
        + $this->getOtherNonCurrentAssets();
    }

    /**
     * Current Ratio
     *
     * @return float
     */
    public function getCurrentRatio() {
        return $this->getCurrentAssets() / $this->getCurrentLiabilities();
    }

    /**
     * Quick Ratio
     *
     * @return float
     */
    public function getQuickRatio() {
        return ($this->getCurrentAssets() - $this->getInventories()) / $this->getCurrentLiabilities();
    }

    /**
     * Current liabilities
     *
     * @return integer
     */
    public function getCurrentLiabilities() {
        return $this->getAccountsPayable() + $this->getAccruedLiabilities()
        + $this->getShortTermDebt() + $this->getOtherShortTermLiabilities();
    }

    /**
     * Current assets
     *
     * @return integer
     */
    public function getCurrentAssets() {
        return $this->getCash() + $this->getAccountsReceivable()
        + $this->getInventories() + $this->getPrepaidExpenses()
        + $this->getOtherCurrentAssets();
    }

    public function getExtraodinaryItemsRatio() {
        return 0 / $this->getRevenue();
    }

    /**
     * Interest Ratio
     *
     * @return float
     */
    public function getInterestRatio() {
        return $this->getIncomeExpense() / $this->getRevenue();
    }

    /**
     * Ratio of Other Operating Expenses, Total
     *
     * @return float
     */
    public function getOtherOperatingExpenseRatio() {
        return -$this->getOtherOperatingExpense() / $this->getRevenue();
    }

    public function getUnusualExpenseRatio() {
        return 0 / $this->getRevenue();
    }

    public function getDARatio() {
        return 0 / $this->getRevenue();
    }

    public function getRDRatio() {
        return 0 / $this->getRevenue();
    }

    /**
     * SG&A
     *
     * @return integer
     */
    public function getSGARatio() {
        return $this->getTotalExpense() / $this->getRevenue();
    }

    /**
     * Interest Coverage Ratio
     *
     * @return float
     */
    public function getInterestCoverageRatio() {
        return $this->getOperatingIncome() / (-$this->getInterestExpense());
    }

    /**
     * Tax Ratio
     *
     * @return float
     */
    public function getTaxRatio() {
        return $this->getIncomeTaxTotal() / $this->getIncomeBeforeTax();
    }

    /**
     * Net Profit Ratio
     *
     * @return float
     */
    public function getNetProfitRatio() {
        return $this->getNetIncome() / $this->getRevenue();
    }

    /**
     * Net Income
     *
     * @return integer
     */
    public function getNetIncome() {
        // No Total Extraordinary Items function
        return $this->getIncomeAfterTax();
    }

    /**
     * Income After Tax
     *
     * @return void
     */
    public function getIncomeAfterTax() {
        return $this->getIncomeBeforeTax() - $this->getIncomeTaxTotal();
    }

    /**
     * Income Before Tax
     *
     * @return integer
     */
    public function getIncomeBeforeTax() {
        return $this->getIncomeOperatingProfit() + $this->getIncomeNetOther();
    }

    public function getOperatingProfitRatio() {
        /**
         * There is no the following functions:
         * - Research & Development
         * - Depreciation/Amortization
         * - Unusual Expenses (Income)
         */
        return $this->getIncomeOperatingProfit() / $this->getRevenue();
    }

    public function getGrossProfitRatio() {
        return $this->getGrossProfit() / $this->getRevenue();
    }

    public function setCashflow($cashflowReport = null) {
        $this->__cashflow = $cashflowReport;
    }

    // public function getDepreciation() {

    // }

    // public function getNetIncome() {
    //     return $this->getIncomeNetProfit();
    // }
    
    public function getIncomeTaxTotal() {
        return  $this->getIncomeTax() + $this->getIncomeDeferred();
    }

    public function getInterestExpense() {
        return $this->getIncomeFinancial() - $this->getIncomeExpense();
    }

    /**
     * Operating Income
     *
     * @return integer
     */
    public function getOperatingIncome() {
        return $this->getGrossProfit() 
        - ($this->getTotalExpense() + $this->getOtherOperatingExpense());
    }
    /**
     *  Other Operating Expenses, Total
     *
     * @return integer
     */
    public function getOtherOperatingExpense() {
        return $this->getIncomeJointVenture() + $this->getIncomeOtherIncome()
        - $this->getIncomeOtherExpense() + $this->getIncomeNonControlInterest();
    }

    /**
     * Selling/General/Administrative Expenses, Total
     *
     * @return integer
     */
    public function getTotalExpense() {
        return $this->getIncomeExpenseGeneral() + $this->getIncomeExpenseSelling();
    }

    /**
     * Gross profit
     *
     * @return integer
     */
    public function getGrossProfit() {
        return $this->getRevenue() - $this->getTotalCostOfRevenue();
    }

    /**
     * Cost of Revenue, Total
     *
     * @return integer
     */
    public function getTotalCostOfRevenue() {
        return $this->getIncomeCost();
    }

    public function getRevenue() {
        return $this->getIncomeSaleRevenue() - $this->getIncomeDeduction();
    }

    public function getTotalShareholdersEquity() {
        return $this->getOwnerCapital() + $this->getOwnerSharePremium()
        + $this->getOwnerShareTreasury() + $this->getOwnerForeignExchange()
        + $this->getOwnerFundDev() + $this->getOwnerFundProvision()
        + $this->getOwnerFundBonus() + $this->getOwnerEarning()
        + $this->getMinorShareholderBenefit();

    }

    public function getOtherLongTermLiabilities() {
        return $this->getLiabilityLtTradeAccount() + $this->getLiabilityLtExpense()
        + $this->getLiabilityLtUnearned() + $this->getLiabilityLtOther()
        + $this->getLiabilityLtDeferredTax() + $this->getLiabilityLtProvision();
    }

    public function getLongTermDebt() {
        return $this->getLiabilityLtBorrow();
    }

    public function getOtherShortTermLiabilities() {
        return $this->getLiabilityStOther() + $this->getLiabilityStBonus();
    }

    public function getShortTermDebt() {
        return $this->getLiabilityStBorrow();
    }

    public function getAccruedLiabilities() {
        return $this->getLiabilityStExpense() + $this->getLiabilityStProvision();
    }

    public function getAccountsPayable() {
        return $this->getLiabilityStTradeAccount() + $this->getLiabilityStFromCustomer()
        + $this->getLiabilityStTaxOther() + $this->getLiabilityStEmployee()
        + $this->getLiabilityStUnearned();
    }
    
    public function getOtherNonCurrentAssets() {
        return $this->getAssetLtTrade() + $this->getAssetLtLending()
        + $this->getAssetLtReceivableOther() 
        + $this->getAssetLtInvestmentSubsidiaries()
        + $this->getAssetLtInvestmentAssociates() + $this->getAssetLtInvestmentOther()
        + $this->getAssetLtInvestmentProvision() + $this->getAssetLtInvestmentHeld()
        + $this->getAssetLtOtherPrepaid() + $this->getAssetLtOtherDefferedTax()
        + $this->getAssetLtOtherEquipment() + $this->getAssetLtOtherOther()
        + $this->getAssetLtAdvantage()
        ;
    }

    public function getIntangibleAssets() {
        return $this->getAssetLtFixedIntangibleCost() + $this->getAssetLtFixedIntangibleDepreciation();
    }

    public function getPropertyPlantAndEquipment() {
        return $this->getAssetLtFixedTangibleCost() + $this->getAssetLtFixedTangibleDepreciation()
        + $this->getAssetLtPropertyCost() + $this->getAssetLtPropertyDepreciation()
        + $this->getAssetLtIpWork() + $this->getAssetLtIpConstruction();
    }

    public function getOtherCurrentAssets() {
        return $this->getAssetStInvestTrading() + $this->getAssetStInvestTradingProvision()
        + $this->getAssetStInvestHeld() + $this->getAssetStOtherReclaimedVat()
        + $this->getAssetStOtherTax() + $this->getAssetStOtherOther()
        ;
    }

    public function getPrepaidExpenses() {
        return $this->getAssetStOtherPrepaid();
    }

    public function getInventories() {
        return $this->getAssetStInventory() + $this->getAssetStInventoryProvision();
    }

    public function getAccountsReceivable() {
        return $this->getAssetStTrade() + $this->getAssetStPrepayment() + $this->getAssetStIntercompany()
        + $this->getAssetStConstruction() + $this->getAssetStProvision() + $this->getAssetStShortage()
        + $this->getAssetStOther() + $this->getAssetStLending();
    }

    public function getCash() {
        return $this->getAssetStCash() + $this->getAssetStEquivalent();
    }
}