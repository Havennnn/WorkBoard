<script setup>
import Navbar from '../Components/Navbar.vue';
import Footer from '../Components/Footer.vue';
</script>

<template>
<div id="app-layout">
    <header>
        <Navbar />
    </header>

    <main>
        <slot />
    </main>

    <footer>
        <Footer />
    </footer>
</div>
</template>