<?php

class VSStockCashflowAnnualReportEntity extends VSEntity {
    public function getCashAtBeginning() {
        return $this->getBeginningCashEquivalent() + $this->getForeignExchangeEffect()
        + $this->getForeignExchangeDif();
    }

    public function getPaidDiviends() {
        return $this->getFinanceDividendPaid();
    }

    public function getIncreaseInDebt() {
        return $this->getFinanceLoanReceivable() + $this->getFinanceBorrowingRepayment();
    }

    public function getIncreaseInEquity() {
        return $this->getFinanceShareIssuanceReceipt() + $this->getFinanceShareReturn()
        + $this->getFinanceUndistributedPaid();
    }

    public function getOtherInterest() {
        return $this->getInvestLoanCollection() + $this->getInvestInvestment()
        + $this->getInvestLoanGranted() + $this->getInvestDivestment()
        + $this->getInvestReceiveDivindend() + $this->getInvestBuildingFacility()
        + $this->getInvestMinorShareholderIncreased() + $this->getInvestMinorShareholderDeducted()
        + $this->getInvestSubsidiariesCash() + $this->getInvestSubsidiariesReceive()
        + $this->getInvestStPayment() + $this->getInvestStReceipt()
        + $this->getInvestAssetsOthers() + $this->getInvestBankDecreased()
        + $this->getInvestSubsidiariesBuyStock() + $this->getInvestLtFundReceipt()
        + $this->getInvestStBank() + $this->getInvestStBankWithdraw()
        + $this->getInvestProjectFundingIncome();
    }

    public function getCapitalAssetDisposal() {
        return $this->getInvestDisposalFixedLtAssets();
    }

    public function getCapitalAssetAcquisitions() {
        return $this->getInvestPurchaseFixedLtAssets();
    }

    /**
     * Net change in operating working capital
     *
     * @return void
     */
    public function getCapitalNetChange() {
        return $this->getOperatingReceivable() + $this->getOperatingInventory()
        + $this->getOperatingPayable() + $this->getOperatingPrepaidExpense()
        + $this->getOperatingInterestPaid() + $this->getOperatingBitPaid()
        + $this->getOperatingTradingSecurity() + $this->getOperatingActivityReceipt()
        + $this->getOperatingActivityPayment()
        ;
    }

    /**
     * Other operating cash flow adjustments
     *
     * @return integer
     */
    public function getOperatingAdjustment() {
        return $this->getOperatingProvision() + $this->getOperatingForeignExchange()
        + $this->OperatingAssetLiquidation() + $this->getOperatingIncomeInterest()
        + $this->getOperatingLinkedInvesting() + $this->getOperatingDistribution()
        + $this->getOperatingInvesting() + $this->getOperatingInterestExpense()
        // Not found - Thu từ thanh lý các khoản đầu tư trong liên doanh
        ;
    }

    public function getDepreciation() {
        return $this->getOperatingDepreciation();
    }

    public function getNetIncome() {
        return $this->getOperatingProfit();
    }
}