import Vue from 'vue';
import SignatureModal from './components/booking/SignatureModal.vue';


function initSignatureModal(elementId) {
  const el = document.getElementById(elementId);
  if (!el) return;

  new Vue({
    el: `#${elementId}`,
    components: { SignatureModal },
    data() {
      return {
        bookingRef: el.dataset.bookingRef,
        signatureType: el.dataset.signatureType,
        saveUrl: el.dataset.saveUrl,
        getUrl: el.dataset.getUrl,
        classModal: el.dataset.classModal,
        onOpenSignaturePad: el.dataset.onOpenSignaturePad === 'true',
        closeHidden: el.dataset.closeHidden === 'true',
        cancelVif: el.dataset.cancelVif === 'true',
        saveHidden: el.dataset.saveHidden === 'true',
      };
    },
    template: `
      <SignatureModal
        :booking-ref="bookingRef"
        :signature-type="signatureType"
        :save-url="saveUrl"
        :get-url="getUrl"
        :class-modal="classModal"
        :on-open-signature-pad="onOpenSignaturePad"
        :close-hidden="closeHidden"
        :cancel-vif="cancelVif"
        :save-hidden="saveHidden"
      />
    `,
  });
}


document.addEventListener('DOMContentLoaded', () => {
  initSignatureModal('incident-signature-customer-app');
  initSignatureModal('incident-signature-representative-app');
});
document.getElementById('global-save-btn').addEventListener('click', async () => {
    window.dispatchEvent(new Event('save-all-signatures'));
});