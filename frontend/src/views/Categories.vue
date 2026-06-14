<script setup>
import { ref, onMounted } from "vue";
import api from "../services/api";

const categories = ref([]);
const name = ref("");

const load = async () => {
  const res = await api.get("/categories");
  categories.value = res.data;
};

const create = async () => {
  if (!name.value) return;

  await api.post("/categories", {
    name: name.value,
  });

  name.value = "";
  load();
};

const remove = async (id) => {
  await api.delete(`/categories/${id}`);
  load();
};

onMounted(load);
</script>

<template>
  <div class="max-w-3xl mx-auto">
    
    <!-- Title -->
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
      Categories
    </h1>

    <!-- Input Box -->
    <div class="flex gap-3 mb-6">
      <input
        v-model="name"
        type="text"
        placeholder="Enter category name..."
        class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
      />

      <button
        @click="create"
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow"
      >
        Add
      </button>
    </div>

    <!-- List -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
      
      <div
        v-for="c in categories"
        :key="c.id"
        class="flex items-center justify-between px-4 py-3 border-b hover:bg-gray-50"
      >
        <span class="text-gray-700 font-medium">
          {{ c.name }}
        </span>

        <button
          @click="remove(c.id)"
          class="text-red-500 hover:text-red-700 font-semibold"
        >
          Delete
        </button>
      </div>

      <div v-if="categories.length === 0" class="p-4 text-gray-500 text-center">
        No categories found
      </div>

    </div>

  </div>
</template>