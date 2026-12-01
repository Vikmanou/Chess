<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../services/http';

const joueurs = ref([]);
const loading = ref(true);
const error = ref('');

async function loadJoueurs() {
    loading.value = true;
    error.value = '';

    try {
        const response = await api.get('/joueurs');
        joueurs.value = response.data.data;
    } catch {
        error.value = 'Impossible de charger les joueurs.';
    } finally {
        loading.value = false;
    }
}

onMounted(() => loadJoueurs());
</script>

<template>
    <p v-if="loading">Chargement...</p>
    <p v-else-if="error" role="alert">{{ error }}</p>
    <p v-else-if="joueurs.length === 0">Aucun joueur.</p>

    <ul v-else>
        <li v-for="joueur in joueurs" :key="joueur.id">
            <RouterLink :to="{ name: 'joueur', params: { id: joueur.id } }">
                {{ joueur.username }}
            </RouterLink>
        </li>
    </ul>

</template>
