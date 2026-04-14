<template>
  <div class="pickup-section">
    <h4 class="section-title">Pickup Date Change</h4>

    <!-- Loading state -->
    <div v-if="loading" class="text-center">
      <i class="fa fa-spinner fa-spin" />
      <p>Checking past reservations...</p>
    </div>

    <template v-else>
      <!-- Pickup scenario message -->
      <div
        v-if="message"
        :class="`alert alert-${message.type}`"
        v-html="message.html"
      />

      <!-- Affected PAST bookings list -->
      <BookingList
        :bookings="affectedPastBookings"
        title="Affected Past Bookings:"
        title-class="text-danger"
      />

      <!-- Checkbox for mandatory unassignment of current booking (past overlap) -->
      <div v-if="showCheckbox" class="mt-3">
        <div class="checkbox">
          <label>
            <input
              v-model="localConfirmCheckbox"
              type="checkbox"
              required
            >
            I understand that this booking will be automatically unassigned from its current vehicle
          </label>
        </div>
      </div>

      <!-- Radio buttons for future reservations -->
      <UserChoiceRadio
        v-if="showRadioButtons"
        v-model="localUserChoice"
        message="There are future bookings for this vehicle. What would you like to do?"
      />

      <!-- Future bookings list -->
      <BookingList
        :bookings="affectedFutureBookings"
        title="Future Bookings for This Vehicle:"
        title-class="text-info"
      />
    </template>
  </div>
</template>

<script>
import axios from 'axios';
import BookingList from './BookingList.vue';
import UserChoiceRadio from './UserChoiceRadio.vue';

export default {
  name: 'PickupDateSection',
  components: {
    BookingList,
    UserChoiceRadio,
  },
  props: {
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
      hasOverlapWithPast: false,
      affectedPastBookings: [],
      hasFutureReservations: false,
      affectedFutureBookings: [],
      localUserChoice: this.userChoice,
      localConfirmCheckbox: this.confirmCheckbox,
    };
  },
  computed: {
    showCheckbox() {
      return this.hasOverlapWithPast;
    },
    showRadioButtons() {
      return this.hasFutureReservations;
    },
    message() {
      if (this.hasOverlapWithPast) {
        return {
          type: 'warning',
          html: '<strong>⚠️ Overlap with Past Reservation Detected</strong><br>Changing the pickup date will cause an overlap with a past reservation. This booking will be automatically unassigned from its current vehicle.',
        };
      }

      if (this.hasFutureReservations) {
        return {
          type: 'info',
          html: '<strong>ℹ️ Pickup Date Change</strong><br>No overlap with past reservations detected. <br> However, this vehicle has future bookings - please choose what to do with them below.',
        };
      }

      return {
        type: 'info',
        html: '<strong>ℹ️ Pickup Date Change</strong><br>No past reservations affected. <br> No future reservations on this vehicle.',
      };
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
        hasOverlapWithPast: this.hasOverlapWithPast,
        affectedPastBookings: this.affectedPastBookings,
        hasFutureReservations: this.hasFutureReservations,
        affectedFutureBookings: this.affectedFutureBookings,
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
    await this.checkPastReservations();
  },
  methods: {
    async checkPastReservations() {
      this.loading = true;

      try {
        const response = await axios.get('/booking/manual/check-past-reservations', {
          params: {
            vehicleId: this.vehicleId,
            bookingReference: this.bookingReference,
            newStartDate: this.newStartDate,
            newEndDate: this.newEndDate,
          },
        });

		  console.log('PickupDateSection API response:', response.data);

        this.hasOverlapWithPast = response.data.hasOverlapWithPast || false;
        this.affectedPastBookings = response.data.affectedPastBookings || [];
        this.hasFutureReservations = response.data.hasFutureReservations || false;
        this.affectedFutureBookings = response.data.affectedFutureBookings || [];

        // Debug log
        console.log('PickupDateSection API response:', {
          hasOverlapWithPast: this.hasOverlapWithPast,
          affectedPastBookings: this.affectedPastBookings,
          hasFutureReservations: this.hasFutureReservations,
          affectedFutureBookings: this.affectedFutureBookings,
          showRadioButtons: this.showRadioButtons,
        });

        // Emit initial result
        this.$emit('change', this.result);
      } catch (error) {
        console.error('Error checking past reservations:', error);
        this.$emit('error', error);
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>
