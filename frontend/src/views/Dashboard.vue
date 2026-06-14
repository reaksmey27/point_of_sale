<script setup>
import { ref, onMounted } from "vue";
import api from "../services/api";

const data = ref({
  total_products: 0,
  total_categories: 0,
  total_stock: 0
});

onMounted(async () => {
  const res = await api.get("/dashboard");
  data.value = res.data;
});
</script>

<template>
  <div class="max-w-6xl mx-auto">

    <!-- Title -->
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
      Dashboard
    </h1>

    <!-- Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

      <!-- Products -->
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <div class="text-gray-500">Total Products</div>
        <div class="text-3xl font-bold text-blue-600 mt-2">
          {{ data.total_products }}
        </div>
      </div>

      <!-- Categories -->
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <div class="text-gray-500">Total Categories</div>
        <div class="text-3xl font-bold text-green-600 mt-2">
          {{ data.total_categories }}
        </div>
      </div>

      <!-- Stock -->
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <div class="text-gray-500">Total Stock</div>
        <div class="text-3xl font-bold text-purple-600 mt-2">
          {{ data.total_stock }}
        </div>
      </div>

    </div>

  </div>
</template>