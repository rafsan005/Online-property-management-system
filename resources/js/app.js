import { createApp } from 'vue/dist/vue.esm-bundler.js'; 

import Alpine from 'alpinejs';

import './bootstrap';

import ChatMessage from './components/ChatMessage.vue';
import SendMessage from './components/SendMessage.vue';
window.Alpine = Alpine;
const app=createApp({
	components:{
		
		SendMessage,
		ChatMessage, 
	}
}); 
app.mount('#app'); 
Alpine.start();