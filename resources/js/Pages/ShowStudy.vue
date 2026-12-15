<script setup>
    import AppLayout from '../Layouts/AppLayout.vue'

    defineProps ({ study: Object })
</script>

<template>
    <AppLayout>
        <h1>{{ study.title }}</h1>
        <p>{{ study.description }}</p>
    </AppLayout>
</template>