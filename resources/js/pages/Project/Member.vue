<script setup>
import AppLayout from '../Layout/App.vue'
import Sidebar from '../Layout/Sidebar.vue'
import { router } from '@inertiajs/vue3'

defineOptions({
  layout: AppLayout
})

const props = defineProps({
  project: {
    type: Object,
  }
})

function edit() {
  router.get(`/projects/${props.project.id}/edit`)
}

function back() {
  router.get('/projects')
}

function kick(id) {
  if(!confirm('Are you sure?')) return

  router.delete(`/projects/${props.project.id}/members/${id}`)
}
</script>

<template>
  <Sidebar>
    <!-- SIDEBAR NAV -->
    <template #nav>
      <!-- Project Details (inactive here) -->
      <button
        @click="edit"
        type="button"
        class="w-full text-left px-3 py-2 rounded-md text-sm
               text-gray-700 hover:bg-gray-100 transition"
      >
        Project Details
      </button>

      <!-- Member Manager (active) -->
      <button
        type="button"
        class="w-full text-left px-3 py-2 rounded-md text-sm
               bg-gray-900 text-white transition"
      >
        Member Manager
      </button>
    </template>

    <!-- MAIN CONTENT -->
    <div class="min-h-screen px-10 py-8">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-semibold text-gray-800">
            Member Manager
          </h1>
          <p class="text-sm text-gray-500 mt-1">
            View and manage members for this project.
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

      <!-- Members Card -->
      <div
        class="mt-6 max-w-2xl bg-white rounded-xl shadow-sm border border-gray-200 px-6 py-5"
      >
        <div class="flex items-center justify-between mb-4">
          <div>
            <h2 class="text-sm font-semibold text-gray-800">
              Project Members
            </h2>
            <p class="text-xs text-gray-500 mt-1">
              Current collaborators on this project.
            </p>
          </div>

          <span class="text-xs text-gray-500">
            {{ props.project.members.length }} member<span
              v-if="props.project.members.length !== 1"
            >s</span>
          </span>
        </div>

        <!-- Members List -->
        <div
          v-if="props.project.members && props.project.members.length"
          class="divide-y divide-gray-100"
        >
          <div
            v-for="member in props.project.members"
            :key="member.id"
            class="flex items-center justify-between py-3"
          >
            <!-- Left: avatar + name/email -->
            <div class="flex items-center gap-3">
              <div
                class="flex h-9 w-9 items-center justify-center rounded-full
                       bg-gray-900 text-white text-xs font-semibold"
              >
                {{ member.name.charAt(0).toUpperCase() }}
              </div>

              <div>
                <p class="text-sm font-medium text-gray-900">
                  {{ member.name }}
                </p>
                <p class="text-xs text-gray-500">
                  {{ member.email }}
                </p>
              </div>
            </div>

            <!-- Right: role + actions -->
            <div class="flex items-center gap-3">
              <span class="text-xs text-gray-500 capitalize">
                {{ member.pivot.role }}
              </span>

              <button
                v-if="member.pivot.role == 'member'"
                @click="kick(member.id)"
                type="button"
                class="px-3 py-1.5 rounded-lg text-xs font-medium
                       border border-red-500 bg-red-500 text-white
                       hover:border-red-700 hover:bg-red-700
                       transition"
              >
                Kick
              </button>
            </div>
          </div>
        </div>

        <!-- Empty state -->
        <div
          v-else
          class="border border-dashed border-gray-300 rounded-lg px-4 py-6
                 text-sm text-gray-500 text-center"
        >
          No members yet. Invite collaborators to work on this project.
        </div>
      </div>
    </div>
  </Sidebar>
</template>
