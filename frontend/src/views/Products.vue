<script setup>
import { ref, onMounted, computed } from "vue";
import api from "../services/api";
import { useToast } from "../composables/useToast";
import ConfirmDialog from "../components/ConfirmDialog.vue";

const toast = useToast();

const products = ref([]);
const categories = ref([]);
const loading = ref(false);
const saving = ref(false);
const search = ref("");
const selectedCategory = ref("");

const meta = ref({ current_page: 1, last_page: 1, total: 0 });

const emptyForm = () => ({
  id: null,
  name: "",
  sku: "",
  price: "",
  stock: "",
  category_id: "",
  description: "",
});

const form = ref(emptyForm());
const editing = computed(() => form.value.id !== null);

const confirmTarget = ref(null);

const loadCategories = async () => {
  try {
    categories.value = (await api.get("/categories")).data.data;
  } catch (err) {
    toast.error(err.message);
  }
};

const load = async (page = 1) => {
  loading.value = true;
  try {
    const params = { page };
    if (search.value) params.search = search.value;
    if (selectedCategory.value) params.category_id = selectedCategory.value;

    const res = await api.get("/products", { params });
    products.value = res.data.data;
    meta.value = res.data.meta || { current_page: 1, last_page: 1, total: products.value.length };
  } catch (err) {
    toast.error(err.message);
  } finally {
    loading.value = false;
  }
};

const resetForm = () => {
  form.value = emptyForm();
};

const edit = (product) => {
  form.value = {
    id: product.id,
    name: product.name,
    sku: product.sku || "",
    price: product.price,
    stock: product.stock,
    category_id: product.category_id,
    description: product.description || "",
  };
};

const save = async () => {
  if (!form.value.name.trim()) {
    toast.error("Product name is required.");
    return;
  }
  if (!form.value.category_id) {
    toast.error("Please select a category.");
    return;
  }
  if (form.value.price === "" || Number(form.value.price) < 0) {
    toast.error("Please enter a valid price.");
    return;
  }

  saving.value = true;
  try {
    const payload = {
      name: form.value.name,
      sku: form.value.sku || null,
      price: form.value.price,
      stock: form.value.stock === "" ? 0 : form.value.stock,
      category_id: form.value.category_id,
      description: form.value.description,
    };

    if (editing.value) {
      await api.put(`/products/${form.value.id}`, payload);
      toast.success("Product updated successfully.");
    } else {
      await api.post("/products", payload);
      toast.success("Product created successfully.");
    }

    resetForm();
    await load(meta.value.current_page);
  } catch (err) {
    toast.error(err.message);
  } finally {
    saving.value = false;
  }
};

const askRemove = (product) => {
  confirmTarget.value = product;
};

const confirmRemove = async () => {
  if (!confirmTarget.value) return;

  try {
    await api.delete(`/products/${confirmTarget.value.id}`);
    toast.success("Product deleted successfully.");
    if (form.value.id === confirmTarget.value.id) resetForm();

    const isLastOnPage = products.value.length === 1 && meta.value.current_page > 1;
    await load(isLastOnPage ? meta.value.current_page - 1 : meta.value.current_page);
  } catch (err) {
    toast.error(err.message);
  } finally {
    confirmTarget.value = null;
  }
};

const goToPage = (page) => {
  if (page < 1 || page > meta.value.last_page) return;
  load(page);
};

let searchTimeout;
const onFilterChange = () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => load(1), 300);
};

onMounted(async () => {
  await loadCategories();
  await load();
});
</script>

<template>
  <div class="max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Products</h1>

    <!-- FORM -->
    <div class="bg-white p-5 rounded-lg shadow mb-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <input
          v-model="form.name"
          placeholder="Product name"
          class="border p-2 rounded focus:ring-2 focus:ring-blue-400"
        />

        <input
          v-model="form.sku"
          placeholder="SKU (optional)"
          class="border p-2 rounded focus:ring-2 focus:ring-blue-400"
        />

        <select
          v-model="form.category_id"
          class="border p-2 rounded focus:ring-2 focus:ring-blue-400"
        >
          <option value="">Select Category</option>
          <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
        </select>

        <input
          v-model="form.price"
          placeholder="Price"
          type="number"
          min="0"
          step="0.01"
          class="border p-2 rounded focus:ring-2 focus:ring-blue-400"
        />

        <input
          v-model="form.stock"
          placeholder="Stock"
          type="number"
          min="0"
          class="border p-2 rounded focus:ring-2 focus:ring-blue-400"
        />

        <input
          v-model="form.description"
          placeholder="Description (optional)"
          class="border p-2 rounded focus:ring-2 focus:ring-blue-400 md:col-span-3"
        />
      </div>

      <div class="mt-4 flex gap-3">
        <button
          @click="save"
          :disabled="saving"
          class="bg-green-600 hover:bg-green-700 disabled:opacity-50 text-white px-6 py-2 rounded shadow"
        >
          {{ editing ? "Update Product" : "+ Add Product" }}
        </button>

        <button
          v-if="editing"
          @click="resetForm"
          class="px-6 py-2 rounded border border-gray-300 text-gray-700 hover:bg-gray-50"
        >
          Cancel
        </button>
      </div>
    </div>

    <!-- FILTERS -->
    <div class="flex flex-col md:flex-row gap-3 mb-4">
      <input
        v-model="search"
        @input="onFilterChange"
        type="text"
        placeholder="Search by name or SKU..."
        class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
      />

      <select
        v-model="selectedCategory"
        @change="onFilterChange"
        class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
      >
        <option value="">All Categories</option>
        <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
      </select>
    </div>

    <!-- TABLE -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-100">
          <tr>
            <th class="text-left p-3">Name</th>
            <th class="text-left p-3">SKU</th>
            <th class="text-left p-3">Price</th>
            <th class="text-left p-3">Stock</th>
            <th class="text-left p-3">Category</th>
            <th class="text-center p-3">Action</th>
          </tr>
        </thead>

        <tbody>
          <tr v-if="loading">
            <td colspan="6" class="text-center p-4 text-gray-500">Loading...</td>
          </tr>

          <template v-else>
            <tr v-for="p in products" :key="p.id" class="border-b hover:bg-gray-50">
              <td class="p-3 font-medium">{{ p.name }}</td>
              <td class="p-3 text-gray-500">{{ p.sku || "-" }}</td>
              <td class="p-3 text-green-600 font-semibold">${{ Number(p.price).toFixed(2) }}</td>
              <td class="p-3" :class="p.stock <= 5 ? 'text-red-600 font-semibold' : ''">
                {{ p.stock }}
              </td>
              <td class="p-3 text-gray-600">{{ p.category?.name }}</td>
              <td class="p-3 text-center">
                <button @click="edit(p)" class="text-blue-600 hover:text-blue-800 font-semibold mr-3">
                  Edit
                </button>
                <button @click="askRemove(p)" class="text-red-500 hover:text-red-700 font-semibold">
                  Delete
                </button>
              </td>
            </tr>

            <tr v-if="products.length === 0">
              <td colspan="6" class="text-center p-4 text-gray-500">No products found</td>
            </tr>
          </template>
        </tbody>
      </table>
    </div>

    <!-- PAGINATION -->
    <div v-if="meta.last_page > 1" class="flex items-center justify-between mt-4">
      <span class="text-sm text-gray-500">
        Page {{ meta.current_page }} of {{ meta.last_page }} ({{ meta.total }} total)
      </span>

      <div class="flex gap-2">
        <button
          @click="goToPage(meta.current_page - 1)"
          :disabled="meta.current_page <= 1"
          class="px-3 py-1 rounded border border-gray-300 text-gray-700 disabled:opacity-50 hover:bg-gray-50"
        >
          Prev
        </button>
        <button
          @click="goToPage(meta.current_page + 1)"
          :disabled="meta.current_page >= meta.last_page"
          class="px-3 py-1 rounded border border-gray-300 text-gray-700 disabled:opacity-50 hover:bg-gray-50"
        >
          Next
        </button>
      </div>
    </div>

    <ConfirmDialog
      :show="!!confirmTarget"
      title="Delete product"
      :message="`Are you sure you want to delete '${confirmTarget?.name}'? This cannot be undone.`"
      @confirm="confirmRemove"
      @cancel="confirmTarget = null"
    />
  </div>
</template>
