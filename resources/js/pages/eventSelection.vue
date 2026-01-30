<script setup>
import EventCard from '@/components/eventCard.vue';

defineProps({
    Events: Array
})

</script>

<template>
    <div class="bg-background pt-33 pb-25">
        <div>
            <h1 class="text-5xl text-center font-bold text-white">
                Select Your
                <span class="text-accent">
                    Event
                </span>
            </h1>
            <p class="mt-4 text-lg text-center w-2/4 mx-auto text-gray-400">
                Choose from practice sessions or competitive shooting events
            </p>
        </div>
        <div class="container m-auto">
            <!-- events section -->
            <div class="grid grid-cols-2 gap-6 w-12/12 lg:w-9/12 m-auto mt-12">
                <!-- event card -->
                <EventCard v-for="(event, index) in Events" :key="index" :event="event" />
            </div>
        </div>
    </div>
</template>