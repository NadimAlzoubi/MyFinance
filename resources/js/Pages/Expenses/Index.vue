<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import Modal from "@/Components/App/Modal.vue";
import { Head, useForm, router } from "@inertiajs/vue3";
import { ref, watch } from "vue";
import { format } from "date-fns";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import InputError from "@/Components/InputError.vue";
import Pagination from "@/Components/Pagination.vue";

const props = defineProps({
    expenses: Object,
    categories: Array,
    wallets: Array,
    filters: Object,
});

const isModalOpen = ref(false);
const isEditing = ref(false);

const form = useForm({
    id: null,
    amount: "",
    wallet_id: "",
    category_id: "",
    note: "",
    spent_at: format(new Date(), "yyyy-MM-dd"),
});

const filtersForm = ref({
    from_date: props.filters.from_date || "",
    to_date: props.filters.to_date || "",
    category_id: props.filters.category_id || "",
    wallet_id: props.filters.wallet_id || "",
});

watch(
    filtersForm,
    (newFilters) => {
        router.get(route("expenses.index"), newFilters, {
            preserveState: true,
            replace: true,
        });
    },
    { deep: true }
);

const openModal = () => {
    isEditing.value = false;
    form.reset();
    form.spent_at = format(new Date(), "yyyy-MM-dd");
    isModalOpen.value = true;
};

const editExpense = (expense) => {
    isEditing.value = true;
    form.id = expense.id;
    form.amount = expense.amount;
    form.wallet_id = expense.wallet_id;
    form.category_id = expense.category_id;
    form.note = expense.note;
    form.spent_at = new Date(expense.spent_at).toISOString().slice(0, 10);
    isModalOpen.value = true;
};

const closeModal = () => (isModalOpen.value = false);

const submit = () => {
    const options = { onSuccess: () => closeModal() };
    if (isEditing.value) {
        form.put(route("expenses.update", form.id), options);
    } else {
        form.post(route("expenses.store"), options);
    }
};

const deleteExpense = (id) => {
    if (confirm("Are you sure?")) {
        router.delete(route("expenses.destroy", id), { preserveScroll: true });
    }
};
</script>
<template>
    <Head title="Expenses" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Expenses
                </h2>
                <PrimaryButton @click="openModal">Add Expense</PrimaryButton>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-4 rounded-lg shadow-sm mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <InputLabel for="from_date" value="From" />
                            <TextInput
                                type="date"
                                id="from_date"
                                v-model="filtersForm.from_date"
                                class="w-full mt-1"
                            />
                        </div>
                        <div>
                            <InputLabel for="to_date" value="To" />
                            <TextInput
                                type="date"
                                id="to_date"
                                v-model="filtersForm.to_date"
                                class="w-full mt-1"
                            />
                        </div>
                        <div>
                            <InputLabel for="category_id" value="Category" />
                            <select
                                id="category_id"
                                v-model="filtersForm.category_id"
                                class="w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            >
                                <option value="">All</option>
                                <option
                                    v-for="cat in categories"
                                    :key="cat.id"
                                    :value="cat.id"
                                >
                                    {{ cat.name }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <InputLabel for="wallet_id" value="Wallet" />
                            <select
                                id="wallet_id"
                                v-model="filtersForm.wallet_id"
                                class="w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            >
                                <option value="">All</option>
                                <option
                                    v-for="wallet in wallets"
                                    :key="wallet.id"
                                    :value="wallet.id"
                                >
                                    {{ wallet.name }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
                                >
                                    #
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
                                >
                                    Date
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
                                >
                                    Category
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
                                >
                                    Wallet
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
                                >
                                    Amount
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
                                >
                                    Note
                                </th>
                                <th
                                    class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase"
                                >
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr
                                v-for="expense in expenses.data"
                                :key="expense.id"
                            >
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ expense.id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{
                                        new Date(expense.spent_at)
                                            .toISOString()
                                            .slice(0, 10)
                                    }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                        :style="{
                                            backgroundColor:
                                                expense.category.color + '33',
                                            color: expense.category.color,
                                        }"
                                    >
                                        {{ expense.category.name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-900">{{ expense.wallet ? expense.wallet.name : '-' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    ${{ expense.amount }}
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap max-w-sm truncate"
                                >
                                    {{ expense.note }}
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"
                                >
                                    <button
                                        @click="editExpense(expense)"
                                        class="text-indigo-600 hover:text-indigo-900 mr-4"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        @click="deleteExpense(expense.id)"
                                        class="text-red-600 hover:text-red-900"
                                    >
                                        Delete
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!expenses.data.length">
                                <td
                                    colspan="5"
                                    class="px-6 py-4 text-center text-gray-500"
                                >
                                    No expenses found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <Pagination
                        :links="expenses.links"
                        :filters="filtersForm"
                    />
                </div>
            </div>
        </div>

        <Modal :show="isModalOpen" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ isEditing ? "Edit" : "Add" }} Expense
                </h2>
                <form @submit.prevent="submit" class="mt-6 space-y-4">
                    <div>
                        <InputLabel for="amount" value="Amount" />
                        <TextInput
                            id="amount"
                            type="number"
                            step="0.01"
                            v-model="form.amount"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError
                            :message="form.errors.amount"
                            class="mt-2"
                        />
                    </div>
                    <div>
                        <InputLabel for="category" value="Category" />
                        <select
                            id="category"
                            v-model="form.category_id"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        >
                            <option disabled value="">Select a category</option>
                            <option
                                v-for="cat in categories"
                                :key="cat.id"
                                :value="cat.id"
                            >
                                {{ cat.name }}
                            </option>
                        </select>
                        <InputError
                            :message="form.errors.category_id"
                            class="mt-2"
                        />
                    </div>
                    <div>
                        <InputLabel for="spent_at" value="Date" />
                        <TextInput
                            id="spent_at"
                            type="date"
                            v-model="form.spent_at"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError
                            :message="form.errors.spent_at"
                            class="mt-2"
                        />
                    </div>
                    <div>
                        <InputLabel for="wallet" value="Wallet" />
                        <select
                            id="wallet"
                            v-model="form.wallet_id"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            required
                        >
                            <option disabled value="">Select a wallet</option>
                            <option
                                v-for="wallet in wallets"
                                :key="wallet.id"
                                :value="wallet.id"
                            >
                                {{ wallet.name }} ({{ wallet.type }})
                            </option>
                        </select>
                        <InputError
                            :message="form.errors.wallet_id"
                            class="mt-2"
                        />
                    </div>
                    <div>
                        <InputLabel for="note" value="Note" />
                        <textarea
                            id="note"
                            v-model="form.note"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        ></textarea>
                        <InputError :message="form.errors.note" class="mt-2" />
                    </div>
                    <div class="flex justify-end">
                        <PrimaryButton :disabled="form.processing">{{
                            isEditing ? "Update" : "Save"
                        }}</PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
