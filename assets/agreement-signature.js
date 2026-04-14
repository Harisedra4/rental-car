import Vue from 'vue';
import SignaturePad from './components/booking/SignaturePad.vue';

function initSignaturePad(elementId) {
  const el = document.getElementById(elementId);
  if (!el) return;

  new Vue({
    el: `#${elementId}`,
    components: { SignaturePad },
    data() {
      return {
        bookingRef: el.dataset.bookingRef,
        signatureType: el.dataset.signatureType,
        saveUrl: el.dataset.saveUrl,
        getUrl: el.dataset.getUrl,
      };
    },
    template: `
      <SignaturePad
        :booking-ref="bookingRef"
        :signature-type="signatureType"
        :save-url="saveUrl"
        :get-url="getUrl"
      />
    `,
  });
}


document.addEventListener('DOMContentLoaded', () => {
  initSignaturePad('agreement-signature-pickup-app');
  initSignaturePad('agreement-signature-return-app');
});