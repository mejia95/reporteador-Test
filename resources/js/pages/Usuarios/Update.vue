<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { type BreadcrumbItem } from '@/types';
    import { Head, Link, useForm } from '@inertiajs/vue3';
    import PlaceholderPattern from '../components/PlaceholderPattern.vue';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import InputError from '@/components/ui/input-error.vue';


    const props = defineProps({
        usuario: { type: Object, required: true },
        perfil: { type: Object, required: true },
        roles: { type: Array, required: true }
    })



    const usuario = props.usuario;
    const perfil = props.perfil;

    const form = useForm({
        
        usuario: usuario.usuario,
        usuario_correo: usuario.usuario_correo,
        password: '',
        rol_id: perfil.rol_id,
        perfil_nombre: perfil.perfil_nombre,
        perfil_primer_apellido: perfil.perfil_primer_apellido,
        perfil_segundo_apellido: perfil.perfil_segundo_apellido,
        estado: usuario.estado,
    })


    const handleSubmit = () => {
        form.put(route('usuarios.actualizar', usuario.id), {
            preserveScroll: true
        })
    }


    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Usuarios',
            href: '/usuarios',
        },
        {
            title: 'Modificar Usuarios',
            href: '/usuarios/editar',
        },

    ];
</script>

<template>

    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">

        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">

                <form action="" class="space-y-6" @submit.prevent="handleSubmit">
                    <div class="flex flex-col gap-4">
                        <div class="flex items">
                            <label for="usuario" class="text-sm font-medium">Usuario</label>
                            <input type="text" id="usuario" name="usuario" class="input input-bordered w-full"
                                v-model="form.usuario" />
                        </div>
                    </div>
                    <div class="flex flex-col gap-4">
                        <div class="flex items">
                            <label for="usuario_correo" class="text-sm font-medium">Correo</label>
                            <input type="email" id="usuario_correo" name="usuario_correo"
                                class="input input-bordered w-full" v-model="form.usuario_correo" />
                        </div>
                    </div>
                    <div class="flex flex-col gap-4">
                        <div class="flex items">
                            <label for="password" class="text-sm font-medium">Contraseña</label>
                            <input type="password" id="password" name="password" class="input input-bordered w-full"
                                v-model="form.password" />
                        </div>
                    </div>
                    <div class="flex flex-col gap-4">
                        <div class="flex items">
                            <label for="rol_id" class="text-sm font-medium">Rol</label>
                            <select v-model="form.rol_id">
                                <option value="">Seleccione un rol</option>
                                <option v-for="rol in roles" :key="rol.id" :value="rol.id">{{ rol.etiqueta }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex flex-col gap-4">
                        <div class="flex items">
                            <label for="perfil_nombre" class="text-sm font-medium">Nombre</label>
                            <input type="text" id="perfil_nombre" name="perfil_nombre"
                                class="input input-bordered w-full" v-model="form.perfil_nombre" />
                        </div>
                    </div>
                    <div class="flex flex-col gap-4">
                        <div class="flex items">
                            <label for="perfil_primer_apellido" class="text-sm font-medium">Primer Apellido</label>
                            <input type="text" id="perfil_primer_apellido" name="perfil_primer_apellido"
                                class="input input-bordered w-full" v-model="form.perfil_primer_apellido" />
                        </div>
                    </div>
                    <div class="flex flex-col gap-4">
                        <div class="flex items">
                            <label for="perfil_segundo_apellido" class="text-sm font-medium">Segundo Apellido</label>
                            <input type="text" id="perfil_segundo_apellido" name="perfil_segundo_apellido"
                                class="input input-bordered w-full" v-model="form.perfil_segundo_apellido" />
                        </div>

                    </div>
                    <div class="flex flex-col gap-4">
                        <div class="flex items">
                            <label for="estado" class="text-sm font-medium">Estado del usuario</label>
                            <select id="estado" v-model="form.estado" class="input input-bordered w-full">
                                <option :value="1">Activo</option>
                                <option :value="0">Inactivo</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <Button variant="ghost" :disabled="form.processing">Guardar </Button>
                    </div>

                </form>
            </div>
        </div>
    </AppLayout>
</template>
