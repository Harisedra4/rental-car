import EventBus from './event-bus';
import Axios from './axios';
import VendorComponents from './vendor-components';
import CommonComponents from './common-components';

const plugins = [
  EventBus,
  Axios,
  VendorComponents,
  CommonComponents
];

export default plugins;
