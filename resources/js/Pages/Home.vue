<script setup>
    import { router } from '@inertiajs/vue3'
import { onBeforeUnmount, ref } from 'vue'
import DatasetToolbar from '../Components/DatasetToolbar.vue'
import SearchInput from '../Components/SearchInput.vue'
import StudyCard from '../Components/StudyCard.vue'
import AppLayout from '../Layouts/AppLayout.vue'

    const props = defineProps({
        message: String,
        studies: Array,
        filters: { type: Object, default: () => ({}) },
    })

    // One shared form for the search box, sort and filters
    const form = ref({
        q: props.filters.q ?? '',
        sort: props.filters.sort ?? '',
        dir: props.filters.dir ?? 'asc',
        municipalities: props.filters.municipalities ?? [],
        dot: props.filters.dot ?? false,
        permit: props.filters.permit ?? false,
    })

    let timer
    function apply() {
        clearTimeout(timer)
        const f = form.value
        const params = {}
        if (f.q) params.q = f.q
        if (f.sort) { params.sort = f.sort; params.dir = f.dir }
        if (f.municipalities.length) params.municipalities = f.municipalities
        if (f.dot) params.dot = 1
        if (f.permit) params.permit = 1

        router.get('/', params, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            only: ['studies', 'filters'],
        })
    }

    // Search while typing (debounced); Enter / Search button applies immediately
    function applyDebounced() {
        clearTimeout(timer)
        timer = setTimeout(apply, 300)
    }

    onBeforeUnmount(() => clearTimeout(timer))
</script>

<template>
    <AppLayout>
        <template #search>
            <SearchInput v-model="form.q" @typing="applyDebounced" @submit="apply" />
        </template>

        <template #toolbar>
            <DatasetToolbar v-model="form" :total="studies.length" @change="apply" />
        </template>

        <h1 class="py-6 text-2xl">{{ message }}</h1>

        <div class="mx-auto">
            <StudyCard v-for="study in studies" :key="study.id" :study="study" />

            <p v-if="!studies.length" class="py-12 text-center text-dark-gray">
                No datasets match your search. Try different keywords or clear the filters.
            </p>
        </div>
    </AppLayout>
</template>
