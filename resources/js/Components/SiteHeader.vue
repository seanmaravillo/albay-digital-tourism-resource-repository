<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <header class="bg-white shadow-[0_2px_4px_0] shadow-black/25">
        <div class="grid grid-cols-1 items-center gap-4 border-b border-light-gray px-6 py-4 md:py-1 md:grid-cols-[1fr_auto_1fr]">

            <!-- App Logo -->
            <Link href="/">
                <img src="/images/app-logo.png" alt="" class="w-24" />
            </Link>

            <!-- Search bar (only rendered by pages that provide it) -->
            <slot name="search" />
        </div>

        <!-- Sort / filter toolbar and its pill bars -->
        <slot name="toolbar" />
    </header>
</template>
