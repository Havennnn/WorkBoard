<template>
  <div class="bg-gray-50 min-h-screen">
    <div class="flex">
      <!-- Sidebar -->
      <aside class="w-64 bg-white border-r border-gray-200 p-6 space-y-6">
        <div>
          <h2 class="text-xs font-semibold text-gray-500 tracking-wide uppercase">
            Project
          </h2>

          <nav class="mt-3 space-y-1 text-sm">
            <!-- Navigation Slot -->
            <slot name="nav" />
          </nav>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="flex-1">
        <slot />
      </main>
    </div>
  </div>
</template>
