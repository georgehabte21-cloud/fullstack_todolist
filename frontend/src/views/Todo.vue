<script setup>
import api from "../services/axios";
import { onMounted, ref, computed } from "vue";
import { useRouter } from "vue-router";
const inputRef = ref(null);
const router = useRouter();
const search = ref("");
const title = ref("");
const tasks = ref([]);
const editindex = ref(null);
const editmode = ref(false);
const category = ref("study");
const priority = ref("medium");
const filterCategory = ref("all");
const filterPriority = ref("all");
const showmodal = ref(false);
const selectedTask = ref(null);
const openMenuId = ref(null);
const user = ref(JSON.parse(localStorage.getItem("user")));
const toast = ref();
const showToast = ref(false);
const originalTitle = ref(null);
function showMessage(message) {
  toast.value = message;
  showToast.value = true;

  setTimeout(() => {
    showToast.value = false;
  }, 2500);
}
function toggleMenu(id) {
  openMenuId.value = openMenuId.value === id ? null : id;
}

function closeMenu() {
  openMenuId.value = null;
}

function confirm(task) {
  showmodal.value = true;
  selectedTask.value = task;
}

function cancel() {
  showmodal.value = false;
  selectedTask.value = null;
}

function deletes() {
  deleteTask(selectedTask.value.id);
  showmodal.value = false;
}
const getTasks = async () => {
  const res = await api.get("/tasks");
  tasks.value = res.data;
};

const addTask = async () => {
  if (!title.value.trim()) return;

  const res = await api.post("/tasks", {
    title: title.value,
    catagory: category.value,
    priority: priority.value,
  });

  showMessage(res.data.message);

  title.value = "";
  getTasks();
};

const deleteTask = async (id) => {
  const res = await api.delete(`/tasks/${id}`);
  showMessage(res.data.message);
  getTasks();
};

const toggleTask = async (id) => {
  await api.put(`/tasks/${id}/toggle`);
  getTasks();
};

function editTask(task) {
  title.value = task.title;
  editmode.value = true;
  editindex.value = task.id;
  priority.value = task.priority;
  category.value = task.catagory;
  originalTitle.value = task.title;
  inputRef.value?.scrollIntoView({ behavior: "smooth" });
  inputRef.value?.focus();
}

const saveTask = async () => {
  if (title.value === originalTitle.value) {
    editmode.value = false;
    editindex.value = null;
    title.value = "";
    return;
  }
  const res = await api.put(`/tasks/${editindex.value}`, {
    title: title.value,
    priority: priority.value,
  });

  showMessage(res.data.message);

  title.value = "";
  editmode.value = false;
  editindex.value = null;

  getTasks();
};

const logout = async () => {
  try {
    await api.post("/logout");
  } catch (e) {}

  localStorage.removeItem("token");
  localStorage.removeItem("user");

  router.push("/login");
};

onMounted(() => {
  if (!localStorage.getItem("token")) {
    router.push("/login");
    return;
  }

  getTasks();
});

const filteredTasks = computed(() => {
  return tasks.value
    .filter((t) => t.title.toLowerCase().includes(search.value.toLowerCase()))
    .filter((t) =>
      filterCategory.value === "all"
        ? true
        : t.catagory === filterCategory.value,
    )
    .filter((t) =>
      filterPriority.value === "all"
        ? true
        : t.priority === filterPriority.value,
    );
});

const totaltask = computed(() => tasks.value.length);

const completetask = computed(
  () => tasks.value.filter((t) => t.completed).length,
);

const incompletetask = computed(
  () => tasks.value.filter((t) => !t.completed).length,
);

const progress = computed(() => {
  if (!totaltask.value) return 0;
  return Math.round((completetask.value / totaltask.value) * 100);
});
</script>
<template>
  <div class="min-h-screen bg-gray-100 flex justify-center">
    <div class="w-full max-w-5xl px-4 py-6">
      <div
        v-if="showToast"
        class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded-lg shadow"
      >
        {{ toast }}
      </div>

      <div class="flex justify-between items-center mb-6">
        <div>
          <h1 class="text-2xl font-bold">Todo Dashboard</h1>
          <p class="text-gray-500 text-sm">Manage your tasks</p>
        </div>

        <div class="flex gap-3 items-center">
          <p class="text-gray-700">Welcome, {{ user?.name }}</p>

          <button
            @click="logout"
            class="bg-red-500 text-white px-3 py-1 rounded"
          >
            Logout
          </button>
        </div>
      </div>
      <div class="flex flex-wrap gap-3 mb-4">
        <input
          v-model="search"
          placeholder="Search..."
          class="px-3 py-2 border rounded w-60 outline-none focus:ring-2 focus:ring-violet-300 transition duration-300"
        />

        <select v-model="filterCategory" class="border px-3 py-2 rounded">
          <option value="all">All</option>
          <option value="study">Study</option>
          <option value="work">Work</option>
          <option value="personal">Personal</option>
        </select>

        <select v-model="filterPriority" class="border px-3 py-2 rounded">
          <option value="all">All Priority</option>
          <option value="high">High</option>
          <option value="medium">Medium</option>
          <option value="low">Low</option>
        </select>
      </div>

      <div class="bg-white p-4 rounded shadow mb-4 flex gap-2">
        <input
          ref="inputRef"
          v-model="title"
          class="flex-1 border px-3 py-2 rounded outline-none focus:ring-2 focus:ring-violet-300 transition duration-300"
          @keyup.enter="editmode ? saveTask() : addTask()"
        />
        <select v-model="category" class="border px-2 rounded">
          <option value="study">Study</option>
          <option value="work">Work</option>
          <option value="personal">Personal</option>
        </select>
        <select v-model="priority" class="border px-2 rounded">
          <option value="high">High</option>
          <option value="medium">Medium</option>
          <option value="low">Low</option>
        </select>
        <button
          @click="editmode ? saveTask() : addTask()"
          class="bg-blue-500 text-white px-4 rounded"
        >
          {{ editmode ? "Save" : "Add" }}
        </button>
      </div>

      <div v-if="totaltask === 0" class="text-center py-10">
        📝 No tasks yet - Create your first task
      </div>
      <div v-else class="space-y-2">
        <div
          v-for="task in filteredTasks"
          :key="task.id"
          class="bg-white p-3 rounded shadow flex justify-between"
        >
          <div>
            <p
              class="font-medium"
              :class="task.completed ? 'line-through text-gray-500' : ''"
            >
              {{ task.title }}
            </p>
            <p class="text-xs text-gray-500">
              Created: {{ new Date(task.created_at).toLocaleDateString() }}
            </p>
          </div>

          <div class="relative">
            <button @click="toggleMenu(task.id)">⋮</button>

            <div
              v-if="openMenuId === task.id"
              class="absolute right-0 bg-white border shadow rounded w-32"
            >
              <button
                @click="
                  editTask(task);
                  closeMenu();
                "
                class="block w-full text-left px-2 py-1 hover:bg-gray-200 transition duration-300"
              >
                Edit
              </button>

              <button
                @click="
                  confirm(task);
                  closeMenu();
                "
                class="block w-full text-left px-2 py-1 text-red-500 hover:bg-gray-200 transition duration-300"
              >
                Delete
              </button>

              <button
                @click="
                  toggleTask(task.id);
                  closeMenu();
                "
                class="block w-full text-left px-2 py-1 text-green-600 hover:bg-gray-200 transition duration-300"
              >
                Toggle
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-4 gap-4 my-6">
        <!-- TOTAL -->
        <div class="bg-white p-4 rounded-xl shadow border-l-4 border-blue-500">
          <p class="text-gray-500 text-sm">Total Tasks</p>
          <h2 class="text-2xl font-bold text-blue-500">
            {{ totaltask }}
          </h2>
        </div>
        <div class="bg-white p-4 rounded-xl shadow border-l-4 border-green-500">
          <p class="text-gray-500 text-sm">Completed</p>
          <h2 class="text-2xl font-bold text-green-500">
            {{ completetask }}
          </h2>
        </div>

        <div class="bg-white p-4 rounded-xl shadow border-l-4 border-red-500">
          <p class="text-gray-500 text-sm">Pending</p>
          <h2 class="text-2xl font-bold text-red-500">
            {{ incompletetask }}
          </h2>
        </div>

        <div
          class="bg-white p-4 rounded-xl shadow border-l-4 border-purple-500"
        >
          <p class="text-gray-500 text-sm">Completion Rate</p>
          <h2 class="text-2xl font-bold text-purple-500">{{ progress }}%</h2>
        </div>
      </div>
      <div class="mt-6">
        <p>Progress {{ progress }}%</p>
        <div class="h-2 bg-gray-300 rounded">
          <div
            class="h-2 bg-purple-500"
            :style="{ width: progress + '%' }"
          ></div>
        </div>
      </div>

      <div
        v-if="showmodal"
        class="fixed inset-0 bg-black/50 flex items-center justify-center"
      >
        <div class="bg-white p-5 rounded w-96">
          <p>Delete {{ selectedTask?.title }}?</p>

          <div class="flex justify-end gap-2 mt-4">
            <button @click="cancel">Cancel</button>
            <button @click="deletes" class="text-red-500">Delete</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
