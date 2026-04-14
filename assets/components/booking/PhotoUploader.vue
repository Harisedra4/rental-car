<template>
  <div class="photo-uploader">
    <!-- Add Photo Button -->
    <div class="photo-uploader-actions">
      <button
        type="button"
        class="btn btn-primary"
        @click="triggerFileInput"
      >
        <i class="fa fa-camera"></i> Ajouter une photo
      </button>
      <span v-if="newPhotos.length > 0" class="photo-count">
        {{ newPhotos.length }} photo(s) sélectionnée(s)
      </span>
    </div>

    <!-- Hidden File Input (no name: files are uploaded via API on submit, not with form) -->
    <input
      type="file"
      ref="fileInput"
      accept="image/*"
      capture="environment"
      multiple
      class="hidden-file-input"
      @change="handleFileSelect"
    />

    <!-- New Photos Preview -->
    <div v-if="newPhotos.length > 0" class="photo-section">
      <h5>Photos à télécharger :</h5>
      <div class="photo-grid">
        <div
          v-for="(photo, index) in newPhotos"
          :key="'new-' + index"
          class="photo-item"
        >
          <div class="photo-thumbnail">
            <img :src="photo.preview" :alt="'Photo ' + (index + 1)" />
          </div>
          <button
            type="button"
            class="btn btn-danger btn-sm btn-remove"
            @click="removeNewPhoto(index)"
          >
            <i class="fa fa-trash"></i> Supprimer
          </button>
        </div>
      </div>
    </div>

    <!-- Existing Photos -->
    <div v-if="existingPhotosList.length > 0" class="photo-section">
      <h5>Photos existantes :</h5>
      <div class="photo-grid">
        <div
          v-for="(photo, index) in existingPhotosList"
          :key="'existing-' + index"
          class="photo-item existing"
        >
          <a :href="uploadPath + photo" target="_blank" class="photo-thumbnail">
            <img :src="uploadPath + photo" :alt="'Photo existante ' + (index + 1)" />
          </a>
          <span class="photo-name">{{ truncateName(photo) }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'PhotoUploader',
  props: {
    existingPhotos: {
      type: Array,
      default: () => [],
    },
    uploadPath: {
      type: String,
      default: '/upload/pickups/',
    },
    inputName: {
      type: String,
      default: 'car_verification_pickup_form[file][]',
    },
    maxFiles: {
      type: Number,
      default: 10,
    },
  },
  data() {
    return {
      newPhotos: [],
    };
  },
  computed: {
    existingPhotosList() {
      // Filter out empty strings from existing photos
      return this.existingPhotos.filter(photo => photo && photo.trim() !== '');
    },
  },
  methods: {
    getPendingFiles() {
      return this.newPhotos.map((p) => p.file);
    },
    triggerFileInput() {
      this.$refs.fileInput.click();
    },
    handleFileSelect(event) {
      const files = event.target.files;
      if (!files || files.length === 0) return;

      // Check max files limit
      const remainingSlots = this.maxFiles - this.newPhotos.length;
      const filesToAdd = Math.min(files.length, remainingSlots);

      if (filesToAdd < files.length) {
        alert(`Vous ne pouvez ajouter que ${this.maxFiles} photos maximum. ${files.length - filesToAdd} photo(s) ignorée(s).`);
      }

      for (let i = 0; i < filesToAdd; i++) {
        const file = files[i];
        if (file.type.startsWith('image/')) {
          const preview = URL.createObjectURL(file);
          this.newPhotos.push({
            file: file,
            preview: preview,
          });
        }
      }

      // Update the hidden input with selected files
      this.updateFileInput();
    },
    removeNewPhoto(index) {
      // Revoke the object URL to free memory
      URL.revokeObjectURL(this.newPhotos[index].preview);
      this.newPhotos.splice(index, 1);
      // Update the hidden input
      this.updateFileInput();
    },
    updateFileInput() {
      // Use DataTransfer to update the file input with current files
      const dataTransfer = new DataTransfer();
      this.newPhotos.forEach(photo => {
        dataTransfer.items.add(photo.file);
      });
      this.$refs.fileInput.files = dataTransfer.files;
    },
    truncateName(name, maxLength = 15) {
      if (name.length <= maxLength) return name;
      const ext = name.split('.').pop();
      const baseName = name.substring(0, name.length - ext.length - 1);
      const truncated = baseName.substring(0, maxLength - ext.length - 4) + '...';
      return truncated + '.' + ext;
    },
  },
  beforeDestroy() {
    // Clean up object URLs
    this.newPhotos.forEach(photo => {
      URL.revokeObjectURL(photo.preview);
    });
  },
};
</script>

<style>
.photo-uploader {
  padding: 15px;
  background: #fafafa;
  border-radius: 8px;
  border: 1px solid #e0e0e0;
}

.photo-uploader-actions {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-bottom: 20px;
}

.photo-uploader-actions .btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 20px;
  font-size: 14px;
}

.photo-count {
  color: #666;
  font-size: 0.9em;
  background: #e8f4fd;
  padding: 5px 12px;
  border-radius: 20px;
  font-weight: 500;
}

.hidden-file-input {
  position: absolute;
  left: -9999px;
  opacity: 0;
}

.photo-section {
  margin-top: 20px;
  padding-top: 15px;
  border-top: 1px solid #ddd;
}

.photo-section h5 {
  margin-bottom: 15px;
  font-weight: 600;
  color: #333;
  font-size: 14px;
}

.photo-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
}

.photo-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  max-width: 150px;
}

.photo-thumbnail {
  position: relative;
  width: 150px;
  height: 150px;
  border: 3px solid #ddd;
  border-radius: 10px;
  overflow: hidden;
  background: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  transition: all 0.2s ease;
}

.photo-thumbnail:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  transform: translateY(-2px);
}

.photo-thumbnail img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.photo-item.existing .photo-thumbnail {
  border-color: #5cb85c;
  cursor: pointer;
}

.photo-item.existing .photo-thumbnail:hover {
  border-color: #449d44;
  box-shadow: 0 4px 12px rgba(92, 184, 92, 0.3);
}

.btn-remove {
  margin-top: 10px;
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 6px 12px !important;
  font-size: 12px !important;
  border-radius: 5px;
  white-space: nowrap;
}

.btn-remove i {
  font-size: 11px;
}

.photo-name {
  margin-top: 8px;
  font-size: 0.8em;
  color: #666;
  text-align: center;
  max-width: 150px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* Responsive - Tablet */
@media (max-width: 991px) {
  .photo-item {
    max-width: 120px;
  }

  .photo-thumbnail {
    width: 120px;
    height: 120px;
  }

  .photo-name {
    max-width: 120px;
  }
}

/* Responsive - Mobile */
@media (max-width: 767px) {
  .photo-uploader {
    padding: 10px;
  }

  .photo-uploader-actions {
    flex-direction: column;
    align-items: stretch;
  }

  .photo-uploader-actions .btn {
    justify-content: center;
  }

  .photo-count {
    text-align: center;
  }

  .photo-grid {
    justify-content: center;
    gap: 15px;
  }

  .photo-item {
    max-width: 100px;
  }

  .photo-thumbnail {
    width: 100px;
    height: 100px;
  }

  .photo-name {
    max-width: 100px;
    font-size: 0.75em;
  }

  .btn-remove {
    padding: 5px 10px !important;
    font-size: 11px !important;
  }
}
</style>
