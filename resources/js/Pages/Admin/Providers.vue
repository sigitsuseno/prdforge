<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { 
    Settings, 
    Plus, 
    Activity, 
    Cpu, 
    Key, 
    Trash2, 
    CheckCircle2,
    Database,
    DollarSign
} from 'lucide-vue-next';

const props = defineProps({
    providers: Array,
    stats: Object,
});

const form = useForm({
    name: '',
    driver: 'openai',
    api_key: '',
    default_model: '',
    is_active: false,
});

const submit = () => {
    form.post(route('admin.providers.store'), {
        onSuccess: () => form.reset()
    });
};

const toggleActive = (provider) => {
    useForm({
        name: provider.name,
        is_active: !provider.is_active,
    }).patch(route('admin.providers.update', provider.id));
};

const deleteProvider = (id) => {
    if (confirm('Are you sure?')) {
        useForm({}).delete(route('admin.providers.destroy', id));
    }
};
</script>

<template>
    <Head title="Admin - AI Providers" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-white leading-tight flex items-center">
                <Settings class="w-6 h-6 mr-2 text-indigo-400" />
                Admin Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6">
                        <div class="flex items-center text-gray-500 text-sm mb-2 uppercase tracking-wider font-bold">
                            <Cpu class="w-4 h-4 mr-2" />
                            Tokens In
                        </div>
                        <div class="text-3xl font-bold text-white">{{ stats.total_tokens_in.toLocaleString() }}</div>
                    </div>
                    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6">
                        <div class="flex items-center text-gray-500 text-sm mb-2 uppercase tracking-wider font-bold">
                            <Activity class="w-4 h-4 mr-2" />
                            Tokens Out
                        </div>
                        <div class="text-3xl font-bold text-white">{{ stats.total_tokens_out.toLocaleString() }}</div>
                    </div>
                    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6">
                        <div class="flex items-center text-gray-500 text-sm mb-2 uppercase tracking-wider font-bold">
                            <DollarSign class="w-4 h-4 mr-2" />
                            Est. Cost
                        </div>
                        <div class="text-3xl font-bold text-emerald-400">${{ stats.total_cost || '0.00' }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Providers List -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden">
                            <div class="p-6 border-b border-gray-800 flex justify-between items-center">
                                <h3 class="font-bold text-white uppercase tracking-wider text-sm flex items-center">
                                    <Database class="w-4 h-4 mr-2" />
                                    Configured Providers
                                </h3>
                            </div>
                            <div class="divide-y divide-gray-800">
                                <div v-if="providers.length === 0" class="p-12 text-center text-gray-500">
                                    No providers configured.
                                </div>
                                <div v-for="provider in providers" :key="provider.id" class="p-6 flex items-center justify-between">
                                    <div class="flex items-center space-x-4">
                                        <div :class="['w-10 h-10 rounded-lg flex items-center justify-center', provider.is_active ? 'bg-indigo-600/20 text-indigo-400' : 'bg-gray-800 text-gray-600']">
                                            <Cpu class="w-6 h-6" />
                                        </div>
                                        <div>
                                            <div class="flex items-center">
                                                <h4 class="font-bold text-white">{{ provider.name }}</h4>
                                                <span v-if="provider.is_active" class="ml-2 px-2 py-0.5 bg-emerald-500/10 text-emerald-500 text-[10px] uppercase font-bold rounded">Active</span>
                                            </div>
                                            <p class="text-xs text-gray-500 uppercase tracking-tighter">{{ provider.driver }} • {{ provider.default_model || 'default' }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <button 
                                            @click="toggleActive(provider)"
                                            class="px-3 py-1.5 text-xs font-semibold rounded-lg border transition-colors"
                                            :class="provider.is_active ? 'border-gray-700 text-gray-400 hover:text-white' : 'border-indigo-500 text-indigo-400 hover:bg-indigo-500/10'"
                                        >
                                            {{ provider.is_active ? 'Deactivate' : 'Set Active' }}
                                        </button>
                                        <button @click="deleteProvider(provider.id)" class="p-2 text-gray-500 hover:text-red-500 transition-colors">
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Add Provider Form -->
                    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 h-fit sticky top-6">
                        <h3 class="font-bold text-white uppercase tracking-wider text-sm mb-6 flex items-center">
                            <Plus class="w-4 h-4 mr-2" />
                            Add Provider
                        </h3>
                        <form @submit.prevent="submit" class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Display Name</label>
                                <input v-model="form.name" type="text" class="w-full bg-gray-800 border-gray-700 rounded-lg text-white text-sm" placeholder="e.g. OpenAI Production" required />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Driver</label>
                                <select v-model="form.driver" class="w-full bg-gray-800 border-gray-700 rounded-lg text-white text-sm">
                                    <option value="openai">OpenAI</option>
                                    <option value="anthropic">Anthropic</option>
                                    <option value="mock">Mock (Testing)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">API Key</label>
                                <div class="relative">
                                    <Key class="absolute left-3 top-2.5 w-4 h-4 text-gray-500" />
                                    <input v-model="form.api_key" type="password" class="w-full pl-10 bg-gray-800 border-gray-700 rounded-lg text-white text-sm" placeholder="sk-..." />
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Default Model</label>
                                <input v-model="form.default_model" type="text" class="w-full bg-gray-800 border-gray-700 rounded-lg text-white text-sm" placeholder="gpt-4o, claude-3-5-sonnet..." />
                            </div>
                            <div class="flex items-center">
                                <input id="is_active" v-model="form.is_active" type="checkbox" class="rounded bg-gray-800 border-gray-700 text-indigo-600 focus:ring-indigo-500" />
                                <label for="is_active" class="ml-2 text-sm text-gray-300">Set as active provider</label>
                            </div>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="w-full inline-flex items-center justify-center px-4 py-3 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white font-bold rounded-lg transition-all shadow-lg shadow-indigo-500/20"
                            >
                                <template v-if="form.processing">
                                    <Loader2 class="w-4 h-4 mr-2 animate-spin" />
                                    Saving...
                                </template>
                                <template v-else>
                                    Create Provider
                                </template>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
