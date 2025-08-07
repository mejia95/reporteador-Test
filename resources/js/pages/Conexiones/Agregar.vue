<script setup lang="ts">
  import { ref } from 'vue'
  import { Input } from '@/components/ui/input'
  import { Label } from '@/components/ui/label'
  import { Head, Link, useForm } from '@inertiajs/vue3'
  import { Button } from '@/components/ui/button'
  import axios from 'axios'

const props = defineProps({
  tipos_conexion: { type: Array, required: true },
  conexion: { type: Object, required: false, default: () => ({}) },
  tablas: { type: Array, required: false, default: () => [] },
  error: { type: String, required: false, default: '' }
})

const consulta = ref('')
const resultadoConsulta = ref(null)
const errorConsulta = ref('')

const ejecutarConsulta = async () => {
  errorConsulta.value = ''
  resultadoConsulta.value = null
  if (!props.conexion.id_encrypted) {
    errorConsulta.value = 'No se encontró el identificador de la conexión.'
    return
  }
  try {
    const response = await axios.post(`/conexiones/consultar/${encodeURIComponent(props.conexion.id_encrypted)}`, {
      consulta: consulta.value
    })
    resultadoConsulta.value = response.data.resultado
  } catch (e) {
    errorConsulta.value = e.response?.data?.error || 'Error al ejecutar la consulta'
  }
}
</script>

<template>
  <div>
    <Head title="Usar conexión" />
    <h1 class="text-xl font-bold mb-4">Usar conexión</h1>

    <div v-if="conexion && conexion.id">
      <h2 class="font-bold">Conexión: {{ conexion.conexion_nombre }}</h2>
      <p>Tipo: {{ conexion.tipo_conexion_nombre }}</p>
      <p>Host: {{ conexion.conexion_host }}:{{ conexion.conexion_puerto }}</p>
      <p>Base de datos: {{ conexion.conexion_nombre_db }}</p>
    </div>

    <div v-if="tablas && tablas.length">
      <h3 class="font-semibold mt-4">Tablas encontradas:</h3>
      <ul class="list-disc ml-6">
        <li v-for="tabla in tablas" :key="tabla">{{ tabla }}</li>
      </ul>
    </div>

    <!-- NUEVO: Área para consultas -->
    <div v-if="conexion && conexion.id" class="mt-6">
      <Label for="consulta">Consulta SQL</Label>
      <textarea
        id="consulta"
        v-model="consulta"
        rows="5"
        class="w-full border rounded p-2 mt-2"
        placeholder="Escribe tu consulta SQL aquí..."
      ></textarea>
      <Button class="mt-2" @click="ejecutarConsulta">Ejecutar consulta</Button>
    </div>
<!-- {{ conexion }} -->
    <div v-if="resultadoConsulta" class="mt-4">
      <h4 class="font-semibold">Resultado:</h4>
      <pre class="bg-gray-100 p-2 rounded overflow-x-auto">{{ resultadoConsulta }}</pre>
    </div>
    <div v-if="errorConsulta" class="text-red-600 mt-2">
      <strong>Error:</strong> {{ errorConsulta }}
    </div>

    <div v-if="error" class="text-red-600 mt-4">
      <strong>Error:</strong> {{ error }}
    </div>
  </div>
</template>