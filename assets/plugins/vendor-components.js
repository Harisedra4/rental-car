import Vuelidate from 'vuelidate';
import VueToastr from 'vue-toastr';
import VueNumeric from 'vue-numeric';
import wysiwyg from "vue-wysiwyg";

export default {
    install(Vue, options) {

        Vue.use(Vuelidate);
        Vue.use(VueNumeric);
        Vue.use(VueToastr, {
            defaultPosition: "toast-bottom-left"
        });
        Vue.use(wysiwyg, {
            hideModules: { "image": true }
        });
    }
};
