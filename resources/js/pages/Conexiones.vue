<script>
    import {ref,computed, onMounted}  from 'vue';
    import { Head, router } from '@inertiajs/vue3';
    import InformacionConexion from '@/components/conexiones/InformacionConexion.vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import { Button } from '@/components/ui/button';
    import { Badge } from '@/components/ui/badge'
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label'
    import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from '@/components/ui/accordion'
    import { Link } from '@inertiajs/vue3';
    import { PlugZap, Plus, Settings2,Eye,Pencil,Database,Search,Filter,Check,RotateCw,ChevronLeft,ChevronRight,ChevronUp,ChevronDown,ChevronsUpDown}  from 'lucide-vue-next';
    
    //Componentes UI
    import { Checkbox } from '@/components/ui/checkbox';
    import {
        Pagination,
        PaginationContent,
        PaginationEllipsis,
        PaginationItem,
        PaginationNext,
        PaginationPrevious,
    } from '@/components/ui/pagination';
    import {
        Table,
        TableBody,
        TableCaption,
        TableCell,
        TableHead,
        TableHeader,
        TableRow,
    } from "@/components/ui/table"
    import {
        Select,
        SelectContent,
        SelectGroup,
        SelectItem,
        SelectLabel,
        SelectTrigger,
        SelectValue,
    } from '@/components/ui/select';
    import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
    } from '@/components/ui/dropdown-menu'

    export default{
        components:{
            router,
            InformacionConexion,
            Link,
            AppLayout,
            Head,
            Button,
            Input,
            Table,
            TableBody,
            TableCaption,
            TableCell,
            TableHead,
            TableHeader,
            TableRow,
            Select,
            SelectContent,
            SelectGroup,
            SelectItem,
            SelectLabel,
            SelectTrigger,
            SelectValue,
            DropdownMenu,
            DropdownMenuContent,
            DropdownMenuItem,
            DropdownMenuLabel,
            DropdownMenuSeparator,
            DropdownMenuTrigger,
            Checkbox,
            Label,
            Badge,
            Pagination,
            PaginationContent,
            PaginationEllipsis,
            PaginationItem,
            PaginationNext,
            PaginationPrevious,
            Accordion, AccordionContent, AccordionItem, AccordionTrigger,
            Pencil,
            Search,
            Database,
            PlugZap,
            Plus,
            Settings2,
            Eye,
            Filter,
            Check,
            RotateCw,
            ChevronLeft,
            ChevronRight,
            ChevronUp,
            ChevronDown,
            ChevronsUpDown
        },
        setup(){
           
            const breadcrumbs = ref([
                {
                    title: 'Conexiones BD',
                    href: '/dashboard',
                },
            ]);


            const debounce = (func,delay)=>{
				let timeout;
				return function (...args){
					clearTimeout(timeout);
					timeout = setTimeout(()=>{
						func.apply(this,args);
					},delay);
				};
			}


            //Constantes ui
            const ColumnasdeTabla = ref([
                { valor: 'nombre_conexion', etiqueta: 'Nombre de conexión' },
                { valor: 'tipo_conexion', etiqueta: 'Tipo de conexión' },
                { valor: 'host_conexion', etiqueta: 'Host' },
                { valor: 'bd_conexion', etiqueta: 'Base de datos' },
                { valor: 'creada_por', etiqueta: 'Creada por' }
            ]);
            const CatTipoConexiones = ref([
                {value:1,etiqueta:"Mysql"},
                {value:2,etiqueta:"Oracle"},
            ])



            // Variables de conexiones
            const LoaderConexiones = ref(false);
            const CampoBusquedaFiltros = ref();
            const PaginaInformacion = ref(1);
            const FiltrosContent = ref(false);
            const ordenarPor = ref(null);
            const orden = ref(null);
            const TipoConexionFiltro = ref([])
            const ListadeConexiones = ref([]);
            const TotalConexiones = ref(0);
            const TotalConexionesPagina = ref(0);
            const FiltrosAplicados = ref(false);
            const FiltroBusquedaAplicado = ref(false);
            const ColumnasdeTablaVista = ref([]);
            // Attr computed
            const SinInformacion = computed(()=>{
                if(ListadeConexiones.value.length <1 && (FiltrosAplicados.value || FiltroBusquedaAplicado.value)){
                    return "sin_registros_filtros";
                }
                return "sin_registros";
            });
            
            const FiltroTipoConexionAplicado = computed(()=>{
                return TipoConexionFiltro.value.length >0;
            });

            const handleChange = (valor) => {
                const index = TipoConexionFiltro.value.indexOf(valor);
                if (index === -1) {
                    TipoConexionFiltro.value.push(valor);
                } else {
                    TipoConexionFiltro.value.splice(index, 1);
                }
            }

            const AplicarFiltrosBusqueda = async()=>{
                FiltrosContent.value=false;
                FiltrosAplicados.value=true;
                ListadeConexiones.value=[];
                PaginaInformacion.value=1;
                await ObtenerInformacion();
                console.log("Aqui se ejecutan los filtros")
            }
            const LimpiarFiltrosBusqueda = async()=>{
                PaginaInformacion.value=1;
                FiltrosContent.value=false;
                FiltrosAplicados.value=false;
                FiltroBusquedaAplicado.value=false;
                TipoConexionFiltro.value = [];
                CampoBusquedaFiltros.value = null;
                await ObtenerInformacion();
                console.log("Aqui se limpian los filtros")
            }


            const RecargarInformacion = async()=>{
                await ObtenerInformacionPorPagina();
            }

            const  ObtenerInformacionPorPagina = async()=>{
                await ObtenerInformacion();
            }

            const ObtenerInformacion = async()=>{
                LoaderConexiones.value=true;
                await axios.get("/tabla",{
                    params:{
                        pagina: PaginaInformacion.value,
                        busqueda: CampoBusquedaFiltros.value,
                        tipo_conexion:TipoConexionFiltro.value,
                        ordenarPor: ordenarPor.value,
                        orden: orden.value
                    }
                }).then((response)=>{
                    ListadeConexiones.value = response.data.conexion.data ?? [];
                    TotalConexiones.value = response.data.conexion.total;
                    TotalConexionesPagina.value = response.data.conexion.to;
                }).catch((error)=>{
                    console.log(error);
                }).finally(()=>{
                    LoaderConexiones.value=false;
                });
            }
            const PeticionObtenerConexiones = debounce(ObtenerInformacion,355);
           
            const SetOrdenInformacion = async (columna) => {
                ordenarPor.value = columna;
				if(!orden.value){orden.value = 'asc';}else if(orden.value =='asc'){orden.value  = "desc";}else{orden.value =null;ordenarPor.value=null;}
				
                await ObtenerInformacion();
            };
           
            //OnMounted- Get All connections
            
            onMounted(async()=>{
                ColumnasdeTablaVista.value = [
                'nombre_conexion',
                'tipo_conexion',
                'host_conexion',
                'bd_conexion', 
                'creada_por',
                ];
                FiltrosAplicados.value=false;
                FiltroBusquedaAplicado.value=false;
               
                await ObtenerInformacion();
            })

            const agregarConexion = async () => {
                await router.visit('/conexiones/agregar');
            };

            return{
                breadcrumbs,
                SinInformacion,
                PaginaInformacion,
                TotalConexionesPagina,
                ColumnasdeTabla,
                CatTipoConexiones,
                FiltroBusquedaAplicado,
                FiltroTipoConexionAplicado,
                ColumnasdeTablaVista,
                ListadeConexiones,
                LoaderConexiones,
                TotalConexiones,
                FiltrosContent,
                TipoConexionFiltro,
                AplicarFiltrosBusqueda,
                ordenarPor,
                orden,
                FiltrosAplicados,
                LimpiarFiltrosBusqueda,
                ObtenerInformacionPorPagina,
                RecargarInformacion,
                CampoBusquedaFiltros,
                handleChange,
                PeticionObtenerConexiones,
                agregarConexion,
                router,
                SetOrdenInformacion
            }
        }
    }
</script>

<template>
    <Head title="Conexiones BD" />

    <AppLayout :breadcrumbs="breadcrumbs">
       
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-8">
            
            <div class="relative min-h-[100vh] flex-1  md:min-h-min">
              <div class="row-span-full ">
                <div class="grid md:grid-cols-3 sm:grid-cols-1 gap-4 ">
                  <div class="md:col-span-2 lg:col-span-2 sm:col-span-1 items-center-safe ">
                    <div class="text-2xl font-bold ">Conexiones BD</div>
                    <div class="text-balance text-muted-foreground">Listado de conexiones a bases de datos para reportes, con título, autor, fecha, tipo y servidor.</div>
                  </div>
                  <div class="grid grid-flow-col sm:justify-items-start md:justify-items-end items-center-safe">
                    <Link href="/conexiones/agregar" >
                        <Button class="cursor-pointer">Agregar</Button>
                    </Link>
                    
                  </div>
                </div>
              </div>
              <div class="row-span-full gap-4 mt-10">
                <div class="grid grid-cols-2">
                    
                  <div class="relative w-full max-w-sm items-center">
                    <div class="relative w-full max-w-sm items-center">
                        <Input v-model="CampoBusquedaFiltros" @input="FiltroBusquedaAplicado=true;PaginaInformacion=1;PeticionObtenerConexiones();" id="search" type="text" placeholder="Buscar por usuario, nombre conexion, servidor o IP" class="pl-10" />
                        <span class="absolute start-0 inset-y-0 flex items-center justify-center px-2">
                        <Search class="size-4 text-muted-foreground" />
                        </span>
                    </div>
                  </div>
                  <div class="grid grid-flow-col justify-items-end">
                    <div class="grid grid-cols-2 ">
                        <div class="text-end mx-2">
                            <DropdownMenu v-model:open="FiltrosContent" >
                                <DropdownMenuTrigger>
                                    <Button  size="icon" class="w-10 h-10 relative p-1 cursor-pointer rounded-full inline-flex items-center relative p-2" variant="ghost">
                                        <span class="absolute h-2 w-2 rounded-full bg-red-500 pl-1 top-1 ml-6" v-if="FiltrosAplicados" />
                                        <Settings2 />
                                    </Button>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent class="w-[250px]">
                                <DropdownMenuLabel class="font-bold">Filtros</DropdownMenuLabel>
                                    <div class="w-full px-2">
                                        <Accordion type="single" class="w-full" collapsible default-value="item-1">
                                            <AccordionItem value="item-1" key="item-1">
                                                <AccordionTrigger class="cursor-pointer" >
                                                    <span style="font-size: 0.775rem;" class="text-balance text-muted-foreground">
                                                    Tipo de conexión</span>
                                                    <Badge v-if="FiltroTipoConexionAplicado">
                                                        {{ TipoConexionFiltro.length }}
                                                    </Badge>
                                                </AccordionTrigger>
                                                <AccordionContent>
                                                    <div class="flex items-center space-x-2 pb-3 px-2 " v-for="tipo in CatTipoConexiones" >
                                                        <Checkbox :id="`${tipo.value}`"  class="cursor-pointer" :key="tipo.value" :model-value="TipoConexionFiltro.includes(tipo.value)" @update:model-value="handleChange(tipo.value)" />
                                                        <Label :for="`${tipo.value}`" class="cursor-pointer">{{ tipo.etiqueta }}</Label>
                                                    </div>
                                                </AccordionContent>
                                            </AccordionItem>
                                        </Accordion>
                                    </div>
                                    <div class="w-full px-2 pb-4">
                                        <Button class="cursor-pointer" @click="AplicarFiltrosBusqueda">Aplicar</Button>
                                        <Button class="mx-2" variant="ghost" @click="LimpiarFiltrosBusqueda">Reiniciar</Button>
                                    </div>
                                </DropdownMenuContent>
                            </DropdownMenu>
                            
                        </div>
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
              <div class="row-span-full gap-4 mt-5 rounded-lg  border" v-if="ListadeConexiones.length>0">
                <div class="grid grid-cols-1 ">
                    <div>
                       
                        <Table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <TableHeader class="bg-muted sticky top-0 z-10">
                                <TableRow>
                                    <TableHead class="text-center px-2 py-3">#</TableHead>
                                    <TableHead 
                                        v-show="ColumnasdeTablaVista.includes('nombre_conexion')"
                                        class="cursor-pointer px-2 py-3"
                                        @click="SetOrdenInformacion('conexion_nombre')"
                                    >
                                        <div class="flex items-center gap-2">
                                            Nombre de conexión
                                            <ChevronUp v-if="ordenarPor === 'conexion_nombre' && orden === 'asc'" class="h-4 w-4" />
                                            <ChevronDown v-if="ordenarPor === 'conexion_nombre' && orden === 'desc'" class="h-4 w-4" />
                                            <ChevronsUpDown v-if="ordenarPor !== 'conexion_nombre'" class="h-4 w-4" />
                                        </div>
                                    </TableHead>
                                    <TableHead 
                                        v-show="ColumnasdeTablaVista.includes('tipo_conexion')"
                                        class="cursor-pointer px-2 py-3"
                                        @click="SetOrdenInformacion('tipo_conexion_nombre')"
                                    >
                                        <div class="flex items-center gap-2">
                                            Tipo de conexión
                                            <ChevronUp v-if="ordenarPor === 'tipo_conexion_nombre' && orden === 'asc'" class="h-4 w-4" />
                                            <ChevronDown v-if="ordenarPor === 'tipo_conexion_nombre' && orden === 'desc'" class="h-4 w-4" />
                                            <ChevronsUpDown v-if="ordenarPor !== 'tipo_conexion_nombre'" class="h-4 w-4" />
                                        </div>
                                    </TableHead>
                                    <TableHead 
                                        v-show="ColumnasdeTablaVista.includes('host_conexion')"
                                        class="cursor-pointer px-2 py-3"
                                        @click="SetOrdenInformacion('conexion_host')"
                                    >
                                        <div class="flex items-center gap-2">
                                            Host
                                            <ChevronUp v-if="ordenarPor === 'conexion_host' && orden === 'asc'" class="h-4 w-4" />
                                            <ChevronDown v-if="ordenarPor === 'conexion_host' && orden === 'desc'" class="h-4 w-4" />
                                            <ChevronsUpDown v-if="ordenarPor !== 'conexion_host'" class="h-4 w-4" />
                                        </div>
                                    </TableHead>
                                    <TableHead 
                                        v-show="ColumnasdeTablaVista.includes('bd_conexion')"
                                        class="cursor-pointer px-2 py-3"
                                        @click="SetOrdenInformacion('conexion_nombre_db')"
                                    >
                                        <div class="flex items-center gap-2">
                                            Base de datos
                                            <ChevronUp v-if="ordenarPor === 'conexion_nombre_db' && orden === 'asc'" class="h-4 w-4" />
                                            <ChevronDown v-if="ordenarPor === 'conexion_nombre_db' && orden === 'desc'" class="h-4 w-4" />
                                            <ChevronsUpDown v-if="ordenarPor !== 'conexion_nombre_db'" class="h-4 w-4" />
                                        </div>
                                    </TableHead>
                                    <TableHead 
                                        v-show="ColumnasdeTablaVista.includes('creada_por')"
                                        class="cursor-pointer px-2 py-3"
                                        @click="SetOrdenInformacion('perfil_nombre')"
                                    >
                                        <div class="flex items-center gap-2">
                                            Creada por
                                            <ChevronUp v-if="ordenarPor === 'perfil_nombre' && orden === 'asc'" class="h-4 w-4" />
                                            <ChevronDown v-if="ordenarPor === 'perfil_nombre' && orden === 'desc'" class="h-4 w-4" />
                                            <ChevronsUpDown v-if="ordenarPor !== 'perfil_nombre'" class="h-4 w-4" />
                                        </div>
                                    </TableHead>
                                    <TableHead class="px-2 py-3"></TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-for="(conexion,index) in ListadeConexiones" :class="index % 2 === 0 ? 'bg-white dark:bg-gray-900' : 'bg-gray-50 dark:bg-gray-800'"
                                    class="transition-colors hover:bg-primary/10 dark:hover:bg-primary/20 group">
                                    <TableCell class="text-center w-20 px-2 py-2 align-middle">{{ conexion.index }}</TableCell>
                                    <TableCell v-show="ColumnasdeTablaVista.includes('nombre_conexion')" class="px-2 py-2 align-middle max-w-xs">
                                        <span class="font-bold truncate block" :title="conexion.conexion_nombre">{{ conexion.conexion_nombre }}</span>
                                    </TableCell>
                                    <TableCell v-show="ColumnasdeTablaVista.includes('tipo_conexion')" class="px-4 py-2 align-middle max-w-xs">
                                        <Badge  class="cursor-pointer" :title="conexion.tipo_conexion_nombre">
                                            {{ conexion.tipo_conexion_nombre }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell v-show="ColumnasdeTablaVista.includes('host_conexion')" class="px-4 py-2 align-middle max-w-xs">
                                        <span class="truncate block" :title="conexion.conexion_host + ':' + conexion.conexion_puerto">
                                            {{ conexion.conexion_host }}:{{ conexion.conexion_puerto }}
                                        </span>
                                    </TableCell>
                                    <TableCell v-show="ColumnasdeTablaVista.includes('bd_conexion')" class="w-[150px] px-4 py-2 align-middle max-w-xs">
                                        <Badge variant="secondary" class="flex items-center gap-2 truncate" :title="conexion.conexion_nombre_db">
                                            <Database :size="13" />

                                            {{ conexion.conexion_nombre_db }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell v-show="ColumnasdeTablaVista.includes('creada_por')" class="w-[350px] px-4 py-2 align-middle max-w-xs">
                                        <div class="flex flex-col space-y-1">
                                            <span class="font-medium truncate block" :title="conexion.perfil_nombre + ' ' + conexion.perfil_primer_apellido + ' ' + conexion.perfil_segundo_apellido">
                                                {{ conexion.perfil_nombre }} {{ conexion.perfil_primer_apellido }} {{ conexion.perfil_segundo_apellido }}
                                            </span>
                                            <span class="text-sm text-muted-foreground">{{ conexion.fecha_creacion }}</span>
                                        </div>
                                    </TableCell>
                                    <TableCell class="w-[100px] justify-items-center px-2 py-2 align-middle">
                                        <div class="flex items-center gap-2 justify-center">
                                            <InformacionConexion :Conexion="conexion"></InformacionConexion>
                                            <Link :href="`/conexiones/${conexion.id_encrypted}/editar`" class="cursor-pointer">
                                                <Button variant="ghost" size="icon" class="cursor-pointer" :title="'Editar conexión ' + conexion.conexion_nombre">
                                                    <Pencil class="h-4 w-4" />
                                                </Button>
                                            </Link>
                                        </div>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
                    
                </div>
                <div class="grid grid-cols-2 flex justify-start py-4">
                    <div class="flex justify-start w-full">
                        
                        <Pagination v-model:page="PaginaInformacion" @update:page="ObtenerInformacionPorPagina(page)" v-slot="{ page }" :items-per-page="10" :total="TotalConexiones" :sibling-count="1" :default-page="PaginaInformacion"  show-edges>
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
                       <span class="text-end items-center">{{TotalConexionesPagina}} - {{ TotalConexiones }} registros <Button @click="RecargarInformacion" size="icon" variant="ghost"><RotateCw class="size-4 " /></Button></span>
                       
                    </div>
                </div>
              </div>
                <div class="row-span-full gap-4 mt-5 rounded-lg  items-center-safe" v-else>
                    <div class="grid grid-cols-1 items-center-safe">
                        <div class="justify-items-center items-center-safe mt-10">
                            <PlugZap size="45"/>
                        </div>
                        
                    <div class="text-center mt-5">
                        <span class="font-bold">Sin datos para mostrar</span>
                    </div>
                    <div class="text-center text-muted-foreground">
                        <span>{{SinInformacion  == 'sin_registros' ?  'Aún no tienes conexiones. Crea una nueva para empezar.':'No se encontraron coincidencias. Prueba cambiando los filtros o términos de búsqueda.'}}</span>
                    </div>
                    <div class="text-center mt-5">
                            <Button 
                                :disabled="LoaderConexiones" 
                                :variant="SinInformacion == 'sin_registros' ? 'primary':'secondary'" 
                                @click="SinInformacion == 'sin_registros' ? agregarConexion() : LimpiarFiltrosBusqueda()" 
                                class="cursor-pointer"
                            >
                                <Plus v-if="SinInformacion  == 'sin_registros'" />
                                <Settings2 v-else-if="SinInformacion  == 'sin_registros_filtros'" />                            
                                <span>{{SinInformacion  == 'sin_registros' ?  'Nueva conexión':'Limpiar filtros'}}</span>
                            </Button>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>