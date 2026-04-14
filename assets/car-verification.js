import Vue from 'vue';
import axios from 'axios';
import PhotoUploader from './components/booking/PhotoUploader.vue';

new Vue({
  el: '#car-verification-app',
  components: {
    PhotoUploader,
  },
  mounted() {
    const form = this.$el.querySelector('form');
    if (!form) return;
    form.addEventListener('submit', this.handleSubmit);
  },
  beforeDestroy() {
    const form = this.$el.querySelector('form');
    if (form) form.removeEventListener('submit', this.handleSubmit);
  },
  methods: {
    handleSubmit(event) {
      event.preventDefault();
      const form = event.target;
      const uploadUrl = this.$el.dataset.uploadUrl;
      if (!uploadUrl) {
        form.submit();
        return;
      }

      const photoUploader = this.$children.find((c) => c.$options.name === 'PhotoUploader');
      const files = photoUploader ? photoUploader.getPendingFiles() : [];
      if (!files || files.length === 0) {
        form.submit();
        return;
      }

      const submitBtn = form.querySelector('button[type="submit"]');
      const originalText = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Upload en cours…';
      }

      const uploadOne = (file) => {
        const formData = new FormData();
        formData.append('photo', file);
        return axios.post(uploadUrl, formData, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
        }).then((res) => res.data.filename);
      };

      Promise.all(files.map(uploadOne))
        .then((filenames) => {
          const hiddenInput = form.querySelector('input.uploaded-file-names-hidden');
          if (hiddenInput) {
            hiddenInput.value = filenames.join(',');
          }
          form.submit();
        })
        .catch((err) => {
          const message = (err.response && err.response.data && err.response.data.error) || err.message || 'Erreur lors de l’upload.';
          alert(message);
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
          }
        });
    },
  },
});
