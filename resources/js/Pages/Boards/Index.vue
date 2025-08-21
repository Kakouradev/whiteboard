<script setup>
import { useForm } from '@inertiajs/vue3'

defineProps({ boards: Array })

// Form pour créer
const form = useForm({
  title: ''
})

function submit() {
  form.post('/boards', {
    onSuccess: () => form.reset()
  })
}

// Form pour suppression
const deleteForm = useForm({})

function deleteBoard(uuid) {
  if (confirm("Voulez-vous vraiment supprimer ce tableau ?")) {
    deleteForm.delete(`/boards/${uuid}`)
  }
}
</script>

<template>
  <div class="p-6">
    <h1 class="text-xl font-bold mb-4">Mes Tableaux</h1>

    <!-- Formulaire création -->
    <form @submit.prevent="submit" class="mb-4">
      <input v-model="form.title" type="text" placeholder="Nouveau board"
             class="border p-2 rounded" />
      <button type="submit" class="ml-2 bg-blue-600 text-white px-3 py-2 rounded">
        Créer
      </button>
    </form>

    <!-- Liste des tableaux -->
    <ul class="space-y-2">
      <li v-for="board in boards" :key="board.uuid" class="flex items-center justify-between">
        <a :href="`/boards/${board.uuid}`" class="text-blue-600 underline">
          {{ board.title }}
        </a>
        <button @click="deleteBoard(board.uuid)" class="ml-4 text-red-600 hover:underline">
          Supprimer
        </button>
      </li>
    </ul>
  </div>
</template>
