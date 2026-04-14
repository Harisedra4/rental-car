import Vue from 'vue';
import './bootstrap'; // Import Stimulus bootstrap
import DateChangeModal from './components/booking/DateChangeModal.vue';

// Create Vue instance for the date change modal
document.addEventListener('DOMContentLoaded', () => {
  const appElement = document.getElementById('date-change-modal-app');

  if (!appElement) {
    console.warn('Date change modal app element not found');
    return;
  }

  // Read data from data attributes
  const formName = appElement.dataset.formName;
  const bookingReference = appElement.dataset.bookingReference;
  const isCarAssigned = appElement.dataset.isCarAssigned === 'true';
  const isCheckedOut = appElement.dataset.isCheckedOut === 'true';
  const vehicleId = appElement.dataset.vehicleId ? parseInt(appElement.dataset.vehicleId, 10) : null;
  const vehicleInfo = appElement.dataset.vehicleInfo || 'N/A';

  const modalApp = new Vue({
    el: '#date-change-modal-app',
    components: {
      DateChangeModal,
    },
    data() {
      return {
        formName,
        bookingReference,
        isCarAssigned,
        isCheckedOut,
        vehicleId,
        vehicleInfo,
      };
    },
    mounted() {
      // Expose show method globally for easy access
      window.showDateChangeModal = (data) => {
        this.$refs.dateChangeModal.show(data);
      };
    },
    template: `
      <DateChangeModal
        ref="dateChangeModal"
        :form-name="formName"
        :initial-booking-reference="bookingReference"
        :initial-vehicle-info="vehicleInfo"
      />
    `,
  });
});