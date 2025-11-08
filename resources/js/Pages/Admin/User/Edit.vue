<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    role: props.user.role,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.put(route('admin.users.update', props.user.id));
};
</script>

<template>
    <Head title="Edit User" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                    ✏️ Edit User
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Perbarui informasi user
                </p>
            </div>
        </template>

        <div class="py-8 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 min-h-screen">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="h-2 bg-gradient-to-r from-purple-500 via-pink-500 to-orange-500"></div>
                    <div class="p-8">
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Name -->
                            <div>
                                <label
                                    for="name"
                                    class="block text-sm font-bold text-gray-700 mb-2"
                                >
                                    👤 Nama
                                </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    placeholder="Masukkan nama..."
                                    class="mt-1 block w-full rounded-xl border-2 border-gray-200 px-4 py-3 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors"
                                    required
                                />
                                <div
                                    v-if="form.errors.name"
                                    class="mt-2 text-sm text-red-600 bg-red-50 p-2 rounded-lg"
                                >
                                    {{ form.errors.name }}
                                </div>
                            </div>

                            <!-- Email -->
                            <div>
                                <label
                                    for="email"
                                    class="block text-sm font-bold text-gray-700 mb-2"
                                >
                                    📧 Email
                                </label>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    placeholder="Masukkan email..."
                                    class="mt-1 block w-full rounded-xl border-2 border-gray-200 px-4 py-3 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors"
                                    required
                                />
                                <div
                                    v-if="form.errors.email"
                                    class="mt-2 text-sm text-red-600 bg-red-50 p-2 rounded-lg"
                                >
                                    {{ form.errors.email }}
                                </div>
                            </div>

                            <!-- Role -->
                            <div>
                                <label
                                    for="role"
                                    class="block text-sm font-bold text-gray-700 mb-2"
                                >
                                    🎭 Role
                                </label>
                                <select
                                    id="role"
                                    v-model="form.role"
                                    class="mt-1 block w-full rounded-xl border-2 border-gray-200 px-4 py-3 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors"
                                    required
                                >
                                    <option value="peserta">Peserta</option>
                                    <option value="admin">Admin</option>
                                </select>
                                <div
                                    v-if="form.errors.role"
                                    class="mt-2 text-sm text-red-600 bg-red-50 p-2 rounded-lg"
                                >
                                    {{ form.errors.role }}
                                </div>
                            </div>

                            <!-- Password -->
                            <div>
                                <label
                                    for="password"
                                    class="block text-sm font-bold text-gray-700 mb-2"
                                >
                                    🔒 Password (Kosongkan jika tidak ingin mengubah)
                                </label>
                                <input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    placeholder="Masukkan password baru..."
                                    class="mt-1 block w-full rounded-xl border-2 border-gray-200 px-4 py-3 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors"
                                />
                                <div
                                    v-if="form.errors.password"
                                    class="mt-2 text-sm text-red-600 bg-red-50 p-2 rounded-lg"
                                >
                                    {{ form.errors.password }}
                                </div>
                            </div>

                            <!-- Password Confirmation -->
                            <div v-if="form.password">
                                <label
                                    for="password_confirmation"
                                    class="block text-sm font-bold text-gray-700 mb-2"
                                >
                                    🔒 Konfirmasi Password
                                </label>
                                <input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    placeholder="Konfirmasi password baru..."
                                    class="mt-1 block w-full rounded-xl border-2 border-gray-200 px-4 py-3 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors"
                                />
                                <div
                                    v-if="form.errors.password_confirmation"
                                    class="mt-2 text-sm text-red-600 bg-red-50 p-2 rounded-lg"
                                >
                                    {{ form.errors.password_confirmation }}
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200">
                                <Link
                                    :href="route('admin.users.index')"
                                    class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition-colors"
                                >
                                    Batal
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-bold hover:from-purple-700 hover:to-pink-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <span v-if="form.processing">Memperbarui...</span>
                                    <span v-else>💾 Perbarui User</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

