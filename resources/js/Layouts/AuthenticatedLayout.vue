<script setup lang="ts">
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link } from '@inertiajs/vue3';
import { LayoutDashboard, Settings, UserCircle, LogOut, Menu, X } from 'lucide-vue-next';

const showingNavigationDropdown = ref(false);
</script>

<template>
    <div class="min-h-screen bg-[#050505] text-gray-300 selection:bg-indigo-500/30">
        <nav class="border-b border-gray-800/50 bg-[#0a0a0a]/80 backdrop-blur-xl sticky top-0 z-50">
            <!-- Primary Navigation Menu -->
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 justify-between items-center">
                    <div class="flex items-center space-x-10">
                        <!-- Logo -->
                        <div class="flex shrink-0 items-center">
                            <Link :href="route('dashboard')" class="flex items-center space-x-2 group">
                                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center group-hover:rotate-6 transition-transform">
                                    <span class="text-white font-black text-xs">PF</span>
                                </div>
                                <span class="text-white font-bold text-lg tracking-tight">PRDForge</span>
                            </Link>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden space-x-1 sm:flex">
                            <NavLink :href="route('dashboard')" :active="route().current('dashboard')">
                                <LayoutDashboard class="w-4 h-4 mr-2" />
                                Dashboard
                            </NavLink>
                            <NavLink v-if="$page.props.auth.user.is_admin" :href="route('admin.providers.index')" :active="route().current('admin.*')">
                                <Settings class="w-4 h-4 mr-2" />
                                Admin
                            </NavLink>
                        </div>
                    </div>

                    <div class="hidden sm:ms-6 sm:flex sm:items-center">
                        <!-- Settings Dropdown -->
                        <div class="relative ms-3">
                            <Dropdown align="right" width="48">
                                <template #trigger>
                                    <button class="flex items-center space-x-3 p-1.5 rounded-xl hover:bg-gray-800/50 transition-colors border border-transparent hover:border-gray-700/50 group">
                                        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center text-white font-bold text-xs uppercase">
                                            {{ $page.props.auth.user.name.substring(0, 2) }}
                                        </div>
                                        <span class="text-sm font-medium text-gray-300 group-hover:text-white transition-colors">{{ $page.props.auth.user.name }}</span>
                                        <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                    </button>
                                </template>

                                <template #content>
                                    <div class="p-2 space-y-1 bg-[#121212] border border-gray-800 rounded-xl shadow-2xl">
                                        <DropdownLink :href="route('profile.edit')" class="flex items-center px-3 py-2 text-sm rounded-lg hover:bg-gray-800 transition-colors">
                                            <UserCircle class="w-4 h-4 mr-2" />
                                            Profile
                                        </DropdownLink>
                                        <div class="h-px bg-gray-800 my-1"></div>
                                        <DropdownLink :href="route('logout')" method="post" as="button" class="flex items-center w-full px-3 py-2 text-sm text-red-400 rounded-lg hover:bg-red-500/10 transition-colors">
                                            <LogOut class="w-4 h-4 mr-2" />
                                            Log Out
                                        </DropdownLink>
                                    </div>
                                </template>
                            </Dropdown>
                        </div>
                    </div>

                    <!-- Hamburger -->
                    <div class="-me-2 flex items-center sm:hidden">
                        <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="p-2 rounded-lg text-gray-400 hover:bg-gray-800 transition-colors">
                            <Menu v-if="!showingNavigationDropdown" class="w-6 h-6" />
                            <X v-else class="w-6 h-6" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Responsive Navigation Menu -->
            <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="sm:hidden bg-[#0a0a0a] border-t border-gray-800">
                <div class="space-y-1 pb-3 pt-2">
                    <ResponsiveNavLink :href="route('dashboard')" :active="route().current('dashboard')">
                        Dashboard
                    </ResponsiveNavLink>
                    <ResponsiveNavLink v-if="$page.props.auth.user.is_admin" :href="route('admin.providers.index')" :active="route().current('admin.*')">
                        Admin
                    </ResponsiveNavLink>
                </div>
                <div class="border-t border-gray-800 pb-1 pt-4">
                    <div class="px-4 flex items-center space-x-3 mb-3">
                        <div class="w-10 h-10 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold">{{ $page.props.auth.user.name.substring(0, 2) }}</div>
                        <div>
                            <div class="text-base font-medium text-white">{{ $page.props.auth.user.name }}</div>
                            <div class="text-sm font-medium text-gray-500">{{ $page.props.auth.user.email }}</div>
                        </div>
                    </div>
                    <div class="mt-3 space-y-1">
                        <ResponsiveNavLink :href="route('profile.edit')">Profile</ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('logout')" method="post" as="button" class="text-red-400">Log Out</ResponsiveNavLink>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        <header v-if="$slots.header" class="bg-[#0a0a0a]/50 border-b border-gray-800/30">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Page Content -->
        <main>
            <slot />
        </main>
        
        <footer class="border-t border-gray-800/30 py-8 mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-600 text-sm">
                &copy; {{ new Date().getFullYear() }} PRDForge. Powered by Advanced AI.
            </div>
        </footer>
    </div>
</template>

<style>
/* Smooth transitions for all elements */
* {
    transition-property: background-color, border-color, color, fill, stroke, opacity, box-shadow, transform;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}

/* Custom scrollbar for premium feel */
::-webkit-scrollbar {
    width: 10px;
}
::-webkit-scrollbar-track {
    background: #050505;
}
::-webkit-scrollbar-thumb {
    background: #1a1a1a;
    border-radius: 5px;
    border: 2px solid #050505;
}
::-webkit-scrollbar-thumb:hover {
    background: #252525;
}
</style>
