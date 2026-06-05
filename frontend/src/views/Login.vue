<script setup>
import { useRouter } from "vue-router";
import api from "../services/axios";
import { ref } from "vue";

const router = useRouter();

const password = ref("");
const email = ref("");
const showpassword = ref(false);
const success = ref("");
const errors = ref("");
const loading = ref(false);

const login = async () => {
  loading.value = true;
  success.value = "";
  errors.value = "";

  if (!email.value || !password.value) {
    errors.value = "Email and password are required";
    loading.value = false;
    return;
  }

  try {
    const res = await api.post("/login", {
      email: email.value,
      password: password.value,
    });
    // console.log(res.data);
    localStorage.setItem("token", res.data.token);
    localStorage.setItem("user", JSON.stringify(res.data.user));

    success.value = "Login successful";

    setTimeout(() => {
      router.push("/todo");
    }, 500);
  } catch (error) {
    if (error.response?.status === 401) {
      errors.value = "Invalid email or password";
    } else {
      errors.value = "Server error. Try again later";
    }
  } finally {
    loading.value = false;
  }
};
</script>

<template>
  <div
    class="min-h-screen flex justify-center items-center bg-gradient-to-br from-slate-100 to-violet-200"
  >
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">
      <div class="text-center mb-3">
        <h1 class="text-4xl font-bold text-gray-800">Welcome Back</h1>
        <p class="text-gray-500 mt-2">Login to your account</p>
      </div>
      <div class="text-center mb-2">
        <p v-if="success" class="text-lg text-green-500">
          {{ success }}
        </p>
        <p v-if="errors" class="text-lg text-red-500">{{ errors }}</p>
      </div>

      <form class="space-y-5" @submit.prevent="login">
        <div>
          <label class="block text-gray-700 font-medium mb-2"> Email </label>

          <input
            v-model="email"
            type="email"
            placeholder="Enter your email"
            class="w-full bg-gray-100 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-violet-400 focus:bg-white transition duration-300"
          />
        </div>

        <div class="relative">
          <label class="block text-gray-700 font-medium mb-2"> Password </label>

          <input
            v-model="password"
            :type="showpassword ? 'text' : 'password'"
            placeholder="Enter your password"
            class="w-full bg-gray-100 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-violet-400 focus:bg-white transition duration-300"
          />
          <button
            @click="showpassword = !showpassword"
            type="button"
            class="absolute right-6 top-1/2 -translate-y-1/16"
          >
            {{ showpassword ? "🙈" : "👁️" }}
          </button>
        </div>

        <button
          type="submit"
          class="w-full bg-violet-600 hover:bg-violet-700 text-white py-3 rounded-xl font-semibold transition duration-300 hover:scale-[1.02]"
        >
          Sign In
        </button>
      </form>

      <!-- Footer -->
      <div class="text-center mt-6">
        <p class="text-gray-500">
          Don’t have an account?

          <router-link
            to="/register"
            class="text-violet-600 font-semibold hover:underline"
          >
            Register
          </router-link>
        </p>
      </div>
    </div>
  </div>
</template>
