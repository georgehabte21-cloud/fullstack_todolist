import { createRouter, createWebHistory } from "vue-router";
import Todo from "../views/Todo.vue";
import Login from "../views/Login.vue";
import Register from "../views/Register.vue";

const routes = [
  {
    path: "/",
    redirect: "/login",
  },
  {
    path: "/login",
    component: Login,
  },
  {
    path: "/register",
    component: Register,
  },
  {
    path: "/todo",
    component: Todo,
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});
//Runs before every route change (navigation guard).
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem("token");

  if (!token && to.path === "/todo") {
    return next("/login");
  }

  if (token && (to.path === "/login" || to.path === "/register")) {
    return next("/todo");
  }

  next();
});

export default router;
