<template>
  <div class="return-section">
    <h4 v-if="showTitle" class="section-title">Return Date Change</h4>

    <!-- Loading state -->
    <div v-if="loading" class="text-center">
      <i class="fa fa-spinner fa-spin" />
      <p>Checking future reservations...</p>
    </div>

    <template v-else>
      <!-- Return scenario message -->
      <div
        v-if="message"
        :class="`alert alert-${message.type}`"
        v-html="message.html"
      />

      <!-- Affected FUTURE bookings list -->
      <BookingList
        :bookings="affectedBookings"
        title="Affected Future Bookings:"
        title-class="text-danger"
      />

      <!-- Radio buttons for user choice -->
      <UserChoiceRadio
        v-if="showRadioButtons"
        v-model="localUserChoice"
        message="There are future bookings not overlapping with the new date range. What would you like to do?"
      />

      <!-- Checkbox for mandatory unassignment -->
      <div v-if="showCheckbox" class="mt-3">
        <div class="checkbox">
          <label>
            <input
              v-model="localConfirmCheckbox"
              type="checkbox"
              required
            >
            I understand that future bookings will be automatically unassigned
          </label>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import axios from 'axios';
import BookingList from './BookingList.vue';
import UserChoiceRadio from './UserChoiceRadio.vue';

export default {
  name: 'ReturnDateSection',
  components: {
    BookingList,
    UserChoiceRadio,
  },
  props: {
    showTitle: {
      type: Boolean,
      default: false,
    },
    hideRadioButtons: {
      type: Boolean,
      default: false,
    },
    vehicleId: {
      type: [Number, String],
      required: true,
    },
    bookingReference: {
      type: String,
      required: true,
    },
    newStartDate: {
      type: String,
      required: true,
    },
    newEndDate: {
      type: String,
      required: true,
    },
    isCheckedOut: {
      type: Boolean,
      default: false,
    },
    userChoice: {
      type: String,
      default: 'maintain',
    },
    confirmCheckbox: {
      type: Boolean,
      default: false,
    },
  },
  data() {
    return {
      loading: false,
      hasFutureReservations: false,
      hasOverlap: false,
      affectedBookings: [],
      localUserChoice: this.userChoice,
      localConfirmCheckbox: this.confirmCheckbox,
    };
  },
  computed: {
    showCheckbox() {
      return this.hasOverlap;
    },
    showRadioButtons() {
      // Don't show if parent says to hide (when both dates change without overlaps)
      if (this.hideRadioButtons) {
        return false;
      }
      return !this.hasOverlap && this.hasFutureReservations;
    },
    message() {
      // Return Date change, Not Checked Out, Has Future Reservations, HAS Overlap
      if (!this.isCheckedOut && this.hasOverlap) {
        return {
          type: 'warning',
          html: '<strong>⚠️ Date Overlap Detected</strong><br>Changing the return date will cause overlaps with future reservations. The vehicle will be automatically unassigned from all future bookings.',
        };
      }

      // Return Date change, Not Checked Out, Has Future Reservations, NO Overlap
      if (!this.isCheckedOut && this.hasFutureReservations) {
        return {
          type: 'info',
          html: '<strong>ℹ️ Return Date Change</strong><br>You are changing the return date. The vehicle has future reservations but no overlaps will occur.',
        };
      }

      // Return Date change, IS Checked Out, Has Future Reservations, HAS Overlap
      if (this.isCheckedOut && this.hasOverlap) {
        return {
          type: 'warning',
          html: '<strong>⚠️ Date Overlap Detected (Checked Out)</strong><br>This booking has been checked out. Changing the return date will cause overlaps with future reservations. The current vehicle assignment will remain intact, but future bookings will be automatically unassigned.',
        };
      }

      return null;
    },
    isValid() {
      // If overlap detected, checkbox must be checked
      if (this.showCheckbox && !this.localConfirmCheckbox) {
        return false;
      }
      return true;
    },
    result() {
      return {
        hasFutureReservations: this.hasFutureReservations,
        hasOverlap: this.hasOverlap,
        affectedBookings: this.affectedBookings,
        userChoice: this.localUserChoice,
        confirmCheckbox: this.localConfirmCheckbox,
        isValid: this.isValid,
      };
    },
  },
  watch: {
    localUserChoice(newValue) {
      this.$emit('update:userChoice', newValue);
      this.$emit('change', this.result);
    },
    localConfirmCheckbox(newValue) {
      this.$emit('update:confirmCheckbox', newValue);
      this.$emit('change', this.result);
    },
    result: {
      handler(newValue) {
        this.$emit('change', newValue);
      },
      deep: true,
    },
  },
  async mounted() {
    await this.checkFutureReservations();
  },
  methods: {
    async checkFutureReservations() {
      this.loading = true;

      try {
        const response = await axios.get('/booking/manual/check-future-reservations', {
          params: {
            vehicleId: this.vehicleId,
            bookingReference: this.bookingReference,
            newStartDate: this.newStartDate,
            newEndDate: this.newEndDate,
            isCheckedOut: this.isCheckedOut,
          },
        });

        this.hasFutureReservations = response.data.hasFutureReservations || false;
        this.hasOverlap = response.data.hasOverlap || false;
        this.affectedBookings = response.data.affectedBookings || [];

        // Emit initial result
        this.$emit('change', this.result);
      } catch (error) {
        console.error('Error checking future reservations:', error);
        this.$emit('error', error);
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>
