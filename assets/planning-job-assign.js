import Vue from 'vue';
import JobAssignModal from './components/booking/JobAssignModal.vue';

// Create Vue instance for the job assignment modal
document.addEventListener('DOMContentLoaded', () => {
  const appElement = document.getElementById('job-assign-modal-app');

  if (!appElement) {
    console.warn('Job assign modal app element not found');
    return;
  }

  // Read data from data attributes
  const representatives = JSON.parse(appElement.dataset.representatives || '[]');
  const assignmentUrl = appElement.dataset.assignmentUrl;
  const filters = JSON.parse(appElement.dataset.filters || '{}');
  console.log('Job assign modal app element data:', appElement.dataset)
  console.log([representatives, assignmentUrl, filters, appElement.dataset])
  const modalApp = new Vue({
    el: '#job-assign-modal-app',
    components: {
      JobAssignModal,
    },
    data() {
      return {
        representatives,
        assignmentUrl,
        filters,
      };
    },
    mounted() {
      // Expose show method globally for easy access
      window.showJobAssignModal = (data) => {
        this.$refs.jobAssignModal.show(data);
      };
    },
    template: `
      <JobAssignModal
        ref="jobAssignModal"
        :representatives="representatives"
        :assignment-url="assignmentUrl"
        :filters="filters"
      />
    `,
  });
});