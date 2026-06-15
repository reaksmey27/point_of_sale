<script setup>
import { ref, onMounted } from "vue";
import api from "../services/api";
import { useToast } from "../composables/useToast";

const toast = useToast();
const loading = ref(true);

const data = ref({
  total_products: 0,
  total_categories: 0,
  total_stock: 0,
  total_value: 0,
  low_stock_threshold: 5,
  low_stock_products: [],
});

onMounted(async () => {
  try {
    const res = await api.get("/dashboard");
    data.value = res.data;
  } catch (err) {
    toast.error(err.message);
  } finally {
    loading.value = false;
  }
});
</script>

<template>
  <div class="max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard</h1>

    <div v-if="loading" class="text-gray-500">Loading...</div>

    <template v-else>
      <!-- Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
          <div class="text-gray-500">Total Products</div>
          <div class="text-3xl font-bold text-blue-600 mt-2">{{ data.total_products }}</div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
          <div class="text-gray-500">Total Categories</div>
          <div class="text-3xl font-bold text-green-600 mt-2">{{ data.total_categories }}</div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
          <div class="text-gray-500">Total Stock</div>
          <div class="text-3xl font-bold text-purple-600 mt-2">{{ data.total_stock }}</div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
          <div class="text-gray-500">Inventory Value</div>
          <div class="text-3xl font-bold text-amber-600 mt-2">
            ${{ Number(data.total_value).toFixed(2) }}
          </div>
        </div>
      </div>

      <!-- Low stock -->
      <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-4 py-3 border-b font-semibold text-gray-800">
          Low Stock Products (≤ {{ data.low_stock_threshold }})
        </div>

        <table class="w-full">
          <thead class="bg-gray-100">
            <tr>
              <th class="text-left p-3">Name</th>
              <th class="text-left p-3">SKU</th>
              <th class="text-left p-3">Category</th>
              <th class="text-left p-3">Stock</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="p in data.low_stock_products"
              :key="p.id"
              class="border-b hover:bg-gray-50"
            >
              <td class="p-3 font-medium">{{ p.name }}</td>
              <td class="p-3 text-gray-500">{{ p.sku || "-" }}</td>
              <td class="p-3 text-gray-600">{{ p.category?.name }}</td>
              <td class="p-3 text-red-600 font-semibold">{{ p.stock }}</td>
            </tr>

            <tr v-if="data.low_stock_products.length === 0">
              <td colspan="4" class="text-center p-4 text-gray-500">
                All products are well stocked.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </template>
  </div>
</template>
