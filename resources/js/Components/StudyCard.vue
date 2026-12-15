<script setup>
    import { Link } from '@inertiajs/vue3'

    defineProps({
        study: Object,
    })
</script>

<template>
    <article>
        <Link :href="`/studies/${study.id}`" class="">
            <div class="flex flex-1 flex-col rounded-xl gap-1 p-5 mb-6 bg-white shadow-[0_2px_4px_0] shadow-black/25">
                <h3 class="text-xl font-semibold leading-snug text-black">
                        {{ study.study_title }}
                </h3>

                <p class="text-sm text-gray-700">
                    {{ study.study_short_desc }}
                </p>
            </div>
        </Link>
    </article>
</template>