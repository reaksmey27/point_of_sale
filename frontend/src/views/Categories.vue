<script setup>
import { ref, onMounted, computed } from "vue";
import api from "../services/api";
import { useToast } from "../composables/useToast";
import ConfirmDialog from "../components/ConfirmDialog.vue";

const toast = useToast();

const categories = ref([]);
const loading = ref(false);
const search = ref("");

const form = ref({ id: null, name: "", description: "" });
const editing = computed(() => form.value.id !== null);
const saving = ref(false);

const confirmTarget = ref(null);

const load = async () => {
  loading.value = true;
  try {
    const res = await api.get("/categories", {
      params: search.value ? { search: search.value } : {},
    });
    categories.value = res.data.data;
  } catch (err) {
    toast.error(err.message);
  } finally {
    loading.value = false;
  }
};

const resetForm = () => {
  form.value = { id: null, name: "", description: "" };
};

const edit = (category) => {
  form.value = {
    id: category.id,
    name: category.name,
    description: category.description || "",
  };
};

const save = async () => {
  if (!form.value.name.trim()) {
    toast.error("Category name is required.");
    return;
  }

  saving.value = true;
  try {
    const payload = { name: form.value.name, description: form.value.description };

    if (editing.value) {
      await api.put(`/categories/${form.value.id}`, payload);
      toast.success("Category updated successfully.");
    } else {
      await api.post("/categories", payload);
      toast.success("Category created successfully.");
    }

    resetForm();
    await load();
  } catch (err) {
    toast.error(err.message);
  } finally {
    saving.value = false;
  }
};

const askRemove = (category) => {
  confirmTarget.value = category;
};

const confirmRemove = async () => {
  if (!confirmTarget.value) return;

  try {
    await api.delete(`/categories/${confirmTarget.value.id}`);
    toast.success("Category deleted successfully.");
    if (form.value.id === confirmTarget.value.id) resetForm();
    await load();
  } catch (err) {
    toast.error(err.message);
  } finally {
    confirmTarget.value = null;
  }
};

let searchTimeout;
const onSearchInput = () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(load, 300);
};

onMounted(load);
</script>

<template>
  <div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Categories</h1>

    <!-- Form -->
    <div class="bg-white p-5 rounded-lg shadow mb-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <input
          v-model="form.name"
          type="text"
          placeholder="Category name"
          class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
          @keyup.enter="save"
        />
        <input
          v-model="form.description"
          type="text"
          placeholder="Description (optional)"
          class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
          @keyup.enter="save"
        />
      </div>

      <div class="mt-4 flex gap-3">
        <button
          @click="save"
          :disabled="saving"
          class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white px-6 py-2 rounded-lg shadow"
        >
          {{ editing ? "Update Category" : "Add Category" }}
        </button>

        <button
          v-if="editing"
          @click="resetForm"
          class="px-6 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
        >
          Cancel
        </button>
      </div>
    </div>

    <!-- Search -->
    <div class="mb-4">
      <input
        v-model="search"
        @input="onSearchInput"
        type="text"
        placeholder="Search categories..."
        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
      />
    </div>

    <!-- List -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
      <div v-if="loading" class="p-4 text-gray-500 text-center">Loading...</div>

      <template v-else>
        <div
          v-for="c in categories"
          :key="c.id"
          class="flex items-center justify-between px-4 py-3 border-b hover:bg-gray-50"
        >
          <div>
            <span class="text-gray-800 font-medium">{{ c.name }}</span>
            <span v-if="c.description" class="text-gray-500 text-sm ml-2">{{ c.description }}</span>
            <span class="text-gray-400 text-xs ml-2">({{ c.products_count }} products)</span>
          </div>

          <div class="flex gap-3">
            <button @click="edit(c)" class="text-blue-600 hover:text-blue-800 font-semibold">
              Edit
            </button>
            <button @click="askRemove(c)" class="text-red-500 hover:text-red-700 font-semibold">
              Delete
            </button>
          </div>
        </div>

        <div v-if="categories.length === 0" class="p-4 text-gray-500 text-center">
          No categories found
        </div>
      </template>
    </div>

    <ConfirmDialog
      :show="!!confirmTarget"
      title="Delete category"
      :message="`Are you sure you want to delete '${confirmTarget?.name}'? This cannot be undone.`"
      @confirm="confirmRemove"
      @cancel="confirmTarget = null"
    />
  </div>
</template>
