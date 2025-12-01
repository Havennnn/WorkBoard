<script setup>
import AppLayout from '../../Layout/App.vue'
import { useForm } from '@inertiajs/vue3'

defineOptions({
  layout: AppLayout,
})

const props = defineProps({
  project: {
    type: Object
  }
})

const today = new Date().toISOString().slice(0, 10)

const form = useForm({
  title: '',
  due_date: today,
})

function create() {
  form.post(`/projects/${props.project.id}`)
}

</script>

<template>
  <pre>{{ props.project }}</pre>
  <div class="bg-gray-50">
    <div class="flex justify-between px-4 p-2">
      <button
          @click="back"
          class="px-2 border rounded-md hover:cursor-pointer text-sm ml-auto mt-5"
        >
        Back
      </button>
    </div>

    <div class="flex justify-center items-center mt-5 pb-10">
      <div
        class="w-full max-w-lg bg-white rounded-xl shadow-sm border border-gray-200 p-8 space-y-6"
      >
        <h1 class="text-2xl font-semibold text-gray-800">Add a Task</h1>

        <form @submit.prevent="create" class="space-y-6">
          <!-- Title -->
          <div>
            <label class="block text-sm font-medium mb-2 text-gray-700">
              Title
            </label>
            <input
              type="text"
              v-model="form.title"
              class="w-full bg-white border border-gray-300 text-gray-900 rounded-lg
                    px-3 py-2 focus:ring-2 focus:ring-gray-200 focus:border-gray-400
                    outline-none transition"
            />
            <p v-if="form.errors.title" class="text-red-600 text-sm mt-2">
              {{ form.errors.title }}
            </p>
          </div>

          <!-- Due Date -->
          <div>
            <label class="block text-sm font-medium mb-2 text-gray-700">
              Due Date
            </label>
            <input
              type="date"
              v-model="form.due_date"
              class="w-full bg-white border border-gray-300 text-gray-900 rounded-lg
                    px-3 py-2 focus:ring-2 focus:ring-gray-200 focus:border-gray-400
                    outline-none transition"
            />
            <p v-if="form.errors.due_date" class="text-red-600 text-sm mt-2">
              {{ form.errors.due_date }}
            </p>
          </div>

          <!-- Submit button -->
          <button
            type="submit"
            :disabled="form.processing"
            class="w-full bg-gray-900 text-white py-2.5 rounded-lg
                  hover:bg-gray-800 transition font-medium
                  disabled:opacity-40 disabled:cursor-not-allowed"
          >
            Create
          </button>
        </form>
      </div>
    </div>
  </div>
</template>
