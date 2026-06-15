<script setup>
import { useToast } from "../composables/useToast";

const { toasts, remove } = useToast();

const styles = {
  success: "bg-green-600",
  error: "bg-red-600",
  info: "bg-gray-800",
};
</script>

<template>
  <div class="fixed top-4 right-4 z-50 flex flex-col gap-2 w-80">
    <transition-group name="toast" tag="div" class="flex flex-col gap-2">
      <div
        v-for="t in toasts"
        :key="t.id"
        :class="[styles[t.type] || styles.info, 'text-white px-4 py-3 rounded-lg shadow-lg flex items-start justify-between gap-3']"
      >
        <span class="text-sm">{{ t.message }}</span>
        <button @click="remove(t.id)" class="text-white/80 hover:text-white leading-none">
          &times;
        </button>
      </div>
    </transition-group>
  </div>
</template>

<style scoped>
.toast-enter-active,
.toast-leave-active {
  transition: all 0.25s ease;
}
.toast-enter-from {
  opacity: 0;
  transform: translateX(20px);
}
.toast-leave-to {
  opacity: 0;
  transform: translateX(20px);
}
</style>
