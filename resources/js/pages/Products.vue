<script setup lang="ts">
const { title, itemCount } = defineProps<{
    title: string;
    itemCount: number;
}>();
</script>

<template>
    <Head :title="title" />
    <h1>商品一覧</h1>
    <p>商品数: {{ itemCount }}</p>
</template>
