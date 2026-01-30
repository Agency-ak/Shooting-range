<script setup>
    import { Calendar, Clock, Grid2X2, ArrowDown } from 'lucide-vue-next';
    import { Link } from '@inertiajs/vue3';
</script>


<template>
    <div class="relative  overflow-hidden">
        <div class="absolute inset-0 z-0 object-cover">
            <img class="brightness-30"
                src="https://images.unsplash.com/photo-1643538036485-a5da7e67aac3?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                alt="">
        </div>
        <div class="relative container mx-auto px-4 z-10 ">
            <div>
                <h1 class="mt-33 text-7xl text-center font-black text-white">Book Your <span
                        class="text-accent">Shooting Slot</span>
                </h1>
                <p class="mt-5 text-2xl text-center w-2/4 mx-auto text-text">
                    Reserve your lane for practice sessions or register for
                    competitive shooting events. Fast, simple, and secure booking in just a few clicks.
                </p>
                <Link href="/eventSelection" class="btn mx-auto block w-fit mt-8 font-semibold text-lg px-16 py-4">Start Booking</Link>

            </div>
            <div class="flex justify-center gap-6 mt-16 mb-16 w-6/10 mx-auto">
                <div class="bg-black/60 backdrop-blur-sm  py-6 w-2/6 rounded-lg flex flex-col items-center gap-2 ">
                    <div class="rounded-lg flex items-center justify-center p-3 bg-accent/20">
                        <Calendar class="text-accent w-6 h-6 " />
                    </div>
                    <h4 class="text-white mt-2 font-bold text-lg">Choose Event</h4>
                    <p class="text-gray-400 text-sm">Practice or competition</p>
                </div>
                <div class="bg-black/60 backdrop-blur-sm  py-6 w-2/6 rounded-lg flex flex-col items-center gap-2 ">
                    <div class="rounded-lg flex items-center justify-center p-3 bg-accent/20">
                        <Clock class="text-accent w-6 h-6 " />
                    </div>
                    <h4 class="text-white mt-2 font-bold text-lg">Pick Slot</h4>
                    <p class="text-gray-400 text-sm">30-minute sessions</p>
                </div>
                <div class="bg-black/60 backdrop-blur-sm  py-6 w-2/6 rounded-lg flex flex-col items-center gap-2 ">
                    <div class="rounded-lg flex items-center justify-center p-3 bg-accent/20">
                        <Grid2X2 class="text-accent w-6 h-6 " />
                    </div>
                    <h4 class="text-white mt-2 font-bold text-lg">Select Seat</h4>
                    <p class="text-gray-400 text-sm">20 lanes available</p>
                </div>
                
            </div>
            <div class="flex justify-center mb-16">
                <a class="" href="">
                    <ArrowDown class="w-8 h-8 text-accent animate-bounce" />
                </a>
            </div>

        </div>

    </div>
</template>