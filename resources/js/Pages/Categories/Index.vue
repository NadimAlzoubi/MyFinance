<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import Modal from "@/Components/App/Modal.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import InputError from "@/Components/InputError.vue";
import DangerButton from "@/Components/DangerButton.vue";
import Pagination from "@/Components/Pagination.vue";

defineProps({
    categories: Array,
});

const isModalOpen = ref(false);
const isEditing = ref(false);

const form = useForm({
    id: null,
    name: "",
    color: "#000000",
});

const openModal = () => {
    isEditing.value = false;
    form.reset();
    isModalOpen.value = true;
};

const editCategory = (category) => {
    isEditing.value = true;
    form.id = category.id;
    form.name = category.name;
    form.color = category.color;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
};

const submit = () => {
    if (isEditing.value) {
        form.put(route("categories.update", form.id), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route("categories.store"), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteCategory = (id) => {
    if (confirm("Are you sure you want to delete this category?")) {
        useForm({}).delete(route("categories.destroy", id));
    }
};
</script>

<template>
    <Head title="Categories" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Categories
                </h2>
                <PrimaryButton @click="openModal">Add Category</PrimaryButton>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div
                    class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6"
                >
                    <ul class="space-y-4">
                        <li
                            v-for="category in categories"
                            :key="category.id"
                            class="flex justify-between items-center p-4 border rounded-lg"
                        >
                            <div class="flex items-center gap-4">
                                <span
                                    class="w-6 h-6 rounded-full"
                                    :style="{ backgroundColor: category.color }"
                                ></span>
                                <span class="font-medium">{{
                                    category.name
                                }}</span>
                                <span
                                    v-if="!category.user_id"
                                    class="text-xs bg-gray-200 text-gray-600 px-2 py-1 rounded-full"
                                    >Global</span
                                >
                            </div>
                            <div class="flex gap-2">
                                <button
                                    @click="editCategory(category)"
                                    class="text-indigo-600 hover:text-indigo-900"
                                    v-if="category.user_id"
                                >
                                    Edit
                                </button>
                                <DangerButton
                                    @click="deleteCategory(category.id)"
                                    :disabled="category.expenses_count > 0"
                                    :class="{
                                        'opacity-50 cursor-not-allowed':
                                            category.expenses_count > 0,
                                    }"
                                    v-if="category.user_id"
                                >
                                    Delete
                                </DangerButton>
                            </div>
                        </li>
                    </ul>
                    <p
                        v-if="!categories.length"
                        class="text-center text-gray-500 mt-4"
                    >
                        No categories found. Create one!
                    </p>
                </div>
            </div>
        </div>

        <Modal :show="isModalOpen" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ isEditing ? "Edit" : "Create" }} Category
                </h2>
                <form @submit.prevent="submit" class="mt-6 space-y-6">
                    <div>
                        <InputLabel for="name" value="Name" />
                        <TextInput
                            id="name"
                            type="text"
                            v-model="form.name"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="color" value="Color" />
                        <TextInput
                            id="color"
                            type="color"
                            v-model="form.color"
                            class="mt-1 block w-full"
                        />
                        <InputError :message="form.errors.color" class="mt-2" />
                    </div>
                    <div class="flex justify-end">
                        <PrimaryButton :disabled="form.processing">{{
                            isEditing ? "Update" : "Create"
                        }}</PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
