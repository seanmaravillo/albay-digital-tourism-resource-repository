<script setup>
    import SiteHeader from '../Components/SiteHeader.vue'
</script>

<template>
    <SiteHeader />
    <main class="px-5 md:px-48 lg::px-32">
        <slot />
    </main>
</template>