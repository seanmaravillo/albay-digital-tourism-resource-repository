<script setup>
    import { computed, ref } from 'vue';

    defineProps({ total: { type: Number, default: 0 } })
    const emit = defineEmits(['change'])
    const form = defineModel({ type: Object, required: true })

    const sortOptions = [
        { value: 'relevance', label: 'Relevance' },
        { value: 'latest', label: 'Latest' },
        { value: 'downloads', label: 'Downloads' },
        { value: 'features', label: 'Features' },
        { value: 'records', label: 'Records' },
    ]

    const municipalities = [
        'Bacacay', 'Camalig', 'Daraga', 'Guinobatan', 'Jovellar', 'Legazpi City',
        'Libon', 'Ligao City', 'Malilipot', 'Malinao', 'Manito', 'Oas', 'Pio Duran',
        'Polangui', 'Rapu-Rapu', 'Sto. Domingo', 'Tabaco City', 'Tiwi',
    ]

    // ---- Which bars are open --------------------------------------------
    // `openPanels` only tracks WHICH bars are open. They are always drawn in
    // the fixed order below (Sort first, Filter second), no matter which one
    // was opened first. A single open bar sits right under the toolbar, and
    // closing one makes the other slide up.
    const initiallyOpen = []
    if (form.value.sort) initiallyOpen.push('sort')
    if (form.value.municipalities.length || form.value.dot || form.value.permit) initiallyOpen.push('filter')

    const openPanels = ref(initiallyOpen)
    const showMunicipalities = ref(form.value.municipalities.length > 0)

    const PANEL_ORDER = ['sort', 'filter']

    const isOpen = (name) => openPanels.value.includes(name)
    const visiblePanels = computed(() => PANEL_ORDER.filter(isOpen))

    function togglePanel(name) {
        openPanels.value = isOpen(name)
            ? openPanels.value.filter((p) => p !== name)
            : [...openPanels.value, name]
    }

    // ---- Updating the shared form ---------------------------------------
    function set(patch) {
        form.value = { ...form.value, ...patch }
        emit('change')
    }

    const toggleSort = (value) => set({ sort: form.value.sort === value ? '' : value })
    const toggleDir = () => set({ dir: form.value.dir === 'asc' ? 'desc' : 'asc' })

    function toggleMunicipality(name) {
        const list = form.value.municipalities
        set({ municipalities: list.includes(name) ? list.filter((m) => m !== name) : [...list, name] })
    }

    // ---- Styling helpers ------------------------------------------------
    const pill = (active) => [
        'shrink-0 rounded-full border border-blue px-3 py-1 text-sm transition-colors',
        active ? 'bg-blue text-white' : 'bg-white text-blue hover:bg-blue/10',
    ]

    const toolbarButton = (open) => [
        'flex h-9 items-center gap-2 rounded-lg border border-blue px-4 text-sm font-semibold transition-colors',
        open ? 'bg-white text-blue' : 'bg-blue text-white',
    ]
</script>

<template>
    <!-- Count + Sort / Filter buttons -->
    <div class="flex items-center justify-between gap-4 px-6 py-3">
        <p class="text-sm text-blue" aria-live="polite">
            {{ total }} available {{ total === 1 ? 'dataset' : 'datasets' }}
        </p>

        <div class="flex items-center gap-2 border-l border-light-gray pl-4">
            <button
                type="button"
                :class="toolbarButton(isOpen('sort'))"
                :aria-expanded="isOpen('sort')"
                aria-controls="panel-sort"
                @click="togglePanel('sort')"
            >
                Sort
                <svg v-if="isOpen('sort')" class="w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                    <path d="M18 6 6 18" /><path d="m6 6 12 12" />
                </svg>
                <img v-else src="/images/sort.svg" alt="" class="w-4 invert" />
            </button>

            <button
                type="button"
                :class="toolbarButton(isOpen('filter'))"
                :aria-expanded="isOpen('filter')"
                aria-controls="panel-filter"
                @click="togglePanel('filter')"
            >
                Filter
                <svg v-if="isOpen('filter')" class="w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                    <path d="M18 6 6 18" /><path d="m6 6 12 12" />
                </svg>
                <img v-else src="/images/funnel.svg" alt="" class="w-4 invert" />
            </button>
        </div>
    </div>

    <!-- Pill bars: Sort always above Filter when both are open -->
    <TransitionGroup tag="div" name="panel" class="relative">
        <div
            v-for="panel in visiblePanels"
            :key="panel"
            :id="`panel-${panel}`"
            class="border-t border-light-gray bg-white"
        >
            <!-- Sort bar -->
            <div
                v-if="panel === 'sort'"
                role="group"
                aria-label="Sort datasets"
                class="flex items-center gap-2 overflow-x-auto px-6 py-3"
            >
                <button
                    v-for="option in sortOptions"
                    :key="option.value"
                    type="button"
                    :class="pill(form.sort === option.value)"
                    :aria-pressed="form.sort === option.value"
                    @click="toggleSort(option.value)"
                >
                    {{ option.label }}
                </button>

                <button
                    type="button"
                    class="flex shrink-0 items-center gap-1 rounded-full border border-orange bg-white px-3 py-1 text-sm text-orange transition-colors hover:bg-orange/10"
                    @click="toggleDir"
                >
                    <svg
                        class="w-4 transition-transform duration-200"
                        :class="form.dir === 'desc' ? 'rotate-180' : ''"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"
                    >
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                    {{ form.dir === 'asc' ? 'Ascending' : 'Descending' }}
                </button>
            </div>

            <!-- Filter bar -->
            <template v-else-if="panel === 'filter'">
                <div role="group" aria-label="Filter datasets" class="flex items-center gap-2 overflow-x-auto px-6 py-3">
                    <button
                        type="button"
                        :class="pill(showMunicipalities || form.municipalities.length > 0)"
                        :aria-expanded="showMunicipalities"
                        @click="showMunicipalities = !showMunicipalities"
                    >
                        Municipality / City<template v-if="form.municipalities.length"> ({{ form.municipalities.length }})</template>
                    </button>
                    <button type="button" :class="pill(form.dot)" :aria-pressed="form.dot" @click="set({ dot: !form.dot })">
                        DOT Accredited
                    </button>
                    <button type="button" :class="pill(form.permit)" :aria-pressed="form.permit" @click="set({ permit: !form.permit })">
                        With Business Permit
                    </button>
                </div>

                <div
                    v-if="showMunicipalities"
                    role="group"
                    aria-label="Municipality or city"
                    class="flex items-center gap-2 overflow-x-auto border-t border-light-gray px-6 py-3"
                >
                    <button
                        v-for="name in municipalities"
                        :key="name"
                        type="button"
                        :class="pill(form.municipalities.includes(name))"
                        :aria-pressed="form.municipalities.includes(name)"
                        @click="toggleMunicipality(name)"
                    >
                        {{ name }}
                    </button>
                </div>
            </template>
        </div>
    </TransitionGroup>
</template>

<style scoped>
    .panel-enter-active,
    .panel-leave-active,
    .panel-move {
        transition: opacity 200ms ease, transform 200ms ease;
    }
    .panel-enter-from,
    .panel-leave-to {
        opacity: 0;
        transform: translateY(-8px);
    }
    /* Leaving bar stops taking space so the other one can slide up */
    .panel-leave-active {
        position: absolute;
        left: 0;
        right: 0;
    }
</style>
