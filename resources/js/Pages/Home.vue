<script setup>
    import AppLayout from '../Layouts/AppLayout.vue'
    import StudyCard from '../Components/StudyCard.vue'
    // import Accordion from '../Components/Accordion.vue'
    defineProps({ 
        message: String,
        studies: Array, 
    })
</script>

<template>
    <AppLayout>
        <h1 class="py-6 text-2xl">{{ message }}</h1>
        
        <div class="mx-auto">
            <StudyCard v-for="study in studies" :key="study.id" :study="study" />
        </div>
    </AppLayout>
    
    <!-- <Accordion title="Title1" :open="true">
        <p>Lorem ipsum</p>
    </Accordion> -->
</template>