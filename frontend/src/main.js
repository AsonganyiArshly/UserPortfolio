import { createApp } from 'vue'
import { createPinia } from 'pinia'

//import App from './App.vue'
import login from './pages/login.vue'
import router from './router'

const app = createApp(login)

app.use(createPinia())
app.use(router)

app.mount('#app')
