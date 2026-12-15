<script setup>
    defineProps({
        title:String,
        open: { type: Boolean, default: false },
    })
</script>

<template>
    <details
        :open="open"
        class="group rounded-lg bg-white shadow-[0_2px_4px_0] shadow-black/25"
    >
        <summary
            class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 text-navy [&::-webkit-details-marker0]:hidden"
        >
            <span>{{ title }}</span>
            <img
                src="/images/arrowhead.svg"
                alt="accordion-arrow"
                class="w-5 shrink-0 transition-transform duration-200 group-open:rotate-180"
            />
        </summary>

        <div class="px-5 py-4">
            <slot />
        </div>
    </details>
</template>