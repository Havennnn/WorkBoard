<script setup>
import AppLayout from '../Layout/App.vue'
import { router, useForm } from '@inertiajs/vue3'

defineOptions({
  layout: AppLayout,
})

const today = new Date().toISOString().slice(0, 10)

const form = useForm({
  title: '',
  description: '',
  due_date: today,
})

function create() {
  form.post('/projects')
}

function back() {
  router.get('/projects')
}
</script>

<template>
  <div class="min-h-screen bg-gray-50 px-10 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-semibold text-gray-800">
          Create Project
        </h1>
        <p class="text-sm text-gray-500 mt-1">
          Set up a new project with a title, description, and due date.
        </p>
      </div>

      <button
        @click="back"
        class="inline-flex items-center px-3 py-1.5 border border-gray-300 
               rounded-md text-sm text-gray-700 bg-white
               hover:bg-gray-50 transition"
      >
        Back
      </button>
    </div>

    <!-- Form Card -->
    <div
      class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6"
    >
      <form @submit.prevent="create" class="space-y-6">
        <!-- Title -->
        <div class="space-y-1">
          <label class="block text-sm font-medium text-gray-700">
            Title
          </label>
          <input
            type="text"
            v-model="form.title"
            class="w-full bg-white border border-gray-300 text-gray-900 rounded-lg
                   px-3 py-2 text-sm focus:ring-2 focus:ring-gray-200 focus:border-gray-400
                   outline-none transition"
          />
          <p v-if="form.errors.title" class="text-red-600 text-sm mt-1">
            {{ form.errors.title }}
          </p>
        </div>

        <!-- Description -->
        <div class="space-y-1">
          <label class="block text-sm font-medium text-gray-700">
            Description
          </label>
          <textarea
            v-model="form.description"
            rows="4"
            class="w-full bg-white border border-gray-300 text-gray-900 rounded-lg
                   px-3 py-2 text-sm focus:ring-2 focus:ring-gray-200 focus:border-gray-400
                   outline-none transition"
          ></textarea>
          <p v-if="form.errors.description" class="text-red-600 text-sm mt-1">
            {{ form.errors.description }}
          </p>
        </div>

        <!-- Due Date -->
        <div class="space-y-1">
          <label class="block text-sm font-medium text-gray-700">
            Due Date
          </label>
          <input
            type="date"
            v-model="form.due_date"
            class="w-full bg-white border border-gray-300 text-gray-900 rounded-lg
                   px-3 py-2 text-sm focus:ring-2 focus:ring-gray-200 focus:border-gray-400
                   outline-none transition"
          />
          <p v-if="form.errors.due_date" class="text-red-600 text-sm mt-1">
            {{ form.errors.due_date }}
          </p>
        </div>

        <!-- Actions -->
        <div class="pt-2 flex justify-end">
          <button
            type="submit"
            :disabled="form.processing"
            class="inline-flex justify-center px-4 py-2.5 rounded-lg text-sm font-medium
                   bg-gray-900 text-white hover:bg-gray-800 transition
                   disabled:opacity-40 disabled:cursor-not-allowed"
          >
            Create Project
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

