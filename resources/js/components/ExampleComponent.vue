<template>
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                Laravel + Vue 3 + Bootstrap 5
            </div>
            <div class="card-body">
                <p class="card-text">Button clicked: <strong>{{ count }}</strong> times.</p>
                <button class="btn btn-success" @click="count++">
                    Click Me
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const count = ref(0);
</script>

