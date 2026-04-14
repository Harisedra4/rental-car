<template>
	<div
		id="dateChangeModal"
		class="modal fade"
		tabindex="-1"
		role="dialog"
	>
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<button
						type="button"
						class="close"
						data-dismiss="modal"
						aria-label="Close"
					>
						<span aria-hidden="true">&times;</span>
					</button>
					<h4 class="modal-title">
						Date Change Confirmation
					</h4>
				</div>

				<div class="modal-body">
					<!-- Booking info -->
					<div class="alert alert-info date-change-modal__info">
						<strong>Booking:</strong> {{ bookingReference }}<br>
						<strong>Current Vehicle:</strong> {{ vehicleInfo }}
					</div>

					<!-- PICKUP SECTION -->
					<PickupDateSection
						v-if="showPickupSection"
						:key="'pickup-' + modalKey"
						ref="pickupSection"
						:vehicle-id="vehicleId"
						:booking-reference="bookingReference"
						:new-start-date="newStartDate"
						:new-end-date="newEndDate"
						@change="onPickupChange"
						@error="onError"
					/>

					<!-- Message when return section is hidden due to pickup overlap -->
					<div
						v-if="changeType === 'both' && pickupResult && pickupResult.hasOverlapWithPast"
						class="alert alert-info mt-3"
					>
						<strong>ℹ️ Return Date Change</strong><br>
						Since this booking will be unassigned from its vehicle due to the pickup date overlap,
						the return date change will not affect vehicle assignments.
					</div>

					<!-- Separator for 'both' scenario -->
					<hr v-if="changeType === 'both' && showReturnSection" class="date-change-modal__separator">

					<!-- RETURN SECTION -->
					<ReturnDateSection
						v-if="showReturnSection"
						:key="'return-' + modalKey"
						ref="returnSection"
						:show-title="changeType === 'both'"
						:hide-radio-buttons="showSingleRadioForBoth"
						:vehicle-id="vehicleId"
						:booking-reference="bookingReference"
						:new-start-date="newStartDate"
						:new-end-date="newEndDate"
						:is-checked-out="isCheckedOut"
						@change="onReturnChange"
						@error="onError"
					/>
				</div>

				<div class="modal-footer">
					<button
						type="button"
						class="btn btn-default"
						data-dismiss="modal"
					>
						Cancel
					</button>
					<button
						type="button"
						class="btn btn-primary"
						:disabled="!canConfirm"
						@click="confirm"
					>
						Confirm Change
					</button>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
import PickupDateSection from './PickupDateSection.vue';
import ReturnDateSection from './ReturnDateSection.vue';

export default {
	name: 'DateChangeModal',
	components: {
		PickupDateSection,
		ReturnDateSection,
	},
	props: {
		formName: {
			type: String,
			required: true,
		},
		initialBookingReference: {
			type: String,
			default: '',
		},
		initialVehicleInfo: {
			type: String,
			default: 'N/A',
		},
	},
	data() {
		return {
			// Modal data
			bookingReference: this.initialBookingReference,
			vehicleInfo: this.initialVehicleInfo,
			changeType: '', // 'pickup', 'return', or 'both'
			isCheckedOut: false,

			// API request params
			vehicleId: null,
			newStartDate: null,
			newEndDate: null,

			// Results from child components
			pickupResult: null,
			returnResult: null,

			// Key to force component recreation
			modalKey: 0,
		};
	},
	computed: {
		showPickupSection() {
			return this.changeType === 'pickup' || this.changeType === 'both';
		},
		showReturnSection() {
			// Don't show return section if pickup has past overlap (current booking will be unassigned anyway)
			const pickupHasPastOverlap = this.pickupResult?.hasOverlapWithPast || false;

			if (pickupHasPastOverlap) {
				return false;
			}

			return this.changeType === 'return' || this.changeType === 'both';
		},
		showSingleRadioForBoth() {
			// When both dates change without overlaps, show radio buttons only once
			if (this.changeType !== 'both') return false;

			const pickupHasOverlap = this.pickupResult?.hasOverlapWithPast || false;
			const returnHasOverlap = this.returnResult?.hasOverlap || false;

			// Only show single radio if neither has overlaps
			return !pickupHasOverlap && !returnHasOverlap;
		},
		canConfirm() {
			// Check pickup section validity
			if (this.showPickupSection && this.pickupResult && !this.pickupResult.isValid) {
				return false;
			}

			// Check return section validity
			if (this.showReturnSection && this.returnResult && !this.returnResult.isValid) {
				return false;
			}

			// If sections are still loading (no results yet), disable confirm
			if (this.showPickupSection && !this.pickupResult) {
				return false;
			}

			if (this.showReturnSection && !this.returnResult) {
				return false;
			}

			return true;
		},
	},
	mounted() {
		// Listen for modal close event to cleanup
		window.jQuery('#dateChangeModal').on('hidden.bs.modal', () => {
			this.cleanupModal();
		});
	},
	beforeDestroy() {
		// Remove event listener
		window.jQuery('#dateChangeModal').off('hidden.bs.modal');
	},
	methods: {
		show(data) {
			// Increment key to force component recreation
			this.modalKey += 1;

			// Set modal data
			this.bookingReference = data.bookingReference;
			this.vehicleInfo = data.vehicleInfo;
			this.isCheckedOut = data.isCheckedOut || false;
			this.changeType = data.changeType || 'return';

			// Set request params
			this.vehicleId = data.vehicleId;
			this.newStartDate = data.newStartDate;
			this.newEndDate = data.newEndDate;

			// Reset results
			this.pickupResult = null;
			this.returnResult = null;

			// Show modal
			window.jQuery('#dateChangeModal').modal('show');
		},

		cleanupModal() {
			// Reset state when modal closes
			this.pickupResult = null;
			this.returnResult = null;
		},

		onPickupChange(result) {
			this.pickupResult = result;
		},

		onReturnChange(result) {
			this.returnResult = result;
		},

		onError(error) {
			console.error('Section error:', error);
			alert('Error checking reservations. Please try again.');
			window.jQuery('#dateChangeModal').modal('hide');
		},

		confirm() {
			// Determine final user choice
			let finalChoice = 'maintain';
			let hasPastOverlap = false;

			if (this.returnResult) {
				if (this.returnResult.userChoice) {
					finalChoice = this.returnResult.userChoice;
				}
				// If return has overlap, force unassign
				if (this.returnResult.hasOverlap) {
					finalChoice = 'unassign';
				}
			}

			if (this.pickupResult) {
				hasPastOverlap = this.pickupResult.hasOverlapWithPast;
				if (this.pickupResult.userChoice) {
					finalChoice = this.pickupResult.userChoice;
				}
			}

			// Find the form
			const form = document.querySelector(`form[name="${this.formName}"]`);

			if (!form) {
				console.error(`Form not found with name: ${this.formName}`);
				alert('Error: Form not found. Please refresh the page and try again.');
				return;
			}

			// Add hidden inputs
			this.addHiddenInput(form, 'user_date_change_choice', finalChoice);
			this.addHiddenInput(form, 'date_change_type', this.changeType);

			if (hasPastOverlap) {
				this.addHiddenInput(form, 'has_past_overlap', '1');
			}

			console.log('Hidden inputs added:', {
				user_date_change_choice: form.querySelector('input[name="user_date_change_choice"]')?.value,
				date_change_type: form.querySelector('input[name="date_change_type"]')?.value,
				has_past_overlap: form.querySelector('input[name="has_past_overlap"]')?.value,
			});

			// Set global flag
			window.dateChangeConfirmed = true;

			// Close modal and submit form
			window.jQuery('#dateChangeModal').modal('hide');
			form.submit();
		},

		addHiddenInput(form, name, value) {
			const existing = form.querySelector(`input[name="${name}"]`);
			if (existing) {
				existing.value = value;
			} else {
				const input = document.createElement('input');
				input.type = 'hidden';
				input.name = name;
				input.value = value;
				form.appendChild(input);
			}
		},
	},
};
</script>

<style src="../../styles/date-change-modal.css"></style>
