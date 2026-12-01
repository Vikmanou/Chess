<script setup>
import { ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import { api } from '../services/http';

const route = useRoute();
const joueur = ref(null);
const loading = ref(true);
const notFound = ref(false);
const errorMessage = ref('');

watch(() => route.params.id, async (id) => {
    loading.value = true;
    joueur.value = null;
    notFound.value = false;
    errorMessage.value = '';

    try {
        const response = await api.get(`/joueurs/${id}`);
        if (id !== route.params.id) return;
        joueur.value = response.data.data;
    } catch (error) {
        if (id !== route.params.id) return;
        notFound.value = error.response?.status === 404;
        if (!notFound.value) {
            errorMessage.value = 'Impossible de charger ce joueur.';
        }
    } finally {
        if (id === route.params.id) loading.value = false;
    }
}, { immediate: true });
</script>

<template>
    <p v-if="loading">Chargement...</p>
    <p v-else-if="notFound">Ressource introuvable.</p>
    <p v-else-if="errorMessage" role="alert">{{ errorMessage }}</p>
    <article v-else-if="joueur">
        <h1>{{ joueur.username }}</h1>
        <p>{{ joueur.elo }}</p>
    </article>
</template>
