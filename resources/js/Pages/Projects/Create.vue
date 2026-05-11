<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Sparkles, ArrowRight, Loader2 } from 'lucide-vue-next';

const form = useForm({
    title: '',
    description: '',
});

const submit = () => {
    form.post(route('projects.store'));
};
</script>

<template>
    <Head title="Create Project" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-white leading-tight">Start New PRD</h2>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-gray-900 border border-gray-800 overflow-hidden shadow-sm sm:rounded-2xl">
                    <div class="p-8">
                        <div class="flex items-center mb-8">
                            <div class="w-12 h-12 bg-indigo-600/20 rounded-xl flex items-center justify-center mr-4">
                                <Sparkles class="w-6 h-6 text-indigo-400" />
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Step 1: Product Idea</h3>
                                <p class="text-gray-400">Describe your product idea to generate clarification questions.</p>
                            </div>
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-300 mb-2">Product Name</label>
                                <input
                                    id="title"
                                    v-model="form.title"
                                    type="text"
                                    placeholder="e.g. PRDForge - AI PRD SaaS"
                                    class="w-full bg-gray-800 border-gray-700 rounded-lg text-white focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    required
                                />
                                <div v-if="form.errors.title" class="text-red-400 text-xs mt-1">{{ form.errors.title }}</div>
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-300 mb-2">The Big Idea</label>
                                <textarea
                                    id="description"
                                    v-model="form.description"
                                    rows="6"
                                    placeholder="What problem are you solving? What is the core value proposition?"
                                    class="w-full bg-gray-800 border-gray-700 rounded-lg text-white focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    required
                                ></textarea>
                                <div v-if="form.errors.description" class="text-red-400 text-xs mt-1">{{ form.errors.description }}</div>
                            </div>

                            <div class="flex justify-end">
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white font-semibold rounded-lg transition-all shadow-lg shadow-indigo-500/20"
                                >
                                    <template v-if="form.processing">
                                        <Loader2 class="w-5 h-5 mr-2 animate-spin" />
                                        Processing...
                                    </template>
                                    <template v-else>
                                        Generate Questions
                                        <ArrowRight class="w-5 h-5 ml-2" />
                                    </template>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
