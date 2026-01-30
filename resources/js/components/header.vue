<script setup>
import { Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

const isScrolled = ref(false);

const handleScroll = () => {
    isScrolled.value = window.scrollY > 20;

}

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
    handleScroll();

});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});

</script>

<template>
    <header class="top-0 w-full fixed bg-transparent mx-auto px-40 py-4 z-50 transition-all duration-300"
        :class="{ '!bg-[#0A0A0A]': isScrolled }">
        <div class="flex justify-between items-center">
            <div>
                <img class="w-10 h-12" src="/images/logo.png" alt="image">
            </div>
            <nav class="flex gap-8 items-center text-text text-sm font-medium">
                <Link href="/">Home</Link>
                <Link href="/events">Events</Link>
                <Link class="btn" href="">Book Now</Link>
            </nav>
        </div>
    </header>
</template>