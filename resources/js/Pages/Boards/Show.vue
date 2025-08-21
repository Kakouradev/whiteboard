<script setup>
import { useForm } from '@inertiajs/vue3'

defineProps({ board: Object })

// Form pour suppression
const form = useForm({})

function deleteBoard(uuid) {
  if (confirm("Voulez-vous vraiment supprimer ce tableau ?")) {
    form.delete(`/boards/${uuid}`)
  }
}
</script>

<template>
  <div class="p-6 max-w-5xl mx-auto">
    <h1 class="text-2xl font-bold">Board: {{ board.title }}</h1>
    <p class="text-gray-600 mb-4">Ici on mettra le canvas (Semaine 2).</p>

    <div class="flex items-center gap-4">
      <a href="/boards" class="text-blue-600 underline">← Retour</a>
      <button @click="deleteBoard(board.uuid)" class="bg-red-600 text-white px-3 py-2 rounded">
        Supprimer ce tableau
      </button>
    </div>
  </div>
</template>
