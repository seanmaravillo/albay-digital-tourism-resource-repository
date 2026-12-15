<script setup>
    const query = defineModel({ type: String, default: '' })
    defineEmits(['typing', 'submit'])
</script>

<template>
    <form role="search" class="flex w-full md:w-md" @submit.prevent="$emit('submit')">
        <label for="site-search" class="sr-only">Search datasets</label>

        <div class="relative min-w-0 flex-1">
            <img
                src="/images/search.svg"
                alt=""
                class="pointer-events-none absolute left-3 top-1/2 w-5 -translate-y-1/2"
            />
            <input
                id="site-search"
                v-model="query"
                type="search"
                autocomplete="off"
                placeholder="Search datasets or records"
                class="h-11 w-full rounded-l-xl bg-light-gray pl-11 pr-4 text-black"
                @input="$emit('typing')"
            />
        </div>

        <button type="submit" class="h-11 rounded-r-xl bg-blue px-5 font-semibold text-white">
            Search
        </button>
    </form>
</template>
