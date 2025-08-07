<script setup>
    import { ref,onMounted, computed } from 'vue';
    import { Cable,Plus, Settings2,Globe,ChevronLeft,ChevronRight,RotateCw,User,FilePen,Search,ChevronUp,ChevronDown,ChevronsUpDown,FileSearch } from 'lucide-vue-next';
    import AppLayout from '@/layouts/AppLayout.vue';
    import { Button } from '@/components/ui/button';
    import { Badge } from '@/components/ui/badge'
    import { Input } from '@/components/ui/input';
    import { router,Head,Link } from '@inertiajs/vue3';
    
    import {
        Table,
        TableBody,
        TableCell,
        TableHead,
        TableHeader,
        TableRow,
    } from "@/components/ui/table";
    import {
        Pagination,
        PaginationContent,
        PaginationEllipsis,
        PaginationItem,
        PaginationNext,
        PaginationPrevious,
    } from '@/components/ui/pagination';
    import {
        Select,
        SelectContent,
        SelectGroup,
        SelectItem,
        SelectTrigger,
        SelectValue,
    } from '@/components/ui/select';
    const props = defineProps({
        reportes: Object,
        busqueda:String
    });

    const LoaderInformacion = ref(false);
    

    const aplicarFlitros = async()=>{
        
        PaginaInformacion.value=1;
        await PeticionObtenerConexiones();
        FiltroBusquedaAplicado.value=true;
        if(!CampoBusquedaFiltros.value){FiltroBusquedaAplicado.value=false;}        
    }

    const debounce = (func,delay)=>{
        let timeout;
        return function (...args){
            clearTimeout(timeout);
            timeout = setTimeout(()=>{
                func.apply(this,args);
            },delay);
        };
    }

    const ColumnasdeTabla = ref([
                { valor: 'titulo', etiqueta: 'Título del reporte' },
                { valor: 'tipo', etiqueta: 'Tipo de conexión' },
                { valor: 'creado', etiqueta: 'Creado por' },
                { valor: 'alcance', etiqueta: 'Alcance' }
            ]);
    const ColumnasdeTablaVista = ref([
        
        'titulo',
        'tipo',
        'creado',
        'alcance',
    ]);

    const breadcrumbs = [
        {
            title: 'Configuraciones de reportes',
            href: '/configuraciones/reportes',
        },
    ]
    const PaginaInformacion = ref(1);
    const ordenarPor = ref(null);
    const orden = ref(null);
    
    const CampoBusquedaFiltros = ref(null);  

    onMounted(()=>{
        PaginaInformacion.value = props.reportes.current_page;
        CampoBusquedaFiltros.value= props.busqueda ?? null;
        var elemento = document.getElementById("search");
        
        if (CampoBusquedaFiltros.value !== null) {
            elemento.focus();
        }
    })
    const FiltroBusquedaAplicado = ref(false);
    const SinInformacion = computed(()=>{
        if(props.reportes.data.length <1 && ( FiltroBusquedaAplicado.value)){
            return "sin_registros_filtros";
        }
        return "sin_registros";
    });

    const SetOrdenInformacion = async (columna) => {
        ordenarPor.value = columna;
        if(!orden.value){orden.value = 'asc';}else if(orden.value =='asc'){orden.value  = "desc";}else{orden.value =null;ordenarPor.value=null;}
        
        await ObtenerInformacionPorPagina();
    };

    const LimpiarFiltrosBusqueda = async()=>{
        PaginaInformacion.value=1;
        CampoBusquedaFiltros.value = null;
        ordenarPor.value=null;
        orden.value=null;
        FiltroBusquedaAplicado.value=false;
        await ObtenerInformacionPorPagina();
    }

    const ObtenerInformacionPorPagina = async() => {
        const params = {
            page: PaginaInformacion.value,
            ordenarPor:ordenarPor.value ?? null,
            orden:orden.value ?? null
        };
        if (CampoBusquedaFiltros.value && CampoBusquedaFiltros.value.length > 0) {
            params.busqueda = CampoBusquedaFiltros.value;
        }
        await router.visit('/configuraciones/reportes', {
            method: 'get',
            data: params,
            preserveState: true,
            replace: true
        });
    }

    const PeticionObtenerConexiones = debounce(ObtenerInformacionPorPagina,355);

</script>
<template>
    <Head title="Conf. de Reportes" />

    <AppLayout :breadcrumbs="breadcrumbs">
       
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-8">
            <div class="relative min-h-[100vh] flex-1  md:min-h-min">
              <div class="row-span-full ">
                <div class="grid md:grid-cols-3 sm:grid-cols-1 gap-4 ">
                   <div class="md:col-span-2 lg:col-span-2 sm:col-span-1 items-center-safe ">
                    <div class="text-2xl font-bold ">Configuraciones de reportes</div>
                    <div class="text-balance text-muted-foreground">Listado de configuraciones realizadas para la generación de reportes por el usuario, incluyendo título, fecha y alcance.</div>
                  </div>
                  <div class="grid grid-flow-col sm:justify-items-start md:justify-items-end items-center-safe">
                    <Link :href="route('configuraciones.reportes.crear')" >
                        <Button class="cursor-pointer">Agregar</Button>
                    </Link>
                  </div>
                </div>
              </div>
              <div class="row-span-full gap-4 mt-10">
                <div class="grid grid-cols-2">
                    
                  <div class="relative w-full max-w-sm items-center">
                    <div class="relative w-full max-w-sm items-center">
                        <Input
                           
                            v-model="CampoBusquedaFiltros"
                            id="search"
                            type="text"
                            placeholder="Buscar por Título, RID, Conexión, Tipo de conexión, Autor"
                            @input="aplicarFlitros();"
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
              <div class="row-span-full gap-4 mt-5 rounded-lg  border" v-if="reportes.data.length>0" >
                <div class="grid grid-cols-1 ">
                    <div>
                        <Table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <TableHeader class="bg-muted sticky top-0 z-10">
                                <TableRow>
                                    <TableHead class="text-center px-2 py-3">#</TableHead>
                                    <TableHead 
                                        class="text-center px-2 py-3 cursor-pointer transition-colors hover:bg-primary/10 dark:hover:bg-primary/20" 
                                        @click="SetOrdenInformacion('cf_rep.id')"
                                    >
                                        
                                        <div class="flex items-center gap-2">
                                            RID
                                            <ChevronUp v-if="ordenarPor === 'cf_rep.id' && orden === 'asc'" class="h-4 w-4" />
                                            <ChevronDown v-if="ordenarPor === 'cf_rep.id' && orden === 'desc'" class="h-4 w-4" />
                                            <ChevronsUpDown v-if="ordenarPor !== 'cf_rep.id'" class="h-4 w-4" />
                                        </div>
                                    </TableHead>
                                    <TableHead 
                                        class="px-4 py-3 cursor-pointer transition-colors hover:bg-primary/10 dark:hover:bg-primary/20" 
                                        v-if="ColumnasdeTablaVista.includes('titulo')"
                                        @click="SetOrdenInformacion('cf_rep.nombre_reporte')"
                                    >
                                        <div class="flex items-center gap-2">
                                            Título del reporte
                                            <ChevronUp v-if="ordenarPor === 'cf_rep.nombre_reporte' && orden === 'asc'" class="h-4 w-4" />
                                            <ChevronDown v-if="ordenarPor === 'cf_rep.nombre_reporte' && orden === 'desc'" class="h-4 w-4" />
                                            <ChevronsUpDown v-if="ordenarPor !== 'cf_rep.nombre_reporte'" class="h-4 w-4" />
                                        </div>
                                        
                                    </TableHead>
                                    <TableHead 
                                        class="px-4 py-3 cursor-pointer transition-colors hover:bg-primary/10 dark:hover:bg-primary/20" 
                                        @click="SetOrdenInformacion('dr.etiqueta')"
                                        v-if="ColumnasdeTablaVista.includes('tipo')"
                                    >
                                        <div class="flex items-center gap-2">
                                            Tipo de conexión
                                            <ChevronUp v-if="ordenarPor === 'dr.etiqueta' && orden === 'asc'" class="h-4 w-4" />
                                            <ChevronDown v-if="ordenarPor === 'dr.etiqueta' && orden === 'desc'" class="h-4 w-4" />
                                            <ChevronsUpDown v-if="ordenarPor !== 'dr.etiqueta'" class="h-4 w-4" />
                                        </div>
                                        
                                    </TableHead>
                                    <TableHead 
                                        class="px-4 py-3 cursor-pointer transition-colors hover:bg-primary/10 dark:hover:bg-primary/20" 
                                        @click="SetOrdenInformacion('cf_rep.created_at')"
                                        v-if="ColumnasdeTablaVista.includes('creado')"
                                    >
                                        <div class="flex items-center gap-2">
                                            Creado por 
                                            <ChevronUp v-if="ordenarPor === 'cf_rep.created_at' && orden === 'asc'" class="h-4 w-4" />
                                            <ChevronDown v-if="ordenarPor === 'cf_rep.created_at' && orden === 'desc'" class="h-4 w-4" />
                                            <ChevronsUpDown v-if="ordenarPor !== 'cf_rep.created_at'" class="h-4 w-4" />
                                        </div>
                                       
                                    </TableHead>
                                    <TableHead 
                                        class="px-4 py-3 cursor-pointer transition-colors hover:bg-primary/10 dark:hover:bg-primary/20" 
                                        v-if="ColumnasdeTablaVista.includes('alcance')"
                                         @click="SetOrdenInformacion('alcance')"
                                    >
                                        <div class="flex items-center gap-2">
                                            Alcance
                                            <ChevronUp v-if="ordenarPor === 'alcance' && orden === 'asc'" class="h-4 w-4" />
                                            <ChevronDown v-if="ordenarPor === 'alcance' && orden === 'desc'" class="h-4 w-4" />
                                            <ChevronsUpDown v-if="ordenarPor !== 'alcance'" class="h-4 w-4" />
                                        </div>
                                        
                                    </TableHead>
                                    <TableHead class="px-2 py-3"></TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-for="(reporte, index) in reportes.data" :key="reporte.id"
                                    :class="index % 2 === 0 ? 'bg-white dark:bg-gray-900' : 'bg-gray-50 dark:bg-gray-800'"
                                    class="transition-colors hover:bg-primary/10 dark:hover:bg-primary/20 group">
                                    <TableCell class="text-center w-20 px-2 py-2 align-middle">{{ (reportes.current_page - 1) * reportes.per_page + index + 1 }}</TableCell>
                                    <TableCell class="text-center w-20 px-2 py-2 align-middle">
                                        <span class="text-xs font-mono text-gray-500 dark:text-gray-400">RID: {{reporte.id}}</span>
                                    </TableCell>
                                    <TableCell class="px-4 py-2 align-middle max-w-xs" v-if="ColumnasdeTablaVista.includes('titulo')">
                                        <div class="space-y-1 w-full">
                                            <div class="break-all max-w-full truncate" :title="reporte.nombre_reporte">
                                                <span class="font-bold text-gray-900 dark:text-white">{{ reporte.nombre_reporte }}</span>
                                            </div>
                                            <div>
                                                <Badge variant="secondary" class="gap-2 py-1 cursor-pointer" :title="reporte.conexion_nombre">
                                                    <Cable /> {{reporte.conexion_nombre}}
                                                </Badge>
                                            </div>
                                        </div>
                                    </TableCell>
                                    <TableCell class="px-4 py-2 align-middle" v-if="ColumnasdeTablaVista.includes('tipo')">
                                        <Badge class="font-bold cursor-pointer" :title="reporte.conexion_tipo">
                                            {{ reporte.conexion_tipo }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell class="px-4 py-2 align-middle max-w-xs" v-if="ColumnasdeTablaVista.includes('creado')">
                                        <div class="flex flex-col gap-0.5">
                                            <span class="truncate font-medium" :title="reporte.autor">{{ reporte.autor }}</span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ reporte.created_at }}</span>
                                        </div>
                                    </TableCell>
                                    <TableCell class="px-4 py-2 align-middle" v-if="ColumnasdeTablaVista.includes('alcance')">
                                        <div>
                                            <Badge variant="ghost" class="gap-1 cursor-pointer" :title="reporte.alcance_texto">
                                                <Globe v-if="reporte.alcance_texto!='Usuarios'" class="h-3 w-3" />
                                                <User v-else class="h-3 w-3" />
                                                {{ reporte.alcance_texto }}
                                            </Badge>
                                        </div>
                                    </TableCell>
                                    <TableCell class="text-center px-2 py-2 align-middle">
                                        <Link :href="`/configuraciones/reportes/${reporte.id_encriptado}/editar`" class="inline-flex items-center justify-center">
                                            <Button size="icon" variant="ghost" class="cursor-pointer" :title="'Editar reporte ' + reporte.nombre_reporte">
                                                <FilePen  class="h-4 w-4" />
                                            </Button>
                                        </Link>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
                    
                </div>
                <div class="grid grid-cols-2 flex justify-start py-4">
                    <div class="flex justify-start w-full">
                        
                        <Pagination v-model:page="PaginaInformacion" v-slot="{ page }" @update:page="ObtenerInformacionPorPagina(reportes.current_page)" :items-per-page="10" :total="reportes.total" :sibling-count="1" :default-page="PaginaInformacion"  show-edges>
                            <PaginationContent v-slot="{ items }" class="flex justify-start w-full">
                            <PaginationPrevious class="cursor-pointer">
                                <ChevronLeft />
                            </PaginationPrevious>
                            <template v-for="(item, index) in items" :key="index">
                                
                                <PaginationItem
                                v-if="item.type === 'page'"
                                :class="PaginaInformacion == item.value ? 'cursor-pointer bg-primary text-white':'cursor-pointer bg-secondary'"
                                :value="item.value"
                                :is-active="item.value === page"
                                >
                                {{ item.value }}
                                </PaginationItem>
                                <PaginationEllipsis v-else/>
                            </template>

                           

                            <PaginationNext class="cursor-pointer">
                                <ChevronRight />
                            </PaginationNext>
                            </PaginationContent>
                        </Pagination>
                    </div>
                    <div class="grid grid-flow-col text-end justify-items-end items-center gap-1">
                       <span class="text-end items-center">{{reportes.to}} - {{ reportes.total }} registros <Button @click="aplicarFlitros()" size="icon" variant="ghost"><RotateCw class="size-4 " /></Button></span>
                       
                    </div>
                </div>
              </div>
              <div class="row-span-full gap-4 mt-5 rounded-lg  items-center-safe" v-else>
                    <div class="grid grid-cols-1 items-center-safe">
                        <div class="justify-items-center items-center-safe mt-10">
                            <FileSearch size="45"/>
                        </div>
                        
                    <div class="text-center mt-5">
                        <span class="font-bold">Sin datos para mostrar</span>
                    </div>
                    <div class="text-center text-muted-foreground">
                        <span>{{SinInformacion  == 'sin_registros' ?  'Aún no tienes conexiones. Crea una nueva para empezar.':'No se encontraron coincidencias. Prueba cambiando los filtros o términos de búsqueda.'}}</span>
                    </div>
                    <div class="text-center mt-5">
                            <Button 
                                :disabled="LoaderInformacion" 
                                :variant="SinInformacion == 'sin_registros' ? 'primary':'secondary'" 
                                @click="SinInformacion == 'sin_registros' ? router.get('/configuraciones/reportes/crear') : LimpiarFiltrosBusqueda()" 
                                class="cursor-pointer"
                            >
                            
                                <Plus v-if="SinInformacion  == 'sin_registros'" />
                                <Settings2 v-else-if="SinInformacion  == 'sin_registros_filtros'" />                            
                                <span>{{SinInformacion  == 'sin_registros' ?  'Nueva configuración':'Limpiar filtros'}}</span>
                            </Button>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>