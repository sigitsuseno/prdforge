<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Plus, FileText, Clock, ChevronRight } from 'lucide-vue-next';

defineProps({
    projects: Array,
});

const getStatusColor = (status) => {
    switch (status) {
        case 'completed': return 'text-emerald-400 bg-emerald-400/10';
        case 'failed': return 'text-red-400 bg-red-400/10';
        default: return 'text-amber-400 bg-amber-400/10';
    }
};
</script>

<template>
    <Head title="Projects" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">My Projects</h2>
                <Link
                    :href="route('projects.create')"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-lg shadow-indigo-500/20"
                >
                    <Plus class="w-4 h-4 mr-2" />
                    New Project
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div v-if="projects.length === 0" class="text-center py-20 bg-gray-900/50 rounded-2xl border border-gray-800">
                    <FileText class="w-16 h-16 text-gray-700 mx-auto mb-4" />
                    <h3 class="text-lg font-medium text-gray-300">No projects yet</h3>
                    <p class="text-gray-500 mt-2">Start by creating your first PRD project.</p>
                    <Link
                        :href="route('projects.create')"
                        class="mt-6 inline-flex items-center text-indigo-400 hover:text-indigo-300 transition-colors"
                    >
                        Create Project <ChevronRight class="w-4 h-4 ml-1" />
                    </Link>
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="project in projects"
                        :key="project.id"
                        class="bg-gray-900 border border-gray-800 rounded-2xl p-6 hover:border-gray-700 transition-all duration-300 group"
                    >
                        <div class="flex justify-between items-start mb-4">
                            <div :class="['px-2.5 py-0.5 rounded-full text-xs font-medium uppercase tracking-wider', getStatusColor(project.status)]">
                                {{ project.status.replace('_', ' ') }}
                            </div>
                            <div class="text-gray-500 text-xs flex items-center">
                                <Clock class="w-3 h-3 mr-1" />
                                {{ new Date(project.updated_at).toLocaleDateString() }}
                            </div>
                        </div>

                        <h3 class="text-lg font-semibold text-white group-hover:text-indigo-400 transition-colors mb-2">
                            {{ project.title }}
                        </h3>
                        <p class="text-gray-400 text-sm line-clamp-2 mb-6">
                            {{ project.description }}
                        </p>

                        <div class="flex items-center justify-between mt-auto pt-6 border-t border-gray-800">
                            <div class="text-gray-500 text-xs">
                                Version: v{{ project.latest_revision?.version_number || 0 }}
                            </div>
                            <Link
                                :href="route('projects.show', project.id)"
                                class="text-indigo-400 hover:text-indigo-300 text-sm font-medium flex items-center"
                            >
                                View PRD <ChevronRight class="w-4 h-4 ml-1" />
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
