import './bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

import { createApp } from 'vue';
import ExampleComponent from './components/ExampleComponent.vue';

import App from './components/App.vue';

const app = createApp({});
// Register components globally
app.component('example-component', ExampleComponent);

// Mount Vue to the #app element
app.mount('#app');

