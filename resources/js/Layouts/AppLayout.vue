<script setup>
    import SiteHeader from '../Components/SiteHeader.vue';
</script>

<template>
    <SiteHeader>
        <!-- Pages opt in: only pages that fill these slots get the search bar / toolbar -->
        <template v-if="$slots.search" #search>
            <slot name="search" />
        </template>
        <template v-if="$slots.toolbar" #toolbar>
            <slot name="toolbar" />
        </template>
    </SiteHeader>
    <main class="px-5 md:px-48 lg::px-32">
        <slot />
    </main>
</template>
