<script setup>
import { toRefs } from 'vue'
import AppLayout from '../Layout/App.vue'
import { Link, router } from '@inertiajs/vue3'

const props = defineProps({
  projects: {
    type: Object,
  },
  invitations: {
    type: Array,
    default: () => [],
  },
})

const { projects, invitations } = toRefs(props)

defineOptions({
  layout: AppLayout,
})

function add() {
  router.get(`/projects/create`)
}

function show(id) {
  router.get(`/projects/${id}`)
}

function remove(id) {
  if (!confirm('Are you sure you want to delete this project?')) return

  router.delete(`/projects/${id}`)
}

function edit(id) {
  router.get(`/projects/${id}/edit`)
}

function accept(id) {
  router.post(`/invitations/${id}/accept`)
}

function decline(id) {
  router.delete(`/invitations/${id}/decline`)
}
</script>

<template>
  <div class="min-h-screen bg-gray-50 px-10 py-8 flex flex-col">
    <!-- Header -->
    <div
      class="flex items-center justify-between mb-6 px-6 py-4 bg-white border border-gray-200 shadow-sm rounded-xl"
    >
      <div>
        <h1 class="text-2xl font-semibold text-gray-900 tracking-tight">
          Projects
        </h1>
        <p class="text-sm text-gray-500 mt-1">
          Manage your projects and invitations in one place.
        </p>
      </div>

      <div>
        <button
          @click="add"
          class="inline-flex items-center px-4 py-2 text-sm font-medium
                 rounded-lg border border-gray-300 bg-white text-gray-700
                 hover:bg-gray-50 transition"
        >
          + Add a Project
        </button>
      </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-12 gap-6 flex-1">
      <!-- Projects Column -->
      <div class="col-span-12 lg:col-span-9 space-y-6">
        <!-- Project Cards Grid -->
        <div
          v-if="projects.data && projects.data.length"
          class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3"
        >
          <article
            v-for="project in projects.data"
            :key="project.id"
            @click="show(project.id)"
            class="bg-white rounded-xl border border-gray-200 shadow-sm p-5
                   transition hover:shadow-md hover:-translate-y-0.5
                   flex flex-col hover:cursor-pointer"
          >
            <!-- Header -->
            <div class="space-y-1">
              <span class="text-[11px] uppercase tracking-wide text-gray-400">
                Project #{{ project.id }}
              </span>
              <h2 class="text-lg font-semibold text-gray-900 leading-snug">
                {{ project.title }}
              </h2>
            </div>

            <!-- Owner -->
            <p class="mt-2 text-xs text-gray-500 italic">
              Owner: {{ project.owner.name }}
            </p>

            <!-- Description -->
            <p class="mt-3 text-sm text-gray-600 line-clamp-3">
              {{ project.description }}
            </p>

            <!-- Footer -->
            <div
              class="mt-auto pt-4 flex items-center justify-between text-xs text-gray-500"
            >
              <span>Due: {{ project.due_date }}</span>
              <span
                class="inline-flex items-center px-2 py-1 rounded-full
                       bg-gray-100 text-gray-700 font-medium"
              >
                In Progress
              </span>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-2 mt-4">
              <button
                @click.stop="edit(project.id)"
                class="py-1.5 px-4 border border-gray-300 text-gray-700 rounded-lg text-xs
                       bg-white hover:bg-gray-50 hover:border-gray-400 hover:cursor-pointer
                       transition"
              >
                Edit
              </button>
              <button
                @click.stop="remove(project.id)"
                class="py-1.5 px-3 border border-red-500 bg-red-500 text-white rounded-lg text-xs
                       hover:border-red-700 hover:bg-red-700 hover:cursor-pointer
                       transition"
              >
                Delete
              </button>
            </div>
          </article>
        </div>

        <!-- Empty State -->
        <div
          v-else
          class="mt-4 border border-dashed border-gray-300 rounded-xl p-10
                 text-center text-sm text-gray-500 bg-white"
        >
          No projects yet. Start by creating your first project.
        </div>

        <!-- Pagination -->
        <nav
          v-if="projects.last_page && projects.last_page > 1"
          class="pt-4 flex items-center justify-between"
        >
          <div class="text-sm text-gray-600">
            <span>
              Showing <strong>{{ projects.from }}</strong> –
              <strong>{{ projects.to }}</strong> of
              <strong>{{ projects.total }}</strong> projects
            </span>
          </div>

          <ul class="inline-flex items-center gap-1">
            <li
              v-for="(link, idx) in projects.links"
              :key="idx"
            >
              <!-- clickable link -->
              <Link
                v-if="link.url"
                :href="link.url"
                :preserve-scroll="true"
                :preserve-state="true"
                class="px-3 py-1.5 border rounded-md text-xs font-medium transition
                       hover:bg-gray-100"
                :class="
                  link.active
                    ? 'bg-gray-900 text-white border-gray-900'
                    : 'bg-white text-gray-700 border-gray-300'
                "
                :aria-current="link.active ? 'page' : null"
              >
                <span v-html="link.label"></span>
              </Link>

              <!-- disabled / no-url -->
              <span
                v-else
                class="px-3 py-1.5 border rounded-md text-xs bg-white text-gray-400 border-gray-200"
                v-html="link.label"
                aria-hidden="true"
                rel="nofollow"
              />
            </li>
          </ul>
        </nav>
      </div>

      <!-- Side Content (Invitations) -->
      <div class="col-span-12 lg:col-span-3 space-y-4">
        <!-- Invitation Header -->
        <div class="bg-white border border-gray-200 shadow-sm rounded-xl px-4 py-3">
          <h2 class="text-sm font-semibold text-gray-800">
            Invitation List
          </h2>
          <p class="text-xs text-gray-500 mt-1">
            Manage your pending project invitations.
          </p>
        </div>

        <!-- Invitation List -->
        <ul v-if="invitations.length" class="space-y-3">
          <li
            v-for="invite in invitations"
            :key="invite.id"
            class="bg-white border border-gray-200 shadow-sm rounded-xl px-4 py-3"
          >
            <p class="text-xs font-semibold text-gray-800">
              You are invited!
            </p>

            <p class="text-xs text-gray-500 mt-1">
              By: <span class="font-medium text-gray-700">{{ invite.inviter.name }}</span>
            </p>

            <p class="text-xs text-gray-500">
              Project:
              <span class="font-medium text-gray-700">
                {{ invite.project.title }}
              </span>
            </p>

            <!-- Actions -->
            <div class="flex justify-end gap-2 mt-3">
              <button
                @click="accept(invite.id)"
                class="px-3 py-1.5 border border-green-500 bg-green-500 text-white rounded-lg text-xs
                       hover:border-green-700 hover:bg-green-700 hover:cursor-pointer
                       transition"
              >
                Accept
              </button>
              <button
                @click="decline(invite.id)"
                class="px-3 py-1.5 border border-red-500 bg-red-500 text-white rounded-lg text-xs
                       hover:border-red-700 hover:bg-red-700 hover:cursor-pointer
                       transition"
              >
                Decline
              </button>
            </div>
          </li>
        </ul>

        <!-- No invitations -->
        <p
          v-else
          class="text-xs text-gray-500 text-center bg-white border border-dashed border-gray-300 rounded-xl py-6"
        >
          You have no pending invitations.
        </p>
      </div>
    </div>
  </div>
</template>

