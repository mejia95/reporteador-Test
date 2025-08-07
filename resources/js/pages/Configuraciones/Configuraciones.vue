<script setup>
    import AppLayout from '@/layouts/AppLayout.vue';
    import { Head, Link } from '@inertiajs/vue3';
    import { Table, TableHead, TableBody, TableRow, TableHeader, TableCell } from "@/components/ui/table";
    import { Button, buttonVariants } from '@/components/ui/button';
    import { onMounted } from 'vue';

    const breadcrumbs = [
        {
            title: 'Configurar Reporte',
            href: '/dashboard',
        },
    ]


    defineProps({
        reportes: Object
    });

    onMounted(() => {
        console.log("Reportes:", reportes);
    });

</script>




<template>

    <Head title="Reportes" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mt-3">
            <Link :href="route('configuraciones.reportes.crear')" :class="buttonVariants('secondary')"> Agregar Reporte
            </Link>
        </div>
        <div class="flex h-full flex-1 flex-col-gap-4 rounded-xl p-4">

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>#</TableHead>
                        <TableHead>Nombre Reporte</TableHead>
                        <TableHead>Nombre de conexion</TableHead>
                        <TableHead>Usuarios permitidos</TableHead>
                        <TableHead>Creado por </TableHead>
                        <TableHead>Fecha de creacion</TableHead>
                        <TableHead class="w-[120px]">Acciones</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="(reporte, index) in reportes.data" :key="reporte.id">
                           <TableCell>{{ (reportes.current_page - 1) * reportes.per_page + index + 1 }}</TableCell>
                        <TableCell>{{ reporte.nombre_reporte }}</TableCell>
                        <TableCell>{{ reporte.conexion_nombre }}</TableCell>
                        <TableCell>{{ reporte.alcance_texto }}</TableCell>
                        <TableCell>usuario autenticado</TableCell>
                        <TableCell>{{ reporte.created_at }}</TableCell>
                        <TableCell>
                            <Link :href="route('configuraciones.reportes.editar', reporte.id_encriptado)"
                                :class="buttonVariants({ variant: 'secondary' })">
                            Editar
                            </Link>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>


        </div>
        <div class="mt-4">
            <span>Página {{ reportes.current_page }} de {{ reportes.last_page }}</span>
            
            <br>

            <span>Total de reportes: {{ reportes.total }}</span>

            <!-- puedes agregar botones para navegar si quieres -->
            <div class="mt-2">
                <Link :href="reportes.prev_page_url" :class="buttonVariants({ variant: 'secondary' })" v-if="reportes.prev_page_url">Anterior</Link>
                <Link :href="reportes.next_page_url" :class="buttonVariants({ variant: 'secondary' })" v-if="reportes.next_page_url">Siguiente</Link>
            </div>
        </div>
    </AppLayout>

</template>