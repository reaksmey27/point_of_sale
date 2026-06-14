<script setup>
import { ref, onMounted } from "vue";
import api from "../services/api";

const products = ref([]);
const categories = ref([]);

const form = ref({
  name: "",
  price: "",
  stock: "",
  category_id: ""
});

const load = async () => {
  products.value = (await api.get("/products")).data;
  categories.value = (await api.get("/categories")).data;
};

const create = async () => {
  if (!form.value.name) return;

  await api.post("/products", form.value);

  form.value = {
    name: "",
    price: "",
    stock: "",
    category_id: ""
  };

  load();
};

const remove = async (id) => {
  await api.delete(`/products/${id}`);
  load();
};

onMounted(load);
</script>

<template>
  <div class="max-w-5xl mx-auto">

    <!-- Title -->
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
      Products
    </h1>

    <!-- FORM -->
    <div class="bg-white p-5 rounded-lg shadow mb-6">

      <div class="grid grid-cols-1 md:grid-cols-4 gap-3">

        <input
          v-model="form.name"
          placeholder="Product name"
          class="border p-2 rounded focus:ring-2 focus:ring-blue-400"
        />

        <input
          v-model="form.price"
          placeholder="Price"
          type="number"
          class="border p-2 rounded focus:ring-2 focus:ring-blue-400"
        />

        <input
          v-model="form.stock"
          placeholder="Stock"
          type="number"
          class="border p-2 rounded focus:ring-2 focus:ring-blue-400"
        />

        <select
          v-model="form.category_id"
          class="border p-2 rounded focus:ring-2 focus:ring-blue-400"
        >
          <option value="">Select Category</option>
          <option
            v-for="c in categories"
            :key="c.id"
            :value="c.id"
          >
            {{ c.name }}
          </option>
        </select>

      </div>

      <button
        @click="create"
        class="mt-4 bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow"
      >
        + Add Product
      </button>

    </div>

    <!-- TABLE -->
    <div class="bg-white shadow rounded-lg overflow-hidden">

      <table class="w-full">

        <thead class="bg-gray-100">
          <tr>
            <th class="text-left p-3">Name</th>
            <th class="text-left p-3">Price</th>
            <th class="text-left p-3">Stock</th>
            <th class="text-left p-3">Category</th>
            <th class="text-center p-3">Action</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="p in products"
            :key="p.id"
            class="border-b hover:bg-gray-50"
          >
            <td class="p-3 font-medium">{{ p.name }}</td>

            <td class="p-3 text-green-600 font-semibold">
              ${{ p.price }}
            </td>

            <td class="p-3">
              {{ p.stock }}
            </td>

            <td class="p-3 text-gray-600">
              {{ p.category?.name }}
            </td>

            <td class="p-3 text-center">
              <button
                @click="remove(p.id)"
                class="text-red-500 hover:text-red-700 font-semibold"
              >
                Delete
              </button>
            </td>
          </tr>

          <tr v-if="products.length === 0">
            <td colspan="5" class="text-center p-4 text-gray-500">
              No products found
            </td>
          </tr>

        </tbody>

      </table>

    </div>

  </div>
</template>