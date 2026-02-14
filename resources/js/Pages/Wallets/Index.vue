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

defineProps({
    wallets: Array,
});

const isModalOpen = ref(false);
const isEditing = ref(false);

const form = useForm({
    id: null,
    name: "",
    type: "cash",
    balance: 0,
    color: "#000000",
});

const openModal = () => {
    isEditing.value = false;
    form.reset();
    form.type = "cash";
    form.balance = 0;
    isModalOpen.value = true;
};

const editWallet = (wallet) => {
    isEditing.value = true;
    form.id = wallet.id;
    form.name = wallet.name;
    form.type = wallet.type;
    form.balance = wallet.balance;
    form.color = wallet.color;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
};

const submit = () => {
    if (isEditing.value) {
        form.put(route("wallets.update", form.id), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route("wallets.store"), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteWallet = (id) => {
    if (confirm("Are you sure you want to delete this wallet? All associated expenses will be deleted!")) {
        useForm({}).delete(route("wallets.destroy", id));
    }
};
</script>

<template>
    <Head title="Wallets" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Wallets
                </h2>
                <PrimaryButton @click="openModal">Add Wallet</PrimaryButton>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <ul class="space-y-4">
                        <li
                            v-for="wallet in wallets"
                            :key="wallet.id"
                            class="flex justify-between items-center p-4 border rounded-lg"
                        >
                            <div class="flex items-center gap-4">
                                <span
                                    class="w-6 h-6 rounded-full"
                                    :style="{ backgroundColor: wallet.color || '#ccc' }"
                                ></span>
                                <div>
                                    <div class="font-medium">{{ wallet.name }}</div>
                                    <div class="text-xs text-gray-500 capitalize">{{ wallet.type }}</div>
                                </div>
                                <div class="font-bold text-lg ml-4">
                                    ${{ wallet.balance }}
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button
                                    @click="editWallet(wallet)"
                                    class="text-indigo-600 hover:text-indigo-900"
                                >
                                    Edit
                                </button>
                                <DangerButton @click="deleteWallet(wallet.id)">
                                    Delete
                                </DangerButton>
                            </div>
                        </li>
                    </ul>
                    <p
                        v-if="!wallets.length"
                        class="text-center text-gray-500 mt-4"
                    >
                        No wallets found. Create one!
                    </p>
                </div>
            </div>
        </div>

        <Modal :show="isModalOpen" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ isEditing ? "Edit" : "Create" }} Wallet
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
                        <InputLabel for="type" value="Type" />
                        <select
                            id="type"
                            v-model="form.type"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            required
                        >
                            <option value="cash">Cash</option>
                            <option value="bank">Bank</option>
                            <option value="credit_card">Credit Card</option>
                            <option value="other">Other</option>
                        </select>
                        <InputError :message="form.errors.type" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="balance" value="Balance" />
                        <TextInput
                            id="balance"
                            type="number"
                            step="0.01"
                            v-model="form.balance"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError :message="form.errors.balance" class="mt-2" />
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
