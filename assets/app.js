import Vue from 'vue';
import plugins from './plugins';
import './bootstrap'; // Import Stimulus bootstrap

import ViewMapComponent from "./dashboard/component/map/ViewMapComponent";
import * as VueGoogleMaps from 'vue2-google-maps'

for (const p of plugins) {
  if (p.install) {
    Vue.use(p);
  }
}

Vue.use(VueGoogleMaps, {
  load: {
    key: 'AIzaSyAUv8xZC1SsyfBJPhPkQAz8h3EUgErRnIM',
    libraries: 'places',
  }
});


new Vue({
  el: '#app',
  delimiters: ['[{', '}]'],
  components: {
    ViewMapComponent,
  },
  data: {
  },
});
