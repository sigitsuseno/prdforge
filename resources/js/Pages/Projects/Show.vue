<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import MarkdownRenderer from '@/Components/MarkdownRenderer.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { 
    Clock, 
    Download, 
    RefreshCcw, 
    ChevronLeft, 
    Send, 
    Loader2, 
    CheckCircle2, 
    History,
    MessageSquare
} from 'lucide-vue-next';
import { ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    project: Object,
});

const answerForm = useForm({
    answers: props.project.responses.map(r => ({ id: r.id, answer: r.answer || '' }))
});

const feedbackForm = useForm({
    feedback: ''
});

const showHistory = ref(false);

const submitAnswers = () => {
    answerForm.post(route('projects.answers', props.project.id));
};

const regenerate = () => {
    feedbackForm.post(route('revisions.regenerate', props.project.id), {
        onSuccess: () => feedbackForm.reset()
    });
};

// Polling for status updates if generating
let interval = null;
onMounted(() => {
    if (['generating_questions', 'generating_prd', 'generating_revision'].includes(props.project.status)) {
        interval = setInterval(() => {
            router.reload({ only: ['project'] });
        }, 3000);
    }
});

onUnmounted(() => {
    if (interval) clearInterval(interval);
});
</script>

<template>
    <Head :title="project.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <Link :href="route('dashboard')" class="text-gray-400 hover:text-white transition-colors">
                        <ChevronLeft class="w-6 h-6" />
                    </Link>
                    <h2 class="font-semibold text-xl text-white leading-tight">{{ project.title }}</h2>
                </div>
                <div v-if="project.latest_revision" class="flex items-center space-x-3">
                    <a
                        :href="route('revisions.download', project.latest_revision.id)"
                        class="inline-flex items-center px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-200 text-sm font-medium rounded-lg transition-colors border border-gray-700"
                    >
                        <Download class="w-4 h-4 mr-2" />
                        Download .md
                    </a>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Status: Generating Questions / PRD -->
                <div v-if="['generating_questions', 'generating_prd', 'generating_revision'].includes(project.status)" class="bg-gray-900 border border-gray-800 rounded-2xl p-12 text-center">
                    <Loader2 class="w-16 h-16 text-indigo-500 mx-auto mb-6 animate-spin" />
                    <h3 class="text-2xl font-bold text-white mb-2">AI is working its magic...</h3>
                    <p class="text-gray-400">This usually takes 15-30 seconds. The page will refresh automatically.</p>
                </div>

                <!-- Status: Pending Clarification (Step 2/3) -->
                <div v-else-if="project.status === 'pending_clarification'" class="max-w-3xl mx-auto">
                    <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden shadow-xl">
                        <div class="p-8 border-b border-gray-800 bg-gray-900/50">
                            <h3 class="text-xl font-bold text-white mb-2">Step 2: Clarification</h3>
                            <p class="text-gray-400 text-sm">Please answer these questions to help the AI generate a more accurate PRD.</p>
                        </div>
                        <div class="p-8 space-y-8">
                            <div v-for="(answer, index) in answerForm.answers" :key="answer.id" class="space-y-3">
                                <label class="block text-sm font-semibold text-indigo-400 uppercase tracking-wider">
                                    {{ project.responses[index].category }}
                                </label>
                                <p class="text-white font-medium">{{ project.responses[index].question }}</p>
                                <textarea
                                    v-model="answer.answer"
                                    rows="3"
                                    class="w-full bg-gray-800 border-gray-700 rounded-lg text-white focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="Your answer..."
                                ></textarea>
                            </div>

                            <div class="flex justify-end pt-6">
                                <button
                                    @click="submitAnswers"
                                    :disabled="answerForm.processing"
                                    class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white font-semibold rounded-lg transition-all"
                                >
                                    <Send class="w-5 h-5 mr-2" />
                                    Generate Final PRD
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status: Completed (PRD Viewer) -->
                <div v-else class="flex flex-col lg:flex-row gap-8">
                    <!-- Sidebar: Revisions -->
                    <div class="w-full lg:w-80 space-y-6">
                        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6">
                            <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 flex items-center">
                                <History class="w-4 h-4 mr-2" />
                                Revision History
                            </h4>
                            <div class="space-y-4">
                                <div 
                                    v-for="rev in project.revisions" 
                                    :key="rev.id"
                                    class="relative pl-6 pb-4 border-l border-gray-800 last:pb-0"
                                >
                                    <div class="absolute left-[-5px] top-1 w-2.5 h-2.5 bg-gray-700 rounded-full" :class="{'bg-indigo-500 shadow-[0_0_8px_rgba(99,102,241,0.5)]': rev.id === project.latest_revision?.id}"></div>
                                    <div class="text-xs text-gray-500 mb-1">{{ new Date(rev.created_at).toLocaleString() }}</div>
                                    <div class="text-sm font-medium" :class="rev.id === project.latest_revision?.id ? 'text-white' : 'text-gray-400'">
                                        Version v{{ rev.version_number }}
                                    </div>
                                    <div v-if="rev.feedback" class="text-xs text-gray-600 italic mt-1 line-clamp-1">
                                        "{{ rev.feedback }}"
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Regenerate Widget -->
                        <div class="bg-indigo-900/20 border border-indigo-500/20 rounded-2xl p-6">
                            <h4 class="text-sm font-bold text-indigo-400 uppercase tracking-wider mb-4 flex items-center">
                                <MessageSquare class="w-4 h-4 mr-2" />
                                Request Revision
                            </h4>
                            <textarea
                                v-model="feedbackForm.feedback"
                                rows="3"
                                class="w-full bg-gray-900/50 border-gray-700 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500 mb-4"
                                placeholder="e.g. 'Add a section about mobile app requirements'"
                            ></textarea>
                            <button
                                @click="regenerate"
                                :disabled="feedbackForm.processing || !feedbackForm.feedback"
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-sm font-semibold rounded-lg transition-all"
                            >
                                <RefreshCcw class="w-4 h-4 mr-2" :class="{'animate-spin': feedbackForm.processing}" />
                                Regenerate
                            </button>
                        </div>
                    </div>

                    <!-- Main content: PRD -->
                    <div class="flex-1 bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden shadow-2xl">
                        <div class="p-8 lg:p-12">
                            <div v-if="project.latest_revision">
                                <MarkdownRenderer :content="project.latest_revision.content" />
                            </div>
                            <div v-else class="text-center py-20">
                                <p class="text-gray-500">No content generated yet.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
