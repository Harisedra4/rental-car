<template>
   <div
        :class="classModal"
        :id="`signature-modal-${signatureType}`"
        tabindex="-1"
        role="dialog"
        aria-labelledby="signatureModalLabel"
        data-backdrop="static"
        data-keyboard="false"
        ref="signatureModal"
    >

      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="signatureModalLabel">
              Signature {{ signatureTypeLabel }}
            </h5>
            <button
                type="button"
                class="close"
                data-dismiss="modal"
                aria-label="Close"
                :hidden="closeHidden"
            >
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="signature-pad-container">
              <div class="signature-pad-header">
                <p class="text-muted">Please sign in the area below</p>
                <button
                    type="button"
                    class="btn btn-sm btn-secondary"
                    @click="clearSignature"
                >
                  <i class="fa fa-eraser"></i> Delete
                </button>
              </div>
              <div class="signature-pad-wrapper"
                   style="border: darkgray 1px solid !important; border-radius: 8px; margin-top: 10px;">
                <canvas
                    ref="signatureCanvas"
                    class="signature-canvas"
                ></canvas>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button
                v-if="cancelVif"
                type="button"
                class="btn btn-secondary"
                data-dismiss="modal"
                @click="cancelSignature"
            >
              Cancel
            </button>
            <div
                :hidden="saveHidden"
            >
                <button
                  type="button"
                  class="btn btn-primary"
                  :disabled="isEmpty || saving"
                  @click="saveSignature"
                >
                  <span v-if="saving">
                    <i class="fa fa-spinner fa-spin"></i> Registration...
                  </span>
                  <span v-else>
                    <i class="fa fa-save"></i> Save
                  </span>
                </button>
            </div>
            <button
                v-if="['pickup', 'return'].includes(signatureType)"
                type="button"
                class="btn btn-primary"
                :disabled="isEmpty || saving"
                @click="saveAndSendSignature"
            >
              <span v-if="saving">
                <i class="fa fa-spinner fa-spin"></i> sending...
              </span>
              <span v-else>
                <i class="fa fa-save"></i> Send and Save
              </span>
            </button>
          </div>
        </div>

    </div>
   </div>

</template>

<script>
import SignaturePad from 'signature_pad';
import axios from 'axios';

export default {
  name: 'SignatureModal',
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
    classModal:{
      type: String,
      default: 'modal fade',
    },
    onOpenSignaturePad: {
      type: Boolean,
      default: false
    },
    closeHidden: {
      type: Boolean,
      default: false
    },
    saveHidden: {
      type: Boolean,
      default: false
    },
    cancelVif: {
      type: Boolean,
      default: true
    }
  },
  data() {
    return {
      signaturePad: null,
      signatureData: null,
      saving: false,
      loading: false,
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
  watch: {
    onOpenSignaturePad(newVal) {
      if (newVal) {
        this.openSignaturePad();
      }
    }
  },
  mounted() {
    this.loadSignature();
    this.setupModalEvents();
    if (this.onOpenSignaturePad) {
      this.openSignaturePad();
    }
    window.addEventListener('save-all-signatures', this.handleGlobalSave);

  },
  beforeDestroy() {
    window.removeEventListener('save-all-signatures', this.handleGlobalSave);
    if (this.signaturePad) {
      this.signaturePad.off();
    }
    // Remove resize listener
    if (this.handleResize) {
      window.removeEventListener('resize', this.handleResize);
    }
  },
  methods: {
    async handleGlobalSave() {
      await this.saveSignature();
    },
     getCanvas() {
        return this.$refs.signatureCanvas;
     },
    openSignaturePad() {
      // Wait for modal to be shown before initializing canvas
      this.$nextTick(() => {
        const modalElement = document.getElementById(`signature-modal-${this.signatureType}`);
        if (modalElement) {
          // Function to initialize when modal is shown
          const initializeCanvas = () => {
            // Wait a bit more to ensure modal is fully rendered
            setTimeout(() => {
              this.initSignaturePad();
            }, 200);
          };

          // Listen for Bootstrap 4/5 modal shown event
          const handleShownBS4 = () => {
            initializeCanvas();
            modalElement.removeEventListener('shown.bs.modal', handleShownBS4);
          };
          modalElement.addEventListener('shown.bs.modal', handleShownBS4);

          // Listen for Bootstrap 3 modal shown event
          const handleShownBS3 = () => {
            initializeCanvas();
            if (window.jQuery) {
              window.jQuery(modalElement).off('shown.bs.modal', handleShownBS3);
            }
          };
          if (window.jQuery) {
            window.jQuery(modalElement).on('shown.bs.modal', handleShownBS3);
          }

          // If modal is already shown (Bootstrap 3), initialize immediately
          if (window.jQuery && window.jQuery(modalElement).hasClass('in')) {
            initializeCanvas();
          }

          // Fallback: if modal is already visible, initialize after a delay
          setTimeout(() => {
            if (modalElement.offsetParent !== null) {
              // Modal is visible
              initializeCanvas();
            }
          }, 300);
        }
      });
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
    clearSignature() {
      if (this.signaturePad) {
        this.signaturePad.clear();
      }
    },
    cancelSignature() {
      // Modal will be closed by Bootstrap, just clean up
      if (this.signaturePad) {
        this.signaturePad.clear();
      }
    },
    setupModalEvents() {
      this.$nextTick(() => {
        const modalElement = document.getElementById(`signature-modal-${this.signatureType}`);
        if (modalElement) {
          // Bootstrap 4/5 event
          modalElement.addEventListener('shown.bs.modal', () => {
            this.$nextTick(() => {
              setTimeout(() => {
                this.initSignaturePad();
              }, 150);
            });
          });

          // Bootstrap 3 event (using jQuery)
          if (window.jQuery) {
            window.jQuery(modalElement).on('shown.bs.modal', () => {
              this.$nextTick(() => {
                setTimeout(() => {
                  this.initSignaturePad();
                }, 150);
              });
            });
          }

          // Clean up on hide
          modalElement.addEventListener('hidden.bs.modal', () => {
            if (this.signaturePad) {
              this.signaturePad.off();
              this.signaturePad.clear();
              this.signaturePad = null;
            }
          });

          if (window.jQuery) {
            window.jQuery(modalElement).on('hidden.bs.modal', () => {
              if (this.signaturePad) {
                this.signaturePad.off();
                this.signaturePad.clear();
                this.signaturePad = null;
              }
            });
          }
        }
      });
    },
    async saveAndSendSignature() {
      await this.saveSignature();
      const btn = document.getElementById('send-agreement-btn');
      if (btn) {
        btn.click();
      }
    },
    async saveSignature() {
      if (!this.signaturePad || this.signaturePad.isEmpty()) {
        alert('Veuillez signer avant d\'enregistrer');
        return;
      }

      this.saving = true;
      try {
        // Convert canvas to base64
        const signatureData = this.signaturePad.toDataURL('image/png');

        // Save to server
        const response = await axios.post(
            this.saveUrl,
            {signature: signatureData, type: this.signatureType},
            {
              headers: {
                'Content-Type': 'application/json',
              },
            }
        );

        if (response.data.success) {
          this.signatureData = signatureData;
          this.$emit('signature-saved', signatureData);
          // Afficher le bouton Send Agreement
          const btn = document.getElementById('send-agreement-btn');
          if (btn) {
            btn.style.cssText = `
                position: relative;
                left: 8rem;
                bottom: 2rem;
                display: inline-block;
            `;
          }
          // Close modal using Bootstrap's native method
          const modalElement = document.getElementById(`signature-modal-${this.signatureType}`);
          if (modalElement && window.jQuery) {
            window.jQuery(modalElement).modal('hide');
          } else if (modalElement) {
            // Fallback: use Bootstrap 5 method if available
            const modal = window.bootstrap?.Modal.getInstance(modalElement);
            if (modal) {
              modal.hide();
            }
          }
        } else {
          alert('Erreur lors de l\'enregistrement de la signature');
        }
      } catch (error) {
        console.error('Error saving signature:', error);
        alert('Erreur lors de l\'enregistrement de la signature. Veuillez réessayer.');
      } finally {
        this.saving = false;
      }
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

<style>
.signature-inline-modal{
  width: 90%;
}
.signature-inline-modal .modal-dialog{
  max-width: 100%;
}

.loading-spinner i {
  margin-bottom: 10px;
}

.signature-pad-container {
  padding: 10px;
}

@media (max-width: 767px) {
  .signature-pad-container {
    padding: 5px;
  }

  .signature-pad-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
  }

  .signature-pad-header p {
    font-size: 0.9em;
  }
}

.signature-pad-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
}

.signature-pad-header p {
  margin: 0;
}

.signature-pad-wrapper {
  border: darkgray 2px solid !important;
  border-radius: 8px;
  background: #fff;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15), 0 2px 4px rgba(0, 0, 0, 0.1);
  transition: box-shadow 0.3s ease, border-color 0.3s ease;
}

.signature-pad-wrapper:hover {
  box-shadow: 0 6px 16px rgba(0, 123, 255, 0.2), 0 2px 6px rgba(0, 0, 0, 0.15);
  border-color: #0056b3;
}

.signature-pad-wrapper canvas {
  border: 1px solid darkgray !important;
}

.signature-canvas {
  display: block;
  width: 100% !important;
  cursor: crosshair;
  touch-action: none;
  background: #fff;
  position: relative;
  z-index: 1;
  user-select: none;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  pointer-events: auto;
  border: 1px solid darkgray !important;
}

/* Responsive styles */
@media (max-width: 767px) {
  .modal-dialog {
    margin: 10px;
    max-width: calc(100% - 20px);
  }

  .signature-pad-container {
    padding: 5px;
  }

  .signature-pad-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 10px;
  }

  .signature-pad-header p {
    font-size: 0.9em;
  }

  .signature-pad-wrapper {
    border-width: 1px;
  }

  .modal-footer {
    flex-direction: column;
  }

  .modal-footer .btn {
    width: 100%;
    margin-bottom: 5px;
  }
}


@media (min-width: 768px) and (max-width: 991px) {
  .modal-dialog {
    max-width: 90%;
  }

  .signature-pad-container {
    padding: 8px;
  }
}
</style>
