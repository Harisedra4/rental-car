<template>
  <div class="map-container">
    <div class="row">
      <div class="col-md-12">
        <div class="form-group">
          <label for="cat-filter">Filter by Category</label>
          <select
              id="cat-filter"
              class="form-control"
              v-model="category"
          >
            <option v-for="cat in categories" :key="cat" :value="cat">
              {{ cat }}
            </option>
          </select>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <GmapMap
            :center='center'
            :zoom='12'
            style='width:100%;  min-height: 700px;'
        >
          <GmapMarker
              :key="index"
              v-for="(m, index) in filteredActivities"
              :position="{ lat: m.latitude, lng: m.longitude }"
              :title="m.title"
              :clickable="true"
              :draggable="false"
              @click="openInfoWindowTemplate(index)"
          />
          <gmap-info-window
              :options="{
          maxWidth: 300,
          pixelOffset: { width: 0, height: -35 }
        }"
              :position="infoWindow.position"
              :opened="infoWindow.open"
              @closeclick="infoWindow.open=false">
            <div v-html="infoWindow.template"></div>
          </gmap-info-window>
        </GmapMap>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "../../../utils/axios";
import vSelect from 'vue-select';

export default {
  props: {
    listingApiRoute: String,
  },

  components: {
    vSelect
  },

  computed: {
    filteredActivities() {
      if (this.category === 'All') {
        return this.activities;
      }

      const selectedCategory = this.category;
      return this.activities.filter((activity) => {
        return activity.category === selectedCategory;
      })
    }
  },

  data() {
    return {
      center: { lat: -20.255698664308625 , lng: 57.55196877788278 },
      activities: [],
      categories: [],
      category: 'All',
      loading: false,
      infoWindow: {
        position: {lat: 0, lng: 0},
        open: false,
        template: ''
      }
    }
  },

  methods: {
    openInfoWindowTemplate(index) {
      const { latitude, longitude, title, category, description, address, phone, website, openingHours, placeId, bookingUrl } = this.filteredActivities[index];

      let url = '';

      if (bookingUrl) {
        url = bookingUrl;
      } else {
        url = 'tel:' + phone;
      }

      let content = '<div class="content">';
      content = content + `<h4 style="margin:10px 0 0 0">${category}</h4>`;
      content = content + `<p><strong>${title}</strong></p>`;
      content = content + `<p style="margin:  10px 0 0 0"><b><i class="dropdown-caret fa fa-location-arrow"></i></b> ${address}</p>`;
      content = content + `<p style="margin: 0 0 5px 0"><b><i class="dropdown-caret fa fa-phone"></i></b> ${phone}</p><hr/>`;

      if (website) {
        content = content + `<p style="margin: 0 0 5px 0"><a href="${website}" target="_blank" class="btn btn-sm btn-danger">Visit Website</a></p><hr/>`;
      }

      if (openingHours.monday) {
        content = content + `<p style="margin:0;line-height: 1.3;"><b>Opening Hours : </b><br>`;
        content = content + `<small>Monday : <i>${openingHours.monday}</i></small><br>`;
        content = content + `<small>Tuesday : <i>${openingHours.tuesday}</i></small><br>`;
        content = content + `<small>Wednesday : <i>${openingHours.wednesday}</i></small><br>`;
        content = content + `<small>Thursday : <i>${openingHours.thursday}</i></small><br>`;
        content = content + `<small>Friday : <i>${openingHours.friday}</i></small><br>`;
        content = content + `<small>Saturday : <i>${openingHours.saturday}</i></small><br>`;
        content = content + `<small>Sunday : <i>${openingHours.sunday}</i></small><br>`;
        content = content + `</p>`;
      }

      content = content + `<div style="margin: 20px 0 10px 0">`;
      content = content + `<a target="_blank" href="${url}" class="btn btn-sm btn-success" style="margin-right: 8px;">BOOK</a>`;

      if (placeId) {
        content = content + `<a target="_blank" href="https://www.google.com/maps?cid=${placeId}" class="btn btn-sm btn-primary">VIEW ON MAP</a>`;
      }

      content = content + '</div>';
      content = content + '</div>';

      this.infoWindow.position = { lat: latitude, lng: longitude }
      this.infoWindow.template = content;
      this.infoWindow.open = true
    },

    addMarker(activity) {
      const marker = {
        lat: activity.latitude,
        lng: activity.longitude,
      };
      this.markers.push({
        position: marker,
        title: activity.title
      });
    },
    fetchActivities() {
      this.loading = true;
      this.$axios
          .get(this.listingApiRoute)
          .then((response) => {
            this.categories = response.data.categories;
            this.activities = response.data.hits;
            this.loading = false;
          })
      ;
    },
  },

  mounted() {
    this.fetchActivities();
  }
}
</script>
