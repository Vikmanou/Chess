import { createRouter, createWebHistory } from 'vue-router';
import JoueurList from './pages/JoueurList.vue';
import JoueurDetail from './pages/JoueurDetail.vue';
import NotFound from './pages/NotFound.vue';

export default createRouter({
    history: createWebHistory('/app/'),
    routes: [
        { path: '/', name: 'joueurs', component: JoueurList },
        { path: '/joueurs/:id', name: 'joueur', component: JoueurDetail },
        { path: '/:pathMatch(.*)*', component: NotFound },
    ],
});
