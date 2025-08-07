  <script setup>
import { useForm } from '@inertiajs/vue3'; // Importar useForm

defineProps({
    conexiones_bds: {
        type: Array,
        required: true,
    }
});

// Definir el formulario usando useForm
const form = useForm({
    conexion: 0, // Valor inicial para el select de conexión
    consulta: '',
    archivo: 1, // Valor inicial para el select de plantilla
    renglon: 1, // Valor inicial para el input de renglón
    titulos_columnas: false, // Valor inicial para el checkbox
    alcance: 0, // Valor inicial para el select de alcance
    titulo: '',
});

// Función para enviar el formulario
function submitForm() {
    // Envía los datos del formulario al método 'store' del controlador
    // Asegúrate de que la ruta 'reportes.store' esté definida en tus rutas web.php
    form.post(route('configuraciones.reportes.crear'), { 
        onSuccess: () => {
            // Opcional: Lógica después de un envío exitoso
            console.log('Reporte configurado exitosamente!');
            // Puedes resetear el formulario si lo deseas
            // form.reset();
            // O redirigir a otra página
            // Inertia.visit(route('some.other.route'));
        },
        onError: (errors) => {
            // Opcional: Lógica para manejar errores de validación u otros errores
            console.error('Error al configurar el reporte:', errors);
            // Inertia maneja automáticamente la visualización de errores si los pasas de vuelta
        },
    });
}
</script>

<template>
    <div class="container">
        <form @submit.prevent="submitForm"> <!-- Enlazar el evento submit a la función submitForm -->
            <div class="row">
                <div class="col-12">
                    <h1>Configuraciones del reporte </h1>
                    <label for="Conexion">Conexion de base de datos</label>
                    <div class="col-12  col-md-6 col-lg-4">
                        <select id="Conexion" v-model="form.conexion" class="form-select" aria-label="Default select example">
                            <option value="0">Selecciona una conexion</option>
                            <option v-for="item in conexiones_bds" :key="item.id" :value="item.id">{{
                                item.conexion_nombre_db }}
                            </option>
                        </select>
                         <!-- Mostrar errores de validación si existen -->
                        <div v-if="form.errors.conexion" class="text-danger">{{ form.errors.conexion }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="row">
                    <div class="col-12">
                        <label for="consulta">Consulta</label>
                        <textarea id="consulta" v-model="form.consulta" rows="5" class="w-full border rounded p-2 mt-2"
                            placeholder="Escribe tu consulta SQL aquí..."></textarea>
                         <!-- Mostrar errores de validación si existen -->
                        <div v-if="form.errors.consulta" class="text-danger">{{ form.errors.consulta }}</div>
                    </div>
                </div>
            </div>
            <div>
                <div class="row">
                    <div class="col-12">
                        <label for="archivo">Plantilla de reporte</label>
                        <div class="col-12  col-md-6 col-lg-4">
                            <!-- NOTA: Este select aún usa conexiones_bds. Deberías cambiarlo para listar plantillas reales. -->
                            <select id="archivo" v-model="form.archivo" class="form-select" aria-label="Default select example">
                                <option value="">Selecciona una plantilla</option> <!-- Cambiado a value="" -->
                                <option v-for="item in conexiones_bds" :key="item.id" :value="item.id">
                                    {{ item.conexion_nombre_db }} <!-- Esto debería ser el nombre de la plantilla -->
                                </option>
                            </select>
                            <br>
                            <!-- La lógica de validación del backend manejará si el 'archivo' es requerido -->
                            <!-- <span v-if="form.archivo != ''" class="text-danger">Plantilla {{ form.archivo }} no encontrada</span> -->
                            <div v-if="form.errors.archivo" class="text-danger">{{ form.errors.archivo }}</div>
                            <br>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="row">
                    <div class="col-12">
                        <label for="renglon">Renglon de incio</label>
                        <input type="number" id="renglon" v-model="form.renglon" placeholder="Renglon de inicio">
                         <!-- Mostrar errores de validación si existen -->
                        <div v-if="form.errors.renglon" class="text-danger">{{ form.errors.renglon }}</div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="row">
                        <label for="titulos_columnas">pintar titulos de columnas</label>
                        <br>
                        <input type="checkbox" id="titulos_columnas" v-model="form.titulos_columnas" class="form-check-input">
                         <!-- Mostrar errores de validación si existen -->
                        <div v-if="form.errors.titulos_columnas" class="text-danger">{{ form.errors.titulos_columnas }}</div>
                        <br>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="row">
                    <label for="titulo">Nombre del reporte</label>
                    <input type="text" id="reporte_nombre" v-model="form.titulo" placeholder="Título">
                     <!-- Mostrar errores de validación si existen -->
                    <div v-if="form.errors.titulo" class="text-danger">{{ form.errors.titulo }}</div>
                </div>
            </div>
            <div class="col-12">
                <div class="row">
                    <label for="alcance">alcance</label>
                    <select id="alcance" v-model="form.alcance" class="form-select" aria-label="Default select example">
                        <option :value="false">Todos</option> <!-- Corregido a boolean false -->
                        <option :value="true">Usuarios</option> <!-- Corregido a boolean true -->
                         <!-- NOTA: Si necesitas más opciones (Usuarios y grupos), el campo 'alcance' en la migración debe ser integer, no boolean. -->
                    </select>
                     <!-- Mostrar errores de validación si existen -->
                    <div v-if="form.errors.alcance" class="text-danger">{{ form.errors.alcance }}</div>
                </div>
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary" :disabled="form.processing">
                    Guardar Configuración
                </button>
            </div>
        </form>
    </div>
</template>
