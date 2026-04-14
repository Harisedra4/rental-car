<template>
  <div id="signature-pad-component">
    <div v-if="loading" class="signature-loading">
      <p><strong>Signature {{ signatureTypeLabel }}</strong></p>
      <div class="loading-spinner">
        <i class="fa fa-spinner fa-spin fa-2x"></i>
        <p class="loading-text">Loading...</p>
      </div>
    </div>

    <div v-else-if="!signatureData" class="signature-placeholder">
      <p><strong>Signature {{ signatureTypeLabel }}</strong></p>
      <button
          type="button"
          class="btn btn-primary btn-sm"
          data-toggle="modal"
          :data-target="`#signature-modal-${signatureType}`"
          @click="handlOpenSignaturePad"
      >
        <i class="fa fa-pencil"></i> Add signature
      </button>
    </div>

    <div v-else class="signature-display">
      <p><strong>Signature {{ signatureTypeLabel }}</strong></p>
      <div class="signature-image-wrapper">
        <img :src="signatureData" alt="Signature" class="signature-image" style="max-height: 100px;"/>
      </div>
      <button
          type="button"
          class="btn btn-sm btn-warning"
          data-toggle="modal"
          :data-target="`#signature-modal-${signatureType}`"
          @click="handlOpenSignaturePad"
      >
        <i class="fa fa-edit"></i> Edit signature
      </button>
    </div>

    <!-- Modal for Signature Pad -->
    <SignatureModal
      ref="signatureModal"
      :bookingRef="bookingRef"
      :signatureType="signatureType"
      :saveUrl="saveUrl"
      :getUrl="getUrl"
      :onOpenSignaturePad="openSignaturePad"
      @signature-saved="handleSignatureSaved"

    />
  </div>
</template>

<script>
import SignaturePad from 'signature_pad';
import SignatureModal from './SignatureModal.vue';
import axios from 'axios';

export default {
  name: 'SignaturePad',
  components: {
    SignatureModal
  },
  props: {
    bookingRef: {
      type: String,
      required: true,
    },
    signatureType: {
      type: String,
      required: true,
      validator: (value) => ['pickup', 'return','customer', 'representative'].includes(value),
    },
    saveUrl: {
      type: String,
      required: true,
    },
    getUrl: {
      type: String,
      required: true,
    },
  },
  data() {
    return {
      signaturePad: null,
      signatureData: null,
      saving: false,
      loading: false,
      openSignaturePad: false,

    };
  },
  computed: {
    isEmpty() {
      return this.signaturePad ? this.signaturePad.isEmpty() : true;
    },
   signatureTypeLabel() {
      switch (this.signatureType) {
        case 'pickup': return 'Pickup';
        case 'return': return 'Return';
        case 'customer': return 'Customer';
        case 'representative': return 'Representative';
        default: return this.signatureType;
      }
   },
  },
  mounted() {
    this.loadSignature();

  },
  beforeDestroy() {
    if (this.signaturePad) {
      this.signaturePad.off();
    }
    // Remove resize listener
    if (this.handleResize) {
      window.removeEventListener('resize', this.handleResize);
    }
  },
  methods: {
    handleSignatureSaved(newSignature) {
    this.signatureData = newSignature;
  },
    initSignaturePad() {
       const canvas = this.getCanvas();
      if (!canvas) {
        console.warn('Canvas element not found');
        return;
      }

      // Ensure canvas is in the DOM and visible
      if (!canvas.offsetParent) {
        console.warn('Canvas is not visible yet');
        return;
      }

      // Clear any previous signature pad
      if (this.signaturePad) {
        this.signaturePad.off();
        this.signaturePad.clear();
        this.signaturePad = null;
      }

      // Calculate responsive canvas size
      const modalBody = canvas.closest('.modal-body');
      const modalContent = canvas.closest('.modal-content');

      // Get viewport width for responsive calculation
      const viewportWidth = window.innerWidth;
      const isMobile = viewportWidth < 768;
      const isTablet = viewportWidth >= 768 && viewportWidth < 992;

      // Calculate available width with padding
      let availableWidth;
      if (modalBody) {
        const bodyPadding = 40; // Total horizontal padding
        availableWidth = Math.max(modalBody.clientWidth - bodyPadding, 300);
      } else {
        availableWidth = isMobile ? 300 : isTablet ? 500 : 600;
      }

      // Responsive height based on device
      let canvasHeight;
      if (isMobile) {
        canvasHeight = 250; // Smaller height for mobile
      } else if (isTablet) {
        canvasHeight = 350; // Medium height for tablet
      } else {
        canvasHeight = 400; // Full height for desktop
      }

      // Ensure minimum and maximum constraints
      availableWidth = Math.min(Math.max(availableWidth, 300), 800);
      canvasHeight = Math.min(Math.max(canvasHeight, 200), 500);

      // Get device pixel ratio for crisp rendering
      const dpr = window.devicePixelRatio || 1;

      // Set canvas dimensions
      canvas.width = availableWidth * dpr;
      canvas.height = canvasHeight * dpr;
      canvas.style.width = `${availableWidth}px`;
      canvas.style.height = `${canvasHeight}px`;

      const ctx = canvas.getContext('2d');
      ctx.scale(dpr, dpr);

      // Clear the canvas
      ctx.clearRect(0, 0, availableWidth, canvasHeight);

      // Initialize SignaturePad with responsive settings
      this.signaturePad = new SignaturePad(canvas, {
        backgroundColor: 'rgb(255, 255, 255)',
        penColor: 'rgb(0, 0, 0)',
        minWidth: isMobile ? 0.5 : 1,
        maxWidth: isMobile ? 2 : isTablet ? 2.5 : 3,
        throttle: isMobile ? 0 : 16, // No throttle on mobile for better responsiveness
      });

      // Enable touch support
      this.signaturePad.addEventListener('beginStroke', () => {
      });

      // If we have existing signature, load it
      if (this.signatureData) {
        // Use fromDataURL to restore the signature
        this.signaturePad.fromDataURL(this.signatureData);
      }

      // Add resize listener for window resize
      this.handleResize = () => {
        if (this.signaturePad && canvas.offsetParent) {
          // Reinitialize on resize
          this.initSignaturePad();
        }
      };
      window.addEventListener('resize', this.handleResize);
    },

    handlOpenSignaturePad() {
      return !this.openSignaturePad;
    },


    async loadSignature() {
      if (!this.bookingRef) {
        this.loading = false;
        return;
      }

      this.loading = true;
      try {
        const response = await axios.get(this.getUrl, {
          params: {type: this.signatureType},
        });
        if (response.data.success && response.data.signature) {
          this.signatureData = response.data.signature;
        }
      } catch (error) {
        console.error('Error loading signature:', error);
        // Don't show error if no signature exists yet (404 is expected)
        if (error.response && error.response.status !== 404) {
          console.warn('Error loading signature data');
        }
      } finally {
        // Add a small delay to show loading state (minimum 300ms for better UX)
        setTimeout(() => {
          this.loading = false;
        }, 300);
      }
    },
  },
};
</script>

