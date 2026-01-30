<script setup>
import { Link } from '@inertiajs/vue3';
import { Phone, Mail, MapPin } from 'lucide-vue-next';
</script>


<template>
    <footer class="bg-[#0A0A0A]">
        <div>
            <div class="container py-12 flex px-40 ">
                <div class="w-6/12">
                    <div>
                        logo
                    </div>
                    <p class="text-gray-400 text-sm w-9/12 mt-4">
                        Professional shooting range with state-of-the-art facilities. Book your practice sessions and
                        competition slots instantly.
                    </p>
                </div>
                <div class="w-3/12">
                    <h4 class=" font-semibold text-white">Quick Links</h4>
                    <div class="text-gray-400 flex flex-col gap-2 text-sm mt-4">
                        <Link class="hover:text-accent" href="/">Home</Link>
                        <Link class="hover:text-accent" href="/events">Events</Link>
                        <Link class="hover:text-accent" href="">About Us</Link>
                    </div>
                </div>
                <div class="w-3/12">
                    <h4 class=" font-semibold text-white">Contact</h4>
                    <div class="text-gray-400 flex flex-col gap-2 text-sm mt-4">
                        <div class="flex items-center gap-2">
                            <Phone class="text-accent h-3 w-3" />
                            <a class="text-sm text-gray-400 " href="">+1 234 567 8900</a>
                        </div>
                        <div class="flex items-center gap-2">
                            <Mail class="text-accent h-3 w-3" />
                            <a class="text-sm text-gray-400 " href="">info@shootingrange.com</a>
                        </div>
                        <div class="flex items-center gap-2">
                            <MapPin class="text-accent h-3 w-3" />
                            <a class="text-sm text-gray-400 " href="">123 Range Street, City</a>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="text-gray-800 mx-40">
            <div class="container pt-4 pb-8 flex px-40">
                <p class="text-gray-400 text-sm mt-4">
                    © 2026 Shooting Range. All rights reserved.
                </p>
            </div>
        </div>
    </footer>
</template>