<script setup>
import AppLayout from '../Layout/App.vue'
import InviteModal from '../Components/Modals/InviteModal.vue'
import TaskModal from '../Components/Modals/TaskModal.vue'
import EditTaskModal from '../Components/Modals/EditTaskModal.vue'
import { router } from '@inertiajs/vue3'
import { ref } from 'vue'

defineOptions({
  layout: AppLayout,
})

const props = defineProps({
  project: Object,
  tasks: Array,
  isOwner: Boolean,
})


const showInviteModal = ref(false)
const showTaskModal = ref(false)
const showEditTaskModal = ref(false)
const editingTask = ref(null)

function taskDelete(id) {
  router.delete(
    `/projects/${props.project.id}/tasks/${id}`,
    {},
    {
      preserveScroll: true,
    }
  )
}

function toggleTaskStatus(task) {
  const isCompleted = task.status === 'completed'

  const url = isCompleted
    ? `/projects/${props.project.id}/tasks/${task.id}/undone`
    : `/projects/${props.project.id}/tasks/${task.id}/done`

  router.patch(
    url,
    {},
    {
      preserveScroll: true,
    }
  )
}

function openInvite() {
  showInviteModal.value = true
}

function closeInvite() {
  showInviteModal.value = false
}

function openTask() {
  showTaskModal.value = true
}

function closeTask() {
  showTaskModal.value = false
}

function openEditTask(task) {
  editingTask.value = task
  showEditTaskModal.value = true
}

function closeEditTask() {
  showEditTaskModal.value = false
  editingTask.value = null
}

</script>

<template>
  <div class="min-h-screen bg-gray-50 px-10 py-8">
    <!-- Header -->
    <div
      class="px-6 py-4 mb-6 flex items-center justify-between bg-white border border-gray-200 shadow-sm rounded-xl"
    >
      <div>
        <h1 class="text-2xl font-semibold text-gray-900 leading-tight">
          {{ props.project.title }}
        </h1>
        <p class="text-sm text-gray-500 mt-1">
          Project overview, tasks, members, and activity.
        </p>
      </div>

      <div class="flex items-center gap-3">
        <!-- Members avatar list -->
        <ul class="flex -space-x-2">
          <li
            v-for="member in props.project.members"
            :key="member.id"
            class="flex items-center justify-center font-semibold rounded-full
                   h-8 w-8 border-2 border-white bg-gray-900 text-white text-xs shadow-sm"
          >
            {{ member.name.charAt(0).toUpperCase() }}
          </li>
        </ul>

        <!-- Invite button (opens modal) -->
        <button
          type="button"
          @click="openInvite"
          class="inline-flex items-center px-3 py-1.5 text-sm font-medium
                 text-gray-700 border border-gray-300 rounded-lg bg-white
                 hover:bg-gray-50 transition"
        >
          Invite
        </button>
      </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-12 gap-6">    
      <!-- Left: Tasks -->
      <div
        class="col-span-12 lg:col-span-8 bg-white border border-gray-200 shadow-sm rounded-xl px-6 py-5"
      >
        <div class="flex items-center justify-between mb-4">
          <div>
            <h2 class="text-lg font-semibold text-gray-900">
              Project Tasks
            </h2>
            <p class="text-xs text-gray-500 mt-1">
              Track tasks and due dates for this project.
            </p>
          </div>

          <button
            @click="openTask"
            class="inline-flex items-center px-3 py-1.5 text-sm font-medium
                   border border-gray-300 rounded-lg text-gray-700 bg-white
                   hover:bg-gray-50 transition"
          >
            + Add Task
          </button>
        </div>

        <div
          v-if="tasks && tasks.length"
          class="divide-y divide-gray-100"
        >
          <div
            v-for="task in tasks"
            :key="task.id"
            class="flex items-center justify-between py-3 px-2 rounded-md hover:bg-gray-100"
          >
            <!-- Task info -->
            <div class="flex flex-col">
              <h3
                class="text-sm font-medium"
                :class="task.status === 'completed' ? 'text-gray-400 line-through' : 'text-gray-900'"
              >
                {{ task.title }}
              </h3>
              <p
                class="text-xs mt-0.5"
                :class="task.status === 'completed' ? 'text-gray-400 line-through' : 'text-gray-500'"
              >
                Due: {{ task.due_date }}
              </p>
            </div>

            <!-- Assignee -->
            <div
              v-if="isOwner" 
              class="flex py-2 justify-center items-center text-sm"
              :class="task.status === 'completed' ? 'text-gray-400 line-through' : 'text-gray-900'"
            >
              <p>
                {{ task.assignee ? task.assignee.name : 'Unassigned' }}
              </p>
            </div>

            <!-- Controls -->
            <div class="flex items-center gap-2">
              <label class="inline-flex items-center gap-1 text-xs text-gray-600">
                <input
                  type="checkbox"
                  class="rounded border-gray-300 hover:cursor-pointer"
                  :checked="task.status === 'completed'"
                  @change="toggleTaskStatus(task)"
                />
                <span>Done</span>
              </label>
              <div v-if="isOwner" class="flex items-center gap-1">
                <button
                  @click="taskDelete(task.id)"
                  class="p-2 rounded-md hover:bg-gray-300 hover:cursor-pointer transition flex items-center justify-center"
                >
                  <svg class="w-4 h-4 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                  </svg>
                </button>

                <button
                  @click="openEditTask(task)"
                  class="p-2 rounded-md hover:bg-gray-300 hover:cursor-pointer transition flex items-center justify-center"
                >
                  <svg class="w-4 h-4 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        <div
          v-else
          class="mt-4 border border-dashed border-gray-300 rounded-lg px-4 py-6 text-sm text-gray-500 text-center"
        >
          No tasks yet. Add a task to get started.
        </div>

      </div>

      <!-- Right: Details & Activity -->
      <div class="col-span-12 lg:col-span-4 space-y-4">
        <!-- Description Card -->
        <div
          class="bg-white border border-gray-200 shadow-sm rounded-xl px-6 py-5"
        >
          <div class="flex items-center justify-between mb-2">
            <h2 class="text-sm font-semibold text-gray-800">
              Project Description
            </h2>
          </div>

          <span
            class="inline-flex items-center mt-1 text-xs rounded-full py-0.5 px-2
                   italic text-red-600 border border-red-500 bg-red-50"
          >
            Due {{ props.project.due_date }}
          </span>

          <p class="text-sm text-gray-700 mt-3 leading-relaxed">
            {{ props.project.description }}
          </p>
        </div>

        <!-- Activity Card -->
        <div
          class="bg-white border border-gray-200 shadow-sm rounded-xl px-6 py-5"
        >
          <h2 class="text-sm font-semibold text-gray-800 mb-2">
            Project Activity
          </h2>
          <ul class="text-sm text-gray-600 space-y-1 list-disc pl-5 mt-2">
            <li>Pia invited a member</li>
            <li>Pia created and assigned a task</li>
            <li>Pia created the project</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Invite Modal -->
    <InviteModal
      :project="props.project"
      :show="showInviteModal"
      @close="closeInvite"
    />

    <!-- Task Modal -->
    <TaskModal
      :project="props.project"
      :show="showTaskModal"
      @close="closeTask"
    />

    <!-- Edit Task Modal -->
    <EditTaskModal
      v-if="editingTask"
      :project="props.project"
      :task="editingTask"
      :show="showEditTaskModal"
      @close="closeEditTask"
    />
  </div>
</template>
