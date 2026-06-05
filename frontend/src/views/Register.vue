<script setup>
import axios from "axios";
import { useRouter } from "vue-router";
import { ref, computed, onMounted } from "vue";
const email = ref("");
const username = ref("");
const password = ref("");
const router = useRouter();
const confirmpassword = ref("");
const showpassword = ref(false);
const showpasswords = ref(false);
const loading = ref(false);
const success = ref("");
const error = ref("");
const errors = ref({});
const passcheck = ref("");

const passleng = ref("");
const register = async () => {
  loading.value = true;
  error.value = "";
  success.value = "";
  passcheck.value = "";
  passleng.value = "";
  error.value = {};

  if (!username.value || !email.value || !password.value) {
    error.value = "All fields are required";
    loading.value = false;
    return;
  }

  if (password.value.length < 8) {
    passleng.value = "Password must be at least 8 characters";
    loading.value = false;
    return;
  }

  if (password.value !== confirmpassword.value) {
    passcheck.value = "Passwords do not match";
    loading.value = false;
    return;
  }

  try {
    const res = await axios.post("http://127.0.0.1:8000/api/register", {
      name: username.value,
      email: email.value,
      password: password.value,
    });
    success.value = "Registration successful";

    setTimeout(() => {
      router.push("/login");
    }, 800);
  } catch (err) {
    if (err.response?.status === 422) {
      errors.value = err.response.data.errors;
      error.value = "Please fix the errors below";
    } else {
      error.value = "Registration failed";
    }
  } finally {
    loading.value = false;
  }
};
</script>
<template>
  <div
    class="min-h-screen bg-gradient-to-br from-gray-100 to-purple-100 flex justify-center items-center"
  >
    <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">
      <div
        v-if="loading"
        class="absolute inset-0 bg-white/80 flex justify-center items-center rounded-2xl"
      >
        <div
          class="border-4 border-t-transparent border-blue-500 w-10 h-10 rounded-full animate-spin"
        ></div>
      </div>
      <div>
        <p v-if="success" class="text-green-600 text-center mb-2">
          {{ success }}
        </p>

        <!-- <p v-if="error" class="text-red-600 text-center mb-2">
          {{ error }}
        </p> -->
      </div>
      <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-700">Register</h1>
      </div>
      <form class="space-y-3" @submit.prevent="register">
        <div>
          <label class="block text-gray-700 font-medium mb-2">User Name</label>
          <input
            required
            type="text"
            placeholder="Enter Name"
            v-model="username"
            class="bg-gray-100 w-full px-4 py-3 border border-gray-200 outline-none focus:ring-2 focus:ring-violet-400 transition duration-300 rounded-lg"
          />
          <p v-if="errors.name" class="text-red-500 text-sm mt-1">
            {{ errors.name[0] }}
          </p>
        </div>
        <div>
          <label class="text-gray-700 font-medium block mb-2">Email</label>
          <input
            required
            type="email"
            placeholder="Enter Email"
            v-model="email"
            class="w-full px-4 py-3 outline-none focus:ring-2 focus:ring-violet-400 bg-gray-100 rounded-lg transition duration-300"
          />
          <p v-if="errors.email" class="text-red-500 text-sm mt-1">
            {{ errors.email[0] }}
          </p>
        </div>
        <div class="relative">
          <label class="text-gray-700 font-medium block mb-2">Password</label>
          <input
            required
            :type="showpassword ? 'text' : 'password'"
            placeholder="Enter Password"
            v-model="password"
            class="bg-gray-100 px-4 py-3 w-full rounded-lg outline-none focus:ring-2 focus:ring-violet-400 transition duration-300"
          />
          <p v-if="errors.password" class="text-red-500 text-sm mt-1">
            {{ errors.password[0] }}
          </p>
          <button
            type="button"
            @click="showpassword = !showpassword"
            class="absolute right-6 top-1/2 -translate-y-1/8 text-gray-600"
          >
            {{ showpassword ? "🙈" : "👁️" }}
          </button>
          <p v-if="passleng" class="text-red-300 font-semibold m-2">
            {{ passleng }}
          </p>
        </div>
        <div class="relative">
          <label class="text-gray-700 font-medium block mb-2"
            >Confirm Password</label
          >
          <input
            required
            :type="showpasswords ? 'text' : 'password'"
            placeholder="Enter Password"
            v-model="confirmpassword"
            class="bg-gray-100 px-4 py-3 w-full rounded-lg outline-none focus:ring-2 focus:ring-violet-400 transition duration-300"
          />
          <button
            type="button"
            class="absolute right-6 top-1/2 -translate-y-1/16"
            @click="showpasswords = !showpasswords"
          >
            {{ showpasswords ? "🙈" : "👁️" }}
          </button>
          <p v-if="passcheck" class="text-red-600 m-2">
            {{ passcheck }}
          </p>
        </div>
        <div>
          <button
            class="w-full bg-blue-400 py-3 rounded-xl m-2 hover:bg-blue-500 transition duration-300 text-white font-semibold text-xl hover:scale-[1.02]"
          >
            Register
          </button>
        </div>
      </form>
      <p class="text-gray-500 text-center">
        Aleady have an account?

        <router-link
          to="/login"
          class="text-center text-violet-600 font-semibold hover:underline"
        >
          Login
        </router-link>
      </p>
    </div>
  </div>
</template>
