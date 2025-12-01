<script setup>
import AppLayout from '../Layout/App.vue'
import Sidebar from '../Layout/Sidebar.vue'
import { router, useForm } from '@inertiajs/vue3'

defineOptions({
  layout: AppLayout
})

const props = defineProps({
  project: Object,
})

const form = useForm({
  title: props.project.title,
  description: props.project.description,
  due_date: props.project.due_date,
})

function update() {
  form.patch(`/projects/${props.project.id}`)
}

function members() {
  form.get(`/projects/${props.project.id}/members`)
}

function back() {
  router.get('/projects')
}
</script>

<template>
  <Sidebar>
    <!-- SIDEBAR NAV -->
    <template #nav>
      <!-- Active: Project Details -->
      <button
        type="button"
        class="w-full text-left px-3 py-2 rounded-md transition
               bg-gray-900 text-white"
      >
        Project Details
      </button>

      <!-- Inactive: Member Manager -->
      <button
        @click="members"
        class="w-full text-left px-3 py-2 rounded-md transition
               text-gray-700 hover:bg-gray-100"
      >
        Member Manager
      </button>
    </template>

    <!-- MAIN CONTENT -->
    <div class="min-h-screen px-10 py-8">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-semibold text-gray-800">Edit Project</h1>
          <p class="text-sm text-gray-500 mt-1">
            Update the project details and due date.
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
        class="mt-6 max-w-2xl bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6"
      >
        <form @submit.prevent="update" class="space-y-6">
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
              Update Project
            </button>
          </div>
        </form>
      </div>
    </div>
  </Sidebar>
</template>
