<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const page = usePage();

defineProps({
    materis: {
        type: Array,
        required: true,
    },
});

const Layout = computed(() => {
    return page.props.auth?.user ? AuthenticatedLayout : GuestLayout;
});

// Helper function to strip HTML tags
const stripHtml = (html) => {
    const tmp = document.createElement('DIV');
    tmp.innerHTML = html;
    return tmp.textContent || tmp.innerText || '';
};

// Helper function to format date
const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric'
    });
};
</script>

<template>
    <Head title="Materi Pembelajaran" />

    <component :is="Layout">
        <template #header v-if="page.props.auth?.user">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold leading-tight bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                        📚 Materi Pembelajaran
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Pelajari sesuatu yang baru hari ini
                    </p>
                </div>
            </div>
        </template>

        <div class="py-8 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 min-h-screen">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Hero Section untuk Guest -->
                <div v-if="!page.props.auth?.user" class="text-center mb-12 py-12">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">
                        Selamat Datang di <span class="bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">Simple LMS</span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-8">
                        Platform pembelajaran sederhana untuk mengembangkan skill Anda
                    </p>
                </div>

                <!-- Admin Action Button -->
                <div class="mb-8" v-if="page.props.auth?.user?.is_admin">
                    <Link
                        :href="route('admin.materi.create')"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:from-purple-700 hover:to-pink-700 transform hover:-translate-y-0.5 transition-all duration-200"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Buat Materi Baru
                    </Link>
                </div>

                <!-- Empty State -->
                <div v-if="materis.length === 0" class="text-center py-16">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-purple-100 to-pink-100 mb-4">
                        <svg class="w-10 h-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <p class="text-gray-600 text-lg">Belum ada materi yang tersedia.</p>
                    <p class="text-gray-500 text-sm mt-2">Materi akan muncul di sini setelah dipublikasikan</p>
                </div>

                <!-- Materi Grid -->
                <div v-else class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="(materi, index) in materis"
                        :key="materi.id"
                        class="group relative bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2"
                        :style="{ animationDelay: `${index * 100}ms` }"
                    >
                        <!-- Image -->
                        <div v-if="materi.image" class="w-full h-48 overflow-hidden">
                            <img 
                                :src="`/storage/${materi.image}`" 
                                :alt="materi.title"
                                class="w-full h-full object-cover"
                            />
                        </div>
                        <!-- Gradient Top Bar -->
                        <div class="h-2 bg-gradient-to-r from-purple-500 via-pink-500 to-orange-500"></div>
                        
                        <div class="p-6">

                            <!-- Icon Badge -->
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-purple-100 to-pink-100 group-hover:from-purple-200 group-hover:to-pink-200 transition-colors">
                                    <span class="text-2xl">📖</span>
                                </div>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Published
                                </span>
                            </div>

                            <Link
                                :href="route('materi.show', materi.slug)"
                                class="block"
                            >
                                <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors line-clamp-2">
                                    {{ materi.title }}
                                </h3>
                                <p
                                    class="text-sm text-gray-600 line-clamp-3 mb-4"
                                    v-html="stripHtml(materi.content.substring(0, 120)) + '...'"
                                ></p>

                                <!-- Tags -->
                                <div v-if="materi.tags && materi.tags.length > 0" class="flex flex-wrap gap-2 mb-4">
                                    <span
                                        v-for="tag in materi.tags"
                                        :key="tag.id"
                                        class="px-2 py-1 text-xs font-semibold rounded-full bg-gradient-to-r from-purple-100 to-pink-100 text-purple-800"
                                    >
                                        #{{ tag.name }}
                                    </span>
                                </div>
                                
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <div class="flex items-center text-xs text-gray-500">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        {{ formatDate(materi.created_at) }}
                                    </div>
                                    <span class="text-purple-600 font-semibold text-sm group-hover:underline">
                                        Baca selengkapnya →
                                    </span>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </component>
</template>

<style scoped>
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.grid > div {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}
</style>

