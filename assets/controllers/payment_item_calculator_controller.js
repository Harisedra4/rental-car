import { Controller } from '@hotwired/stimulus';

/**
 * Payment Item Calculator Controller
 *
 * Calculates total amount for each payment item (rate * quantity = total)
 * and dispatches an event to trigger total recalculation
 *
 * Usage:
 * <tr data-controller="payment-item-calculator">
 *   <td><input data-payment-item-calculator-target="rate" data-action="input->payment-item-calculator#calculate"></td>
 *   <td><input data-payment-item-calculator-target="quantity" data-action="input->payment-item-calculator#calculate"></td>
 *   <td><input data-payment-item-calculator-target="total" readonly></td>
 * </tr>
 */
export default class extends Controller {
  static targets = ['rate', 'quantity', 'total'];

  connect() {
    this.calculate();
  }

  calculate() {
    const rate = parseFloat(this.rateTarget.value) || 0;
    const quantity = parseFloat(this.quantityTarget.value) || 0;

    const total = rate * quantity;

    this.totalTarget.value = total.toFixed(2);

    // Dispatch event to notify parent controller
    this.dispatch('calculated', { detail: { total } });
  }
}
