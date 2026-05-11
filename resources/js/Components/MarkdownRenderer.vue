<script setup>
import { computed } from 'vue';
import { marked } from 'marked';

const props = defineProps({
    content: {
        type: String,
        default: '',
    },
});

const htmlContent = computed(() => {
    return marked.parse(props.content);
});
</script>

<template>
    <div class="prose prose-invert max-w-none prose-headings:font-bold prose-h1:text-3xl prose-h2:text-2xl prose-p:text-gray-300" v-html="htmlContent"></div>
</template>

<style>
/* Custom prose styles if needed */
.prose pre {
    background: #1a1a1a !important;
    border: 1px solid #333;
}
</style>
