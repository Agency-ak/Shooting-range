<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { ref } from "vue";

const selectedDate = ref(null);

const props = defineProps({
    Event: Object,
})




function generateDates(start, end) {
  const dates = []
  let current = new Date(start)
  const last = new Date(end)

  while(current <= last) {
    dates.push({
      day: current.toLocaleString('en-US', { weekday: 'short' }), // Mon, Tue
      date: current.getDate(),
      month: current.toLocaleString('en-US', { month: 'short' }),
      full: current.toISOString().slice(0,10)
    })
    current.setDate(current.getDate() + 1);
  }
  return dates
}

const selectableDates = generateDates(props.Event.start_date, props.Event.end_date);

console.log(selectableDates);
console.log(props);


</script>

<template>
    <div class="bg-background pt-33 pb-25">
        <div class="w-8/12 m-auto  font-semibold mb-8">
            <Link class="text-accent flex items-center gap-3" href="/eventSelection">
                <ArrowLeft class="text-accent h-4 w-4 " />
                Back to Events
            </Link>
        </div>
        <div>
            <h1 class="text-5xl text-center font-bold text-white">
                Select
                <span class="text-accent">
                    Date
                </span>
            </h1>
            <p class="mt-4 text-lg text-center w-2/4 mx-auto text-gray-400">
                Choose your preferred date for
                <span class="text-white font-bold">
                    Weekend Practice Session
                </span>
            </p>
        </div>
        <div
            class="grid grid-cols-5 gap-4 p-8 bg-secondary w-8/12 m-auto mt-12 border border-border rounded-lg flex-wrap">
            <div v-for="d in selectableDates" class="p-4 bg-[#252525] border border-[#313946] border-2 rounded-lg transition-all duration-500 text-center hover:border-accent"
                @click="selectedDate = selectedDate === d ? null : d"
                :class="selectedDate === d ? 'scale-105 bg-accent' : 'scale-100 bg-[#252525]'">
                <p class=" text-xs font-semibold transition-all duration-500"
                    :class="selectedDate === d ? 'text-black' : 'text-gray-400'">Mon</p>
                <p class=" font-bold text-3xl py-1 transition-all duration-500"
                    :class="selectedDate === d ? 'text-black' : 'text-white'">{{d.date}}</p>
                <p class=" text-sm font-semibold transition-all duration-500"
                    :class="selectedDate === d ? 'text-black' : 'text-gray-400'">Jan</p>
            </div>
        </div>
    </div>
</template>