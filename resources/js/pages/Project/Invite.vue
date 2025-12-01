<script setup>
import { useForm } from '@inertiajs/vue3'
import AppLayout from '../Layout/App.vue'

defineOptions({
    layout: AppLayout,
})

const props = defineProps({
  project: Object,
})

const form = useForm({
    email: '',
})

function invite() {
    form.post(`/projects/${props.project.id}/invite`)
}
</script>

<template>
  <div class="py-20 flex flex-col space-y-4 items-center justify-center bg-gray-50 px-4">

    <h1 class="text-2xl uppercase">Invite a member to the project</h1>
    <div class="w-full max-w-md bg-white rounded-xl p-8 border border-gray-200 shadow-sm">
      
      <h1 class="text-2xl font-semibold text-center mb-8 text-gray-900 tracking-tight">
        {{ props.project.title }} #{{ props.project.id }}
      </h1> 

      <form @submit.prevent="invite" class="space-y-4">
        <!-- Email -->
        <div>
          <label class="block text-sm font-medium mb-2 text-gray-700">
            Email
          </label>
          <input
            type="email"
            v-model="form.email"
            class="w-full bg-white border border-gray-300 text-gray-900
                   rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-200 
                   focus:border-gray-400 focus:outline-none transition"
          />
          <div v-if="form.errors.email" class="text-red-600 text-sm mt-2">
            {{ form.errors.email }}
          </div>
        </div>

        <!-- Submit button -->
        <button
          type="submit"
          :disabled="form.processing"
          class="w-full bg-gray-900 text-white py-2.5 rounded-lg mt-4
                 hover:bg-gray-800 transition font-medium 
                 disabled:opacity-40 disabled:cursor-not-allowed hover:cursor-pointer"
        >
          Invite
        </button>

      </form>

    </div>
  </div>
</template>
