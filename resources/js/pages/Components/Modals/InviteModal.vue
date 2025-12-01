<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  project: {
    type: Object,
    required: true,
  },
  show: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['close'])

const form = useForm({
  email: '',
})

function invite() {
  form.post(`/projects/${props.project.id}/invite`, {
    onSuccess: () => {
      form.reset()
      emit('close')
    },
  })
}

function close() {
  form.clearErrors()
  emit('close')
}
</script>

<template>
  <teleport to="body">
    <div
      v-if="show"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/40"
    >
      <!-- Click outside to close -->
      <div
        class="absolute inset-0"
        @click="close"
      ></div>

      <!-- Modal card -->
      <div
        class="relative z-10 w-full max-w-md bg-white rounded-xl border border-gray-200 shadow-lg px-6 py-5"
      >
        <!-- Header -->
        <div class="flex items-start justify-between mb-4">
          <div>
            <h2 class="text-lg font-semibold text-gray-900">
              Invite a member
            </h2>
            <p class="text-xs text-gray-500 mt-1">
              Send an invitation to join
              <span class="font-medium">
                {{ project.title }} #{{ project.id }}
              </span>
              .
            </p>
          </div>

          <button
            type="button"
            @click="close"
            class="inline-flex items-center justify-center rounded-full p-1
                   text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition"
          >
            <span class="sr-only">Close</span>
            <svg
              class="w-4 h-4"
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 24 24"
              fill="none"
            >
              <path
                d="M6 6L18 18M6 18L18 6"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
              />
            </svg>
          </button>
        </div>

        <!-- Form -->
        <form @submit.prevent="invite" class="space-y-4">
          <!-- Email -->
          <div class="space-y-1">
            <label class="block text-sm font-medium text-gray-700">
              Email
            </label>
            <input
              type="email"
              v-model="form.email"
              class="w-full bg-white border border-gray-300 text-gray-900
                     rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gray-200 
                     focus:border-gray-400 outline-none transition"
              placeholder="member@example.com"
            />
            <p
              v-if="form.errors.email"
              class="text-red-600 text-xs mt-1"
            >
              {{ form.errors.email }}
            </p>
          </div>

          <!-- Actions -->
          <div class="pt-2 flex justify-end gap-2">
            <button
              type="button"
              @click="close"
              class="inline-flex items-center px-3 py-1.5 text-xs font-medium
                     border border-gray-300 rounded-lg bg-white text-gray-700
                     hover:bg-gray-50 transition"
            >
              Cancel
            </button>

            <button
              type="submit"
              :disabled="form.processing"
              class="inline-flex items-center px-4 py-2 text-xs font-medium
                     rounded-lg bg-gray-900 text-white
                     hover:bg-gray-800 transition
                     disabled:opacity-40 disabled:cursor-not-allowed"
            >
              Send Invite
            </button>
          </div>
        </form>
      </div>
    </div>
  </teleport>
</template>
