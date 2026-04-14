import Price from "../dashboard/component/common/price";
import IdleNotification from "../dashboard/component/common/idle-notification";

export default {
  install(Vue, options) {
    Vue.component('price', Price);
  }
}
