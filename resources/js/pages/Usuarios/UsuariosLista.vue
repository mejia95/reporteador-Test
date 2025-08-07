<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { Head, Link } from '@inertiajs/vue3';
    import { Table, TableHead, TableBody, TableRow, TableHeader, TableCell } from "@/components/ui/table";
    import { Button, buttonVariants } from '@/components/ui/button';
    import { onMounted,ref } from 'vue';
    import { Input } from '@/components/ui/input';
    import { Search } from 'lucide-vue-next';
    import {
        Select,
        SelectContent,
        SelectGroup,
        SelectItem,
        SelectTrigger,
        SelectValue,
    } from '@/components/ui/select';
    const breadcrumbs = [
        {
            title: 'Gestión de Usuarios',
            href: '/usuarios',
        },
    ]

    defineProps({
        usuarios: Object
    })
    const ColumnasdeTabla = ref([
                { valor: 'nombre', etiqueta: 'Nombre del usuario' },
                { valor: 'usuario', etiqueta: 'Usuario' },
                { valor: 'correo', etiqueta: 'Correo electrónico' },
                { valor: 'estado', etiqueta: 'Estado' },
                { valor: 'fecha', etiqueta: 'Fecha de creación' }
            ]);
    const ColumnasdeTablaVista = ref([
        
        'nombre',
        'usuario',
        'correo',
        'estado',
        'fecha',
    ]);
</script>




<template>

    <Head title="Gestión de Usuarios" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <!-- {{ usuarios }} -->

        <div class="flex h-full flex-1 flex-col-gap-4 rounded-xl p-8">
            <div class="relative min-h-[100vh] flex-1  md:min-h-min">
              <div class="row-span-full ">

                <div class="grid md:grid-cols-3 sm:grid-cols-1 gap-4 ">
                   <div class="md:col-span-2 lg:col-span-2 sm:col-span-1 items-center-safe ">
                    <div class="text-2xl font-bold ">Gestión de Usuarios Internos</div>
                    <div class="text-balance text-muted-foreground">Gestión de usuarios internos del sistema.</div>
                  </div>
                  <div class="grid grid-flow-col sm:justify-items-start md:justify-items-end items-center-safe">
                    <Link :href="route('usuarios.crear')" :class="buttonVariants('secondary')"> Agregar Usuario
                    </Link>
                  </div>
                </div>
              </div>
              <div class="row-span-full gap-4 mt-10">
                <div class="grid grid-cols-2">
                    
                  <div class="relative w-full max-w-sm items-center">
                    <div class="relative w-full max-w-sm items-center">
                        <Input
                           
                            
                            id="search"
                            type="text"
                            placeholder="Deshabilitado"
                            disabled
                            class="pl-10"
                        />
                        <span class="absolute start-0 inset-y-0 flex items-center justify-center px-2">
                        <Search class="size-4 text-muted-foreground" />
                        </span>
                    </div>
                  </div>
                  <div class="grid grid-flow-col justify-items-end">
                    <div class="grid grid-cols-1 ">
                        <div >
                            <Select class="w-[100px]" multiple v-model="ColumnasdeTablaVista">
                                <SelectTrigger>
                                    <SelectValue>Columnas</SelectValue>
                                </SelectTrigger>
                                <SelectContent>
                                <SelectGroup>
                                    <SelectItem :value="columnaVista.valor" v-for="columnaVista in ColumnasdeTabla">
                                        {{ columnaVista.etiqueta }}
                                    </SelectItem>
                                </SelectGroup>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>
                    
                   
                  </div>
                </div>
              </div>
              <div class="row-span-full gap-4 mt-5 rounded-lg  border" >
                <div class="grid grid-cols-1 ">
                    <div>
                        <Table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <TableHeader class="bg-muted sticky top-0 z-10">
                                <TableRow>
                                    <TableHead>#</TableHead>
                                    <TableHead>Nombre </TableHead>
                                    <TableHead>Usuario</TableHead>
                                    <TableHead>Correo usuario</TableHead>
                                    <TableHead>Estado</TableHead>
                                    <TableHead>Fecha de creacion</TableHead>
                                    <TableHead class="w-[120px]">Acciones</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <!-- <TableRow> -->
                                <TableRow v-for="(usuario, index) in usuarios.data" :key="usuario.id">
                                    <TableCell>{{ (usuarios.current_page - 1) * usuarios.per_page + index + 1 }}</TableCell>
                                    <TableCell>{{ usuario.perfil_nombre }} {{ usuario.perfil_primer_apellido }}
                                        {{ usuario.perfil_segundo_apellido }}</TableCell>
                                    <TableCell>{{ usuario.usuario }}</TableCell>
                                    <TableCell>{{ usuario.usuario_correo }}</TableCell>
                                    <TableCell>{{ usuario.estado }}</TableCell>
                                    <TableCell>{{ usuario.fecha_creacion }}</TableCell>
                                    <TableCell>
                                        <!-- <Link :href="route('usuarios.editar', usuario.id_encriptado)" -->
                                        <Link :href="route('usuarios.editar', usuario.id)"
                                            :class="buttonVariants({ variant: 'secondary' })">
                                        Editar
                                        </Link>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
                    
                </div>
              </div>
            </div>

            
        </div>


        <!--<div class="mt-3 mr-3 ml-3">
            <Link :href="route('usuarios.crear')" :class="buttonVariants('secondary')"> Agregar Usuario
            </Link>
        </div>

        <div class="flex h-full flex-1 flex-col-gap-4 rounded-xl p-4">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>#</TableHead>
                        <TableHead>Nombre </TableHead>
                        <TableHead>Usuario</TableHead>
                        <TableHead>Correo usuario</TableHead>
                        <TableHead>Estado</TableHead>
                        <TableHead>Fecha de creacion</TableHead>
                        <TableHead class="w-[120px]">Acciones</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="(usuario, index) in usuarios.data" :key="usuario.id">
                        <TableCell>{{ (usuarios.current_page - 1) * usuarios.per_page + index + 1 }}</TableCell>
                        <TableCell>{{ usuario.perfil_nombre }} {{ usuario.perfil_primer_apellido }}
                            {{ usuario.perfil_segundo_apellido }}</TableCell>
                        <TableCell>{{ usuario.usuario }}</TableCell>
                        <TableCell>{{ usuario.usuario_correo }}</TableCell>
                        <TableCell>{{ usuario.estado }}</TableCell>
                        <TableCell>{{ usuario.fecha_creacion }}</TableCell>
                        <TableCell>
                            <Link :href="route('usuarios.editar', usuario.id)"
                                :class="buttonVariants({ variant: 'secondary' })">
                            Editar
                            </Link>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>


        </div>
        <div class="mt-4">
            <span>Página {{ usuarios.current_page }} de {{ usuarios.last_page }}</span>

            <br>

            <span>Total de usuarios: {{ usuarios.total }}</span>

            <div class="mt-2">
                <Link :href="usuarios.prev_page_url" :class="buttonVariants({ variant: 'secondary' })"
                    v-if="usuarios.prev_page_url">Anterior</Link>
                <Link :href="usuarios.next_page_url" :class="buttonVariants({ variant: 'secondary' })"
                    v-if="usuarios.next_page_url">Siguiente</Link>
            </div>
        </div>-->
    </AppLayout>

</template>