<script setup lang="ts">
import type { Article } from '@/types/article';
import { Head } from '@inertiajs/vue3';

const { article } = defineProps<{ article: Article }>();
</script>

<template>
    <Head :title="article.title" />
    <main>
        <h1>{{ article.title }}</h1>
        <p>著者: {{ article.author }}</p>
        <p>内容: {{ article.content }}</p>
        <p>公開状態: {{ article.is_published ? '公開' : '非公開' }}</p>
    </main>
</template>
