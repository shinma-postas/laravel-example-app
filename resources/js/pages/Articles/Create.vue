<script setup lang="ts">
import { store } from '@/actions/App/Http/Controllers/ArticleController';
import { Form, Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="新しい記事" />
    <main>
        <h1>新しい記事の作成</h1>
        <Form :action="store()" method="post" #default="{ processing }">
            <div>
                <label for="title">タイトル</label>
                <input type="text" id="title" name="title" />
            </div>
            <div>
                <label for="author">著者</label>
                <input type="text" id="author" name="author" />
            </div>
            <div>
                <label for="content">内容</label>
                <textarea id="content" name="content"></textarea>
            </div>
            <div>
                <label for="is_published">公開状態</label>
                <input
                    type="checkbox"
                    id="is_published"
                    name="is_published"
                    value="1"
                />
            </div>
            <button type="submit" :disabled="processing">
                {{ processing ? '作成中' : '作成' }}
            </button>
        </Form>
    </main>
</template>
