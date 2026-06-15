import { reactive } from "vue";

const state = reactive({
  toasts: [],
});

let nextId = 1;

function push(message, type = "info", timeout = 3000) {
  const id = nextId++;
  state.toasts.push({ id, message, type });

  if (timeout > 0) {
    setTimeout(() => remove(id), timeout);
  }

  return id;
}

function remove(id) {
  const index = state.toasts.findIndex((t) => t.id === id);
  if (index !== -1) state.toasts.splice(index, 1);
}

export function useToast() {
  return {
    toasts: state.toasts,
    success: (msg) => push(msg, "success"),
    error: (msg) => push(msg, "error", 5000),
    info: (msg) => push(msg, "info"),
    remove,
  };
}
