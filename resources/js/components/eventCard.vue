<script setup>
import { Calendar, User } from 'lucide-vue-next';
import { router } from '@inertiajs/vue3';

function dateSelection(eventData) {
    router.get('/dateSelection', { Event: eventData });
}

const props = defineProps({
    event: Object
})




</script>

<template>
    <button @click="dateSelection(event)">
        <div class="w-full">
            <div
                class="relative group rounded-lg overflow-hidden transition-all duration-500 border border-2 border-[#1F2937] hover:border-accent">
                <!-- tag -->
                <div class="absolute px-4 py-1.5 rounded-full right-4 top-4 z-11"
                    :class="event.tag === 'Competition' ? 'bg-red-700 text-white' : 'bg-accent'">
                    <p class="font-bold text-sm">{{ event.tag }}</p>
                </div>
                <!-- image -->
                <div class="relative z-1">
                    <img class=" object-fit transition-all duration-500 group-hover:scale-110" :src="event.image"
                        alt="image">
                </div>
                <div
                    class="absolute z-10 w-full h-[100%] top-0 bg-gradient-to-t from-black/100 via-black/80 to-transparent">

                </div>

                <div class="bg-[#1A1A1A] absolute bottom-0 z-11 w-full p-6">
                    <h3 class="text-start text-white text-2xl font-bold group-hover:text-accent pb-2 ">
                        {{ event.title }}
                    </h3>
                    <p class="text-start text-sm text-gray-400 py-1">
                        {{ event.description }}
                    </p>
                    <div class="py-2">
                        <hr class="text-[#1C2128] border border-2 ">
                    </div>
                    <div class="flex justify-between pt-2 ">
                        <p class="text-text text-sm flex items-center gap-2">
                            <Calendar class="w-4 h-4 text-accent " /> {{ event.start_date }}{{ event.end_date }}
                        </p>
                        <p class="text-text text-sm flex items-center gap-2">
                            <User class="w-4 h-4 text-accent " />
                            <span :class="event.slots < 10 ? 'text-red-700' : ''">{{ event.slots }} slots left</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </button>
</template>