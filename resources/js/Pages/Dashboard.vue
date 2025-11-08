<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({}),
    },
    recent_progress: {
        type: Array,
        default: () => [],
    },
    materi_belum_dikerjakan: {
        type: Array,
        default: () => [],
    },
});

const isAdmin = computed(() => page.props.auth?.user?.is_admin ?? false);
const isPeserta = computed(() => page.props.auth?.user?.is_peserta ?? false);

const formatDate = (dateString) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                    🎯 Dashboard
            </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Selamat datang, {{ page.props.auth?.user?.name }}!
                </p>
            </div>
        </template>

        <div class="py-8 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 min-h-screen">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Admin Dashboard -->
                <div v-if="isAdmin" class="space-y-6">
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-transform">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-purple-100 text-sm font-medium">Total Materi</p>
                                    <p class="text-3xl font-bold mt-2">{{ stats.total_materi ?? 0 }}</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">📚</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-transform">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-blue-100 text-sm font-medium">Materi Published</p>
                                    <p class="text-3xl font-bold mt-2">{{ stats.materi_published ?? 0 }}</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">✅</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-transform">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-green-100 text-sm font-medium">Total Peserta</p>
                                    <p class="text-3xl font-bold mt-2">{{ stats.total_peserta ?? 0 }}</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">👥</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Quick Actions</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <Link
                                :href="route('admin.materi.create')"
                                class="flex items-center gap-4 p-6 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl border-2 border-purple-200 hover:border-purple-400 hover:shadow-lg transition-all"
                            >
                                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">Buat Materi Baru</p>
                                    <p class="text-sm text-gray-600">Tambahkan materi pembelajaran baru</p>
                                </div>
                            </Link>

                            <Link
                                :href="route('admin.materi.index')"
                                class="flex items-center gap-4 p-6 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl border-2 border-blue-200 hover:border-blue-400 hover:shadow-lg transition-all"
                            >
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">Kelola Materi</p>
                                    <p class="text-sm text-gray-600">Lihat dan edit semua materi</p>
                                </div>
                            </Link>

                            <Link
                                :href="route('admin.users.index')"
                                class="flex items-center gap-4 p-6 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border-2 border-green-200 hover:border-green-400 hover:shadow-lg transition-all"
                            >
                                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">Kelola User</p>
                                    <p class="text-sm text-gray-600">Lihat dan edit semua user</p>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Peserta Dashboard -->
                <div v-else-if="isPeserta" class="space-y-6">
                    <!-- Welcome Card -->
                    <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl shadow-xl p-8 text-white">
                        <h3 class="text-2xl font-bold mb-2">🎓 Selamat Belajar!</h3>
                        <p class="text-purple-100">
                            Mulai perjalanan pembelajaran Anda dengan menjelajahi materi yang tersedia
                        </p>
                    </div>

                    <!-- Progress Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-transform">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-purple-100 text-sm font-medium">Total Materi</p>
                                    <p class="text-3xl font-bold mt-2">{{ stats.total_materi ?? 0 }}</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">📚</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-transform">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-green-100 text-sm font-medium">Materi Selesai</p>
                                    <p class="text-3xl font-bold mt-2">{{ stats.materi_selesai ?? 0 }}</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">✅</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-transform">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-blue-100 text-sm font-medium">Progress</p>
                                    <p class="text-3xl font-bold mt-2">{{ stats.persentase_progress ?? 0 }}%</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">📈</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Card -->
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">📊 Progress Belajar</h3>
                        
                        <!-- Progress Bar -->
                        <div class="mb-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-700">Progress Keseluruhan</span>
                                <span class="text-sm font-bold text-gray-900">{{ stats.materi_selesai ?? 0 }} / {{ stats.total_materi ?? 0 }} Materi</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                                <div
                                    class="h-full bg-gradient-to-r from-purple-500 to-pink-500 rounded-full transition-all duration-500 ease-out"
                                    :style="{ width: (stats.persentase_progress ?? 0) + '%' }"
                                ></div>
                            </div>
                            <p class="text-sm text-gray-500 mt-2">
                                {{ stats.materi_belum_selesai ?? 0 }} materi belum dikerjakan
                            </p>
                        </div>

                        <!-- Recent Progress -->
                        <div v-if="recent_progress && recent_progress.length > 0" class="mb-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">✅ Materi yang Sudah Selesai</h4>
                            <div class="space-y-3">
                                <Link
                                    v-for="progress in recent_progress"
                                    :key="progress.id"
                                    :href="route('materi.show', progress.materi.slug)"
                                    class="flex items-center gap-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border-2 border-green-200 hover:border-green-400 hover:shadow-md transition-all"
                                >
                                    <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <span class="text-white text-xl">✓</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-900">{{ progress.materi.title }}</p>
                                        <p class="text-sm text-gray-600">Selesai pada {{ formatDate(progress.updated_at) }}</p>
                                    </div>
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </Link>
                            </div>
                        </div>

                        <!-- Materi Belum Dikerjakan -->
                        <div v-if="materi_belum_dikerjakan && materi_belum_dikerjakan.length > 0">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">📖 Materi yang Belum Dikerjakan</h4>
                            <div class="space-y-3">
                                <Link
                                    v-for="materi in materi_belum_dikerjakan"
                                    :key="materi.id"
                                    :href="route('materi.show', materi.slug)"
                                    class="flex items-center gap-4 p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl border-2 border-purple-200 hover:border-purple-400 hover:shadow-md transition-all"
                                >
                                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <span class="text-white text-xl">📖</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-900">{{ materi.title }}</p>
                                        <div v-if="materi.tags && materi.tags.length > 0" class="flex flex-wrap gap-2 mt-1">
                                            <span
                                                v-for="tag in materi.tags"
                                                :key="tag.id"
                                                class="px-2 py-1 text-xs bg-purple-100 text-purple-700 rounded-full"
                                            >
                                                {{ tag.name }}
                                            </span>
                                        </div>
                                    </div>
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </Link>
                            </div>
                        </div>

                        <!-- Empty States -->
                        <div v-if="(!recent_progress || recent_progress.length === 0) && (!materi_belum_dikerjakan || materi_belum_dikerjakan.length === 0)" class="text-center py-8">
                            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-gradient-to-br from-green-100 to-emerald-100 mb-4">
                                <span class="text-4xl">📈</span>
                            </div>
                            <p class="text-gray-600">Mulai belajar dengan mengakses materi yang tersedia</p>
                            <Link
                                :href="route('materi.index')"
                                class="inline-block mt-4 px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-semibold hover:from-purple-700 hover:to-pink-700 transition-all"
                            >
                                Lihat Semua Materi
                            </Link>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Mulai Belajar</h3>
                        <Link
                            :href="route('materi.index')"
                            class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-bold text-lg hover:from-purple-700 hover:to-pink-700 shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200"
                        >
                            <span class="text-2xl">📖</span>
                            Lihat Semua Materi
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
