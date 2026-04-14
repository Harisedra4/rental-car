import Axios from 'axios';

let instance;

export default {
    install(Vue, options) {
        instance = Axios.create();

        Object.defineProperties(Vue.prototype, {
            $axios: {
                get() {
                    return instance;
                }
            }
        });

    }
};
