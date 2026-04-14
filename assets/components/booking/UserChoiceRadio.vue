<template>
  <div class="mt-3">
    <h5>{{ message }}</h5>
    <div class="radio">
      <label>
        <input
          :value="maintainValue"
          type="radio"
          :checked="value === maintainValue"
          @change="$emit('input', maintainValue)"
        >
        <strong>Maintain future bookings</strong> - Keep the vehicle assigned to all future reservations
      </label>
    </div>
    <div class="radio">
      <label>
        <input
          :value="unassignValue"
          type="radio"
          :checked="value === unassignValue"
          @change="$emit('input', unassignValue)"
        >
        <strong>Unassign future bookings</strong> - Remove the vehicle from all future reservations
      </label>
    </div>
  </div>
</template>

<script>
export default {
  name: 'UserChoiceRadio',
  props: {
    value: {
      type: String,
      required: true,
    },
    message: {
      type: String,
      default: 'What would you like to do?',
    },
    maintainValue: {
      type: String,
      default: 'maintain',
    },
    unassignValue: {
      type: String,
      default: 'unassign',
    },
  },
};
</script>
