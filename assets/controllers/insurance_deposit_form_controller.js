import { Controller } from '@hotwired/stimulus';

/**
 * Insurance Deposit Form Controller
 *
 * Manages insurance deposit calculations:
 * - Shows/hides claimed amount field based on claim status
 * - Calculates amount released based on pre-auth and claimed amount
 * - Handles payment method selection
 *
 * Usage:
 * <div data-controller="insurance-deposit-form"
 *      data-insurance-deposit-form-billing-deposit-value="1500"
 *      data-insurance-deposit-form-is-checked-in-value="false">
 *   ...
 * </div>
 */
export default class extends Controller {
  static targets = [
    'noClaimRadio',
    'claimRadio',
    'isClaimedCheckbox',
    'claimedAmountContainer',
    'claimedAmountInput',
    'paymentMethodSelect',
    'preAuthorisedInput',
    'releasedAmountInput'
  ];

  static values = {
    billingDeposit: Number,
    isCheckedIn: Boolean
  };

  connect() {
    this.handleClaimToggle();
    this.calculateAmountReleased();
  }

  onClaimRadioChange() {
    this.handleClaimToggle();
  }

  onPaymentMethodChange() {
    this.calculateAmountReleased();
  }

  onPreAuthorisedChange() {
    this.calculateAmountReleased();
  }

  onClaimedAmountChange() {
    this.calculateAmountReleased();
  }

  handleClaimToggle() {
    const isClaimChecked = this.claimRadioTarget.checked;
    const isNoClaimChecked = this.noClaimRadioTarget.checked;

    if (isClaimChecked) {
      this.noClaimRadioTarget.checked = false;
      this.claimedAmountContainerTarget.style.display = 'block';
      this.isClaimedCheckboxTarget.checked = true;
    } else if (isNoClaimChecked) {
      this.claimRadioTarget.checked = false;
      this.claimedAmountContainerTarget.style.display = 'none';
      this.claimedAmountInputTarget.value = 0;
      this.isClaimedCheckboxTarget.checked = false;
    } else {
      this.claimedAmountContainerTarget.style.display = 'none';
      this.isClaimedCheckboxTarget.checked = false;
    }

    this.calculateAmountReleased();
  }

  calculateAmountReleased() {
    const claimedAmount = parseFloat(this.claimedAmountInputTarget.value) || 0;
    const method = this.paymentMethodSelectTarget.value;
    const preAuthField = this.preAuthorisedInputTarget;

    // Disable styling if checked in
    if (this.isCheckedInValue) {
      this.paymentMethodSelectTarget.style.pointerEvents = 'none';
      this.paymentMethodSelectTarget.style.backgroundColor = '#eee';
    }

    if (method !== '') {
      // Enable pre-auth field
      preAuthField.disabled = false;

      // Initialize with billing deposit if empty or zero
      if (!preAuthField.value || parseFloat(preAuthField.value) === 0) {
        preAuthField.value = this.billingDepositValue;
      }

      const preAuthAmount = parseFloat(preAuthField.value) || 0;

      // Calculate released amount
      if (this.isCheckedInValue) {
        let released;

        if (this.claimRadioTarget.checked) {
          released = preAuthAmount - claimedAmount;
        } else if (this.noClaimRadioTarget.checked) {
          released = preAuthAmount;
        } else {
          released = preAuthAmount;
        }

        this.releasedAmountInputTarget.value = released.toFixed(2);
      }
    } else {
      // No payment method selected
      preAuthField.value = 0;
      preAuthField.disabled = true;
      this.releasedAmountInputTarget.value = 0;
    }
  }
}
