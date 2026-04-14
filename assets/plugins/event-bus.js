import Vue from 'vue';

const EventBus = new Vue();

export default {
    install(Vue) {
        Object.defineProperties(Vue.prototype, {
            $bus: {
                get() {
                    return EventBus;
                }
            }
        });

        Object.defineProperties(Vue, {
            $bus: {
                get() {
                    return EventBus;
                }
            }
        });
    }
};
