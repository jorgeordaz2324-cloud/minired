import { createRouter, createWebHistory } from 'vue-router';
import DefaultLayout from '../layouts/DefaultLayout.vue';
import FeedPage from '../pages/FeedPage.vue';
import PostPage from '../pages/PostPage.vue';
import ProfilePage from '../pages/ProfilePage.vue';
import NotFoundPage from '../pages/NotFoundPage.vue';

const routes = [
    { path: '/', name: 'feed', component: FeedPage, meta: { layout: DefaultLayout } },
    { path: '/posts/:id', name: 'post', component: PostPage, meta: { layout: DefaultLayout } },
    { path: '/users/:id', name: 'profile', component: ProfilePage, meta: { layout: DefaultLayout } },
    { path: '/:pathMatch(.*)*', name: 'notFound', component: NotFoundPage, meta: { layout: DefaultLayout } },
];

export default createRouter({
    history: createWebHistory('/app'),
    routes,
    scrollBehavior: () => ({ top: 0 }),
});
