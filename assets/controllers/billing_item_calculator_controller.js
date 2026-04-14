import { Controller } from '@hotwired/stimulus';

/**
 * Billing Item Calculator Controller
 *
 * Automatically calculates amountCashMur based on days * quantity * unitPrice
 *
 * Usage:
 * <tr data-controller="billing-item-calculator">
 *   <td><input data-billing-item-calculator-target="days" data-action="input->billing-item-calculator#calculate"></td>
 *   <td><input data-billing-item-calculator-target="quantity" data-action="input->billing-item-calculator#calculate"></td>
 *   <td><input data-billing-item-calculator-target="unitPrice" data-action="input->billing-item-calculator#calculate"></td>
 *   <td><input data-billing-item-calculator-target="amountCashMur" readonly></td>
 * </tr>
 */
export default class extends Controller {
  static targets = ['days', 'quantity', 'unitPrice', 'amountCashMur'];

  connect() {
    // Calculate on initial load
    this.calculate();
  }

  calculate() {
    const days = parseFloat(this.daysTarget.value) || 0;
    const quantity = parseFloat(this.quantityTarget.value) || 0;
    const unitPrice = parseFloat(this.unitPriceTarget.value) || 0;

    // Calculate: Days * Quantity * UnitPrice
    const amount = days * quantity * unitPrice;

    // Update the readonly field with 2 decimal places
    this.amountCashMurTarget.value = amount.toFixed(2);

    // Trigger a change event so that other listeners (like totals calculation) can react
    this.amountCashMurTarget.dispatchEvent(new Event('change', { bubbles: true }));
  }
}