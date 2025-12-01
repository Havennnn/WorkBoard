<!-- resources/js/Components/Navbar.vue -->
<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage()
const isOpen = ref(false)

function toggle() {
  isOpen.value = !isOpen.value
}

function close() {
  isOpen.value = false
}

function handleClickOutside(e) {
  const dropdown = document.getElementById('user-dropdown')
  if (dropdown && !dropdown.contains(e.target)) {
    close()
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') close()
  })
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>

<template>
  <nav class="border-b border-gray-200 bg-white">
    <div
      class="mx-auto flex max-w-screen-xl items-center justify-between px-10 py-3"
    >
      <!-- Brand -->
      <a href="/" class="flex items-center gap-2">
        <span class="text-xl font-semibold tracking-tight text-gray-900">
          Work<span class="text-gray-400 font-normal">BOARD</span>
        </span>
      </a>

      <!-- Right side -->
      <div class="flex items-center gap-4">
        <!-- Guest Actions -->
        <div
          v-if="!page.props.auth?.user"
          class="flex items-center gap-2"
        >
          <Link
            v-if="page.url !== '/register'"
            href="/register"
            class="rounded-lg border border-gray-300 bg-white text-gray-800
                   px-3 py-1.5 text-sm font-medium shadow-sm
                   hover:bg-gray-50 transition"
          >
            Register
          </Link>

          <Link
            v-if="page.url !== '/login'"
            href="/login"
            class="rounded-lg border border-gray-900 bg-gray-900 text-white
                   px-3 py-1.5 text-sm font-medium shadow-sm
                   hover:bg-gray-800 transition"
          >
            Login
          </Link>
        </div>

        <!-- Authenticated Actions -->
        <div
          v-else
          id="user-dropdown"
          class="relative flex items-center"
        >
          <button
            @click="toggle"
            class="flex items-center gap-2 rounded-full px-2 py-1
                   text-sm font-medium text-gray-800 hover:bg-gray-50
                   focus:outline-none"
          >
            <!-- Avatar -->
            <div
              class="flex h-8 w-8 items-center justify-center rounded-full
                     bg-gray-900 text-xs font-semibold text-white"
            >
              {{ page.props.auth.user.name.charAt(0).toUpperCase() }}
            </div>

            <!-- Name + caret -->
            <div class="flex items-center gap-1">
              <span class="max-w-[120px] truncate">
                {{ page.props.auth.user.name }}
              </span>
              <svg
                class="w-4 h-4 mt-0.5 text-gray-500"
                aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="none"
              >
                <path
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="m19 9-7 7-7-7"
                />
              </svg>
            </div>
          </button>

          <!-- Dropdown Menu -->
          <div
            v-if="isOpen"
            class="absolute right-0 top-8 mt-2 w-44 bg-white border border-gray-200
                   shadow-lg rounded-md py-1 z-50"
          >
            <Link
              href="/projects"
              class="block px-4 py-2 text-sm text-gray-700
                     hover:bg-gray-50 transition"
            >
              Projects
            </Link>

            <div class="my-1 border-t border-gray-100"></div>

            <Link
              href="/logout"
              method="post"
              as="button"
              class="block w-full text-left px-4 py-2 text-sm text-gray-700
                     hover:bg-gray-50 transition"
            >
              Logout
            </Link>
          </div>
        </div>
      </div>
    </div>
  </nav>
</template>
