<script setup lang="ts">
import CounterButton from './CounterButton.vue';
</script>

<template>
    <CounterButton v-slot="slotProps">
        <span class="bird-name">カラス</span>の数: {{ slotProps.count }} 羽
    </CounterButton>

    <CounterButton #default="{ count }">
        <span class="bird-name">カラス</span>の数: {{ count }} 羽
    </CounterButton>
</template>

<style scoped>
.bird-name {
    font-weight: bold;
    color: #1e90ff;
}
</style>
