
<script setup>
import Header from '@/Components/header.vue';
import Footer from '@/Components/footer.vue';

</script>

<template>
  <div>
    <Header />
    <main class="">
      <slot /> 
    </main>
    <Footer />
  </div>
</template>

