<template>
  <div v-if="bookings.length > 0" class="mt-3">
    <h5 :class="titleClass">
      {{ title }}
    </h5>
    <div class="list-group date-change-modal__bookings-list">
      <div
        v-for="booking in bookings"
        :key="booking.reference"
        class="list-group-item"
      >
        <strong>{{ booking.reference }}</strong><br>
        <small>{{ booking.customerName }}</small><br>
        <small class="text-muted">{{ booking.period }}</small>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'BookingList',
  props: {
    bookings: {
      type: Array,
      required: true,
      default: () => [],
    },
    title: {
      type: String,
      required: true,
    },
    titleClass: {
      type: String,
      default: 'text-danger',
    },
  },
};
</script>
