<template>
  <div class="flex h-screen bg-gray-100">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white p-5 flex flex-col">
      
      <h2 class="text-2xl font-bold mb-8 text-center">
        POS System
      </h2>

      <nav class="flex flex-col gap-3">

        <router-link
          to="/"
          class="px-3 py-2 rounded hover:bg-gray-700 transition"
        >
          📊 Dashboard
        </router-link>

        <router-link
          to="/categories"
          class="px-3 py-2 rounded hover:bg-gray-700 transition"
        >
          🏷️ Categories
        </router-link>

        <router-link
          to="/products"
          class="px-3 py-2 rounded hover:bg-gray-700 transition"
        >
          📦 Products
        </router-link>

      </nav>

    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 overflow-y-auto">
      <router-view />
    </main>

  </div>
</template>