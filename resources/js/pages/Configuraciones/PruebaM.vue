<script setup>
    import { useForm } from '@inertiajs/vue3';

    const props = defineProps({
        reporte: { type: Object, required: true },
        lista_conexiones: { type: Array, required: true },
        usuarios: { type: Array, required: true },
        plantillas: { type: Array, required: true },
        usuarios_seleccionados: { type: Object, required: true },
        parametros: { type: Array, default: () => [] }
    });

    const reporte = props.reporte;

    const form = useForm({
        nombre_reporte: reporte.nombre_reporte,
        conexion: reporte.id_conexion,
        consulta: reporte.consulta_sql,
        archivo: null,
        plantilla_existente_id: '',
        renglon: reporte.renglon_inicio || 1,
        titulos_columnas: reporte.pintar_encabezado || false,
        alcance: reporte.alcance || false,
        p_usuarios: props.usuarios_seleccionados,
        parametros_adicionales: props.parametros.map(param => ({
            nombre: param.nombre,
            valor: param.valor,
            orden: param.orden
        }))
    });


    const agregarParametro = () => {
        form.parametros_adicionales.push({ nombre: '', valor: '', orden: form.parametros_adicionales.length + 1 });
    };
    const eliminarParametro = (index) => {
        form.parametros_adicionales.splice(index, 1);
    };
    

    const handleSubmit = () => {
        form.put(route('configuraciones.reportes.', reporte.id_encriptado), {
            onSuccess: () => {
                console.log('Formulario actualizado correctamente');
            },
            onError: (errors) => {
                console.error('Errores al actualizar el formulario:', errors);
            },
        });
    };

    const handleFileUpload = (event) => {
        form.archivo = event.target.files[0];
    };
</script>

<template>
    <div class="container">
        <form @submit.prevent="handleSubmit">
            <!-- Campos del formulario -->
            <div class="row">
                <div class="col-12">
                    <h1>Configurar Reporte </h1>
                    <br>
                    <label for="Conexion">Conexion de base de datos</label>
                    <div class="col-12  col-md-6 col-lg-4">
                        <select id="Conexion" v-model="form.conexion" class="form-select"
                            aria-label="Default select example">
                            <option value="0">Selecciona una conexion</option>
                            <option v-for="item in lista_conexiones" :key="item.id" :value="item.id">{{
                                item.conexion_nombre_db }}
                            </option>
                        </select>
                    </div>
                </div>
            </div>
            <br>
            <br>
            <div class="col-12">
                <div class="row">
                    <div class="col-12">
                        <label for="consulta">
                            <H1>Consulta SQL</H1>
                        </label>
                        <textarea id="consulta" v-model="form.consulta" rows="5" class="w-full border rounded p-2 mt-2"
                            placeholder="Escribe tu consulta SQL aquí..."></textarea>

                    </div>
                </div>
            </div>
            <br>
            <div>
                <div class="row">
                    <div class="col-12">
                        <label for="archivo">Plantilla de reporte</label>
                        <div class="col-12  col-md-6 col-lg-4">
                            <label for="archivo">Subir plantilla Excel</label>
                            <input type="file" id="archivo" class="form-control" @change="handleFileUpload"
                                accept=".xlsx" />
                        </div>
                    </div>
                    <div class="plantilla">
                        <label for="plantillas_por_defecto">Plantillas en base</label>
                        <div class="col-12  col-md-6 col-lg-4">
                            <select id="plantillas_por_defecto" v-model="form.plantilla_existente_id"
                                class="form-select" aria-label="Default select example">
                                <option value="0">Selecciona una plantilla</option>
                                <option v-for="item in plantillas" :key="item.id" :value="item.id">{{
                                    item.nombre_archivo }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="col-12">
                <div class="row">
                    <label for="renglon">Renglon de incio</label>
                    <div class="col-12  col-md-6 col-lg-4">
                        <input type="number" id="renglon" v-model="form.renglon" placeholder="Renglon de inicio">
                    </div>
                </div>
            </div>
            <br>
            <div class="col-12">
                <div class="row">
                    <label for="titulos_columnas">pintar titulos de columnas</label>
                    <br>
                    <input type="checkbox" id="titulos_columnas" v-model="form.titulos_columnas"
                        class="form-check-input">
                    <br>
                </div>
            </div>
            <br>
            <div class="col-12">
                <div class="row">
                    <label for="titulo">Nombre del reporte</label>
                    <div class="col-12  col-md-6 col-lg-4">
                        <input type="text" id="reporte_nombre" v-model="form.nombre_reporte" placeholder="Título">
                    </div>
                </div>
            </div>
            <br>
            <div class="col-12">
                <div class="row">
                    <label for="alcance">alcance</label>
                    <div class="col-12  col-md-6 col-lg-4">
                        <select id=" alcance" v-model="form.alcance" class="form-select"
                            aria-label="Default select example">
                            <option :value="false">Todos</option>
                            <option :value="true">Usuarios</option>
                        </select>
                    </div>
                </div>
            </div>
            <br>
            <div>
                <div class="row">
                    <label for="Conexion">Seleccionar usuarios:</label>
                    <select id="Conexion" v-model="form.p_usuarios" class="form-select" multiple
                        aria-label="Seleccionar usuarios">
                        <option v-for="item in usuarios" :key="item.id" :value="item.id">
                            {{ item.perfil_nombre + ' ' + item.perfil_primer_apellido + ' ' +
                                item.perfil_segundo_apellido }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="parametros-adicionales">
                <label>Parámetros adicionales</label>
                <div v-for="(param, idx) in form.parametros_adicionales" :key="idx" class="row mb-2">
                    <div class="col">
                        <input v-model="param.nombre" placeholder="Nombre" class="form-control" />
                    </div>
                    <div class="col">
                        <input v-model="param.valor" placeholder="Valor" class="form-control" />
                    </div>
                    <div class="col">
                        <input v-model="param.orden" type="number" min="1" class="form-control" />
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-danger btn-sm" @click="eliminarParametro(idx)">X</button>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" @click="agregarParametro">Agregar
                    parámetro</button>
            </div>


            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary" :disabled="form.processing">
                    Guardar Configuración
                </button>
            </div>
        </form>
    </div>
</template>
