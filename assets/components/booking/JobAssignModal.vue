<template>
  <div
    id="jobAssignModal"
    class="modal fade"
    tabindex="-1"
    role="dialog"
  >
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            Assign Job to Representative
          </h5>
          <button
            type="button"
            class="close"
            data-dismiss="modal"
            aria-label="Close"
          >
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="job-assign-form">
            <div class="form-group">
              <label
                for="representative-select"
                class="text-bold"
              >SELECT REPRESENTATIVE</label>
              <select
                id="representative-select"
                v-model="selectedRepresentativeId"
                class="form-control select2"
                name="representativeId"
                required
              >
                <option value="">
                  SELECT REPRESENTATIVE
                </option>
                <option
                  v-for="rep in representatives"
                  :key="rep.id"
                  :value="rep.id"
                >
                  {{ rep.name }} ({{ rep.email }})
                </option>
              </select>
            </div>
            <div class="form-group">
              <label class="text-bold">SELECTED BOOKINGS</label>
              <div
                id="selected-bookings-list"
                class="list-group"
              >
                <div
                  v-for="booking in selectedBookings"
                  :key="booking.reference + booking.actionType"
                  class="list-group-item"
                >
                  <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1">
                      {{ booking.reference }}
                    </h6>
                    <small>{{ booking.actionType }}</small>
                  </div>
                  <p class="mb-1">
                    {{ booking.renterName }}
                  </p>
                  <small>{{ booking.vehicleInfo }} - {{ booking.date }} {{ booking.time }}</small>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button
            type="button"
            class="btn btn-secondary"
            data-dismiss="modal"
          >
            Cancel
          </button>
          <button
            type="button"
            class="btn btn-primary"
            :disabled="!canConfirm"
            @click="confirmAssignment"
          >
            <span v-if="loading">
              <i class="fa fa-spinner fa-spin"></i> Assigning...
            </span>
            <span v-else>
              Assign Job
            </span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'JobAssignModal',
  props: {
    representatives: {
      type: Array,
      required: true,
    },
    assignmentUrl: {
      type: String,
      required: true,
    },
    filters: {
      type: Object,
      default: () => ({}),
    },
  },
  data() {
    return {
      selectedRepresentativeId: '',
      selectedBookings: [],
      selections: [],
      loading: false,
    };
  },
  computed: {
    canConfirm() {
      return this.selectedRepresentativeId && this.selections.length > 0 && !this.loading;
    },
  },
  mounted() {
    // Initialize Select2 after modal is shown
    window.jQuery('#jobAssignModal').on('shown.bs.modal', () => {
      if (!window.jQuery('#representative-select').hasClass('select2-hidden-accessible')) {
        window.jQuery('#representative-select').select2({
          placeholder: 'SELECT REPRESENTATIVE',
          allowClear: true,
          width: '100%',
          language: {
            noResults: function () {
              return 'No representatives found';
            },
            searching: function () {
              return 'Searching...';
            },
          },
          dropdownParent: window.jQuery('#jobAssignModal'),
        });

        // Sync Select2 with Vue
        window.jQuery('#representative-select').on('change', (e) => {
          this.selectedRepresentativeId = e.target.value;
        });
      }
    });

    // Cleanup Select2 when modal is hidden
    window.jQuery('#jobAssignModal').on('hidden.bs.modal', () => {
      this.reset();
    });
  },
  methods: {
    show(data) {
      this.selections = data.selections || [];
      this.selectedBookings = this.extractBookingInfo(data.selections);
      this.selectedRepresentativeId = '';

      // Reset Select2
      if (window.jQuery('#representative-select').hasClass('select2-hidden-accessible')) {
        window.jQuery('#representative-select').val('').trigger('change');
      }

      // Show modal
      window.jQuery('#jobAssignModal').modal('show');
    },
    extractBookingInfo(selections) {
      const bookings = [];

      selections.forEach((sel) => {
        const row = window.jQuery('tr')
          .has(`input.form-check-input[value="${sel.reference}"][data-action-type="${sel.actionType}"]`);

        if (row.length > 0) {
          const renterName = row.find('.renter').text().trim();
          const reference = row.find('.reference').text().trim();
          const vehicleMake = row.find('.vehicle-make').text().trim();
          const vehicleNumber = row.find('.vehicle-number').text().trim();
          const date = row.find('.date').text().trim();
          const time = row.find('.time').text().trim();

          bookings.push({
            reference: reference || sel.reference,
            actionType: sel.actionType,
            renterName,
            vehicleInfo: `${vehicleMake} - ${vehicleNumber}`,
            date,
            time,
          });
        }
      });

      return bookings;
    },
    async confirmAssignment() {
      if (!this.canConfirm) {
        alert('Please select a representative');
        return;
      }

      this.loading = true;

      // Group selections by reference: { "REF1": ["Pickup", "Return"], "REF2": ["Pickup"] }
      const assignmentsByReference = {};
      this.selections.forEach((sel) => {
        if (!assignmentsByReference[sel.reference]) {
          assignmentsByReference[sel.reference] = [];
        }
        assignmentsByReference[sel.reference].push(sel.actionType);
      });

      // Prepare JSON payload
      const payload = {
        representativeId: this.selectedRepresentativeId,
        assignments: assignmentsByReference,
        filters: this.filters,
      };

      try {
        const response = await axios.post(this.assignmentUrl, payload, {
          headers: {
            'Content-Type': 'application/json',
          },
        });

        // Close modal
        window.jQuery('#jobAssignModal').modal('hide');

        window.location.reload();
      } catch (error) {
        console.error('Error assigning job:', error);
        alert(error.response?.data?.message || 'An error occurred while assigning the job. Please try again.');
      } finally {
        this.loading = false;
      }
    },
    reset() {
      this.selectedRepresentativeId = '';
      this.selectedBookings = [];
      this.selections = [];
    },
  },
};
</script>

<style scoped>
.mb-1 {
  margin-bottom: 0.25rem;
}
</style>