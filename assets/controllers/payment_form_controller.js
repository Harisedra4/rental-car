import { Controller } from '@hotwired/stimulus';

/**
 * Payment Form Controller
 *
 * Manages payment calculations:
 * - Pay @ Desk display based on selected payment method
 * - Balance Due = Pay @ Desk - Amount
 * - Deposit = Payment Amount
 *
 * Usage:
 * <div data-controller="payment-form"
 *      data-payment-form-pay-at-desk-value='{"mur":1500,"pos":2000,"online":1800,"eur":200}'>
 *   ...
 * </div>
 */
export default class extends Controller {
  static targets = [
    'methodSelect',
    'amountInput',
    'payAtDeskDisplay',
    'atDesk',
    'balanceDueDisplay',
    'totalValue',
    'depositValue',
    'toCarSupplier',
    'toServiceProvider',
    'rcfaFee',
    'digiPlatformFee',
    'brandFee',
    'adminFee'
  ];

  static values = {
    payAtDesk: Object,
    extras: Object,
    rcfaPercent: Number,
    digiPercent: Number,
    brandPercent: Number
  };

  connect() {
    this.updatePaymentDisplay();
  }

  onMethodChange() {
    this.updatePaymentDisplay();
  }

  onAmountChange() {
    this.updatePaymentDisplay();
  }

  // Called when payment items recalculate
  onItemCalculated() {
    this.recalculateTotal();
  }

  updatePaymentDisplay() {
    const method = this.methodSelectTarget.value;
    const amount = parseFloat(this.amountInputTarget.value) || 0;

    if (method && this.payAtDeskValue[method] !== undefined) {
      const payAtDesk = this.payAtDeskValue[method];
      this.payAtDeskDisplayTarget.value = payAtDesk.toFixed(2);

      // Sync hidden atDesk field
      if (this.hasAtDeskTarget) {
        this.atDeskTarget.value = payAtDesk.toFixed(2);
      }

      const balanceDue = payAtDesk - amount;
      this.balanceDueDisplayTarget.value = balanceDue.toFixed(2);

      // Calculate disbursement fields
      this.updateDisbursementFields(method, payAtDesk);
    } else {
      this.payAtDeskDisplayTarget.value = '0.00';
      this.balanceDueDisplayTarget.value = '0.00';
      if (this.hasAtDeskTarget) {
        this.atDeskTarget.value = '0.00';
      }
      this.resetDisbursementFields();
    }

    this.updateDeposit();
  }

  updateDisbursementFields(method, payAtDesk) {
    // Get extras subtotal for selected channel
    const extrasSubTotal = this.extrasValue[method] || 0;

    // Disbursement base = Pay @ Desk - Extras Subtotal
    const disbursementBase = payAtDesk - extrasSubTotal;

    // Calculate fees based on percentages
    const rcfaFee = (disbursementBase * this.rcfaPercentValue) / 100;
    const digiFee = (disbursementBase * this.digiPercentValue) / 100;
    const brandFee = (disbursementBase * this.brandPercentValue) / 100;
    const adminFee = digiFee + brandFee;

    // To Car Supplier = Pay @ Desk - Extras - RCFA Fee - Admin Fee
    const toCarSupplier = payAtDesk - extrasSubTotal - rcfaFee - adminFee;

    // Update all fields
    if (this.hasToServiceProviderTarget) {
      this.toServiceProviderTarget.value = extrasSubTotal.toFixed(2);
    }
    if (this.hasRcfaFeeTarget) {
      this.rcfaFeeTarget.value = rcfaFee.toFixed(2);
    }
    if (this.hasDigiPlatformFeeTarget) {
      this.digiPlatformFeeTarget.value = digiFee.toFixed(2);
    }
    if (this.hasBrandFeeTarget) {
      this.brandFeeTarget.value = brandFee.toFixed(2);
    }
    if (this.hasAdminFeeTarget) {
      this.adminFeeTarget.value = adminFee.toFixed(2);
    }
    if (this.hasToCarSupplierTarget) {
      this.toCarSupplierTarget.value = toCarSupplier.toFixed(2);
    }
  }

  resetDisbursementFields() {
    if (this.hasToServiceProviderTarget) {
      this.toServiceProviderTarget.value = '0.00';
    }
    if (this.hasRcfaFeeTarget) {
      this.rcfaFeeTarget.value = '0.00';
    }
    if (this.hasDigiPlatformFeeTarget) {
      this.digiPlatformFeeTarget.value = '0.00';
    }
    if (this.hasBrandFeeTarget) {
      this.brandFeeTarget.value = '0.00';
    }
    if (this.hasAdminFeeTarget) {
      this.adminFeeTarget.value = '0.00';
    }
    if (this.hasToCarSupplierTarget) {
      this.toCarSupplierTarget.value = '0.00';
    }
  }

  updateDeposit() {
    const deposit = parseFloat(this.amountInputTarget.value) || 0;
    this.depositValueTarget.value = deposit.toFixed(2);
  }

  recalculateTotal() {
    // Find all payment item total fields
    const totalFields = document.querySelectorAll('[data-payment-item-calculator-target="total"]');
    let grandTotal = 0;

    totalFields.forEach(field => {
      grandTotal += parseFloat(field.value) || 0;
    });

    this.totalValueTarget.value = grandTotal.toFixed(2);
  }
}
