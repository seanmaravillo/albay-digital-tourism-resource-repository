<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const query = ref('');

function search()
{
    router.get('/datasets', { q: query.value });
}
</script>

<template>
    <header class="bg-white border-b border-light-gray">
        <div class="grid grid-cols-1 items-center gap-4 px-6 py-4 md:py-1 md:grid-cols-[1fr_auto_1fr]">
            
            <!-- App Logo -->
            <Link href="/">
                <img src="/images/app-logo.png"  alt="" class="w-24" />
            </Link>
            
            <!-- Search Bar -->
            <form
                role="search"
                class="flex w-full md:w-md"
                @submit.prevent="search"
            >
                <labeL for="site-search" class="sr-only">Search datasets</labeL>
                <input
                    id="site-search"
                    v-model="query"
                    type="search"
                    placeholder="Search datasets or records"
                    class="h-11 min-w-0 flex-1 rounded-l-xl bg-light-gray px-4 text-black"
                />
                <button type="submit" class="h-11 rounded-r-xl bg-blue px-5 font-semibold text-white">
                    Search
                </button>
            </form>
        </div>
    </header>
</template>