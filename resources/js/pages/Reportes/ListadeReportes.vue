<script setup>
    import { ref,onMounted, watch,useTemplateRef, computed } from 'vue';
    import { Cable,FileCog,Settings2,Search,Calendar,Database,Download,Info } from 'lucide-vue-next';
    import AppLayout from '@/layouts/AppLayout.vue';
    import { Button } from '@/components/ui/button';
    import { Badge } from '@/components/ui/badge'
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
    import { router,Head } from '@inertiajs/vue3';
    import { Progress } from '@/components/ui/progress'
    import {
        Select,
        SelectContent,
        SelectGroup,
        SelectItem,
        SelectLabel,
        SelectTrigger,
        SelectValue,
    } from '@/components/ui/select'
    import {
        Drawer,
        DrawerClose,
        DrawerContent,
        DrawerDescription,
        DrawerFooter,
        DrawerHeader,
        DrawerTitle,
        DrawerTrigger,
    } from '@/components/ui/drawer'
    import {
        Table,
        TableBody,
        TableCaption,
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
    const props = defineProps({
        reportes: Object,
       
    });


    

    const debounce = (func,delay)=>{
        let timeout;
        return function (...args){
            clearTimeout(timeout);
            timeout = setTimeout(()=>{
                func.apply(this,args);
            },delay);
        };
    }

    const breadcrumbs = [
        {
            title: 'Reportes internos',
            href: '/reportes/internos',
        },
    ]
    const PaginaInformacion = ref(1);
    const IdReporte = ref(null);
    const FormGenerarExcel = ref(false);   
    const ParametrosReporte = ref({}); 
    const CampoBusquedaFiltros = ref(null);  
    const LoaderParametros = ref(false);
    const ParametrosRequest = ref({});
    const OpcionesSelect = ref({});
        
    onMounted(()=>{
        PaginaInformacion.value = props.reportes.current_page;
        CampoBusquedaFiltros.value= props.busqueda ?? null;
        var elemento = document.getElementById("search");
        
        if (CampoBusquedaFiltros.value !== null) {
            elemento.focus();
        }
    })
    
    const setValorParametroInput = (event, parametroId) => {
        // Validar que el evento y el parámetro existan
        if (!event?.target || !parametroId) {
            console.warn('setValorParametroInput: Parámetros inválidos', { event, parametroId });
            return;
        }

        const valorLimpio = event.target.value || '';
        const claveParametro = `${parametroId}`;

        if (valorLimpio.trim().length > 0) {
            ParametrosRequest.value[claveParametro] = valorLimpio;
        } else {
            // Usar delete de manera más segura
            if (claveParametro in ParametrosRequest.value) {
                delete ParametrosRequest.value[claveParametro];
            }
        }
    }

    const ObtenerInformacionPorPagina = () => {
        const params = {
            page: PaginaInformacion.value
        };
        if (CampoBusquedaFiltros.value && CampoBusquedaFiltros.value.length > 0) {
            params.busqueda = CampoBusquedaFiltros.value;
        }
        router.visit('/configuraciones/reportes', {
            method: 'get',
            data: params,
            preserveState: true,
            replace: true
        });
    }


    const OpenFormGenerarReporte = (parametros,reporte)=>{
        IdReporte.value=null;
        FormGenerarExcel.value=true;
        ParametrosReporte.value=parametros;
        ParametrosRequest.value={};
        IdReporte.value=reporte;
    }

    const CargarInformacionParametro = async (parametro) => {
        if (!OpcionesSelect.value[parametro.pid]) {
            try {
                LoaderParametros.value = true;
                const response = await axios.get(`/reportes/parametro/${parametro.pid}`);
                OpcionesSelect.value[parametro.pid] = response.data;
                LoaderParametros.value = false;
            } catch (e) {
                OpcionesSelect.value[parametro.pid] = [];
            }
        }
    };
    const LimpiarValoresdeParametros = ()=>{
        OpcionesSelect.value = {};
        ParametrosRequest.value = {};
    }
    const GenerarReporte = ()=>{
        console.log(ParametrosRequest.value)
        let parametros = {
            parametros:ParametrosRequest.value,
            reporte:IdReporte.value
        };
       axios.get("/reportes/obtener-informacion",{params:parametros}).then((item)=>console.log('ok'));
    }

    const PeticionObtenerConexiones = debounce(ObtenerInformacionPorPagina,355);

</script>
<template>
    <Head title="Reportes internos" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-8">
            
            <div class="relative min-h-[100vh] flex-1  md:min-h-min">
              <div class="row-span-full ">
                <div class="grid grid-cols-1 gap-4 ">
                  <div class="md:col-span-2 lg:col-span-2 sm:col-span-12 items-center-safe">
                    <div class="text-2xl font-bold ">Reportes internos</div>
                    <div class="text-balance text-muted-foreground">Listado de reportes disponibles para su generación, consulta y descarga.</div>
                  </div>
                </div>
              </div>
              <div class="row-span-full gap-4 mt-8">
                <!-- Search and Filters Section -->
                <div class="flex flex-col sm:flex-row gap-4 items-center justify-between">
                  <div class="relative w-full max-w-sm">
                    <Input
                      v-model="CampoBusquedaFiltros"
                      id="search"
                      type="text"
                      placeholder="Buscar reportes..."
                      @input="PaginaInformacion=1;PeticionObtenerConexiones();"
                      class="pl-10"
                    />
                    <Search class="absolute left-3 top-1/2 transform -translate-y-1/2 size-4 text-muted-foreground" />
                  </div>
                  <div class="flex items-center gap-2">
                    <Button variant="outline" size="sm" disabled>
                      <Settings2 class="size-4 mr-2" />
                      Filtros
                    </Button>
                    <Badge variant="secondary" class="text-xs">
                      {{ reportes?.data?.length || 0 }} reportes
                    </Badge>
                  </div>
                </div>

                <!-- Reports Table -->
                <div class="mt-6 border rounded-lg overflow-hidden">
                  <Table>
                    <TableHeader>
                      <TableRow class="bg-muted/50">
                        <TableHead class="w-16 text-center">ID</TableHead>
                        <TableHead class="min-w-[200px]">Reporte</TableHead>
                        <TableHead class="w-24 text-center">Tipo</TableHead>
                        <TableHead class="w-32 text-center">Parámetros</TableHead>
                        <TableHead class="w-32 text-center">Fecha</TableHead>
                        <TableHead class="w-24 text-center">Acciones</TableHead>
                      </TableRow>
                    </TableHeader>
                    <TableBody>
                      <TableRow v-for="(reporte, index) in reportes?.data || reportes" :key="reporte.id" 
                               class="group hover:bg-muted/30 transition-colors">
                        <TableCell class="text-center font-medium">
                          <div class="flex items-center justify-center">
                            <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center">
                              <span class="text-xs font-semibold text-primary">{{ reporte.id }}</span>
                            </div>
                          </div>
                        </TableCell>
                        <TableCell>
                          <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                              <FileCog class="size-5 text-primary" />
                            </div>
                            <div class="flex-1 min-w-0">
                              <div class="font-semibold text-foreground group-hover:text-primary transition-colors truncate">
                                {{ reporte.nombre }}
                              </div>
                              <div class="text-sm text-muted-foreground">
                                {{ reporte.descripcion || 'Sin descripción' }}
                              </div>
                            </div>
                          </div>
                        </TableCell>
                        <TableCell class="text-center">
                          <Badge variant="outline" class="text-xs">
                            <Database class="size-3 mr-1" />
                            {{ reporte.etiqueta || 'SQL' }}
                          </Badge>
                        </TableCell>
                        <TableCell class="text-center">
                          <div class="flex items-center justify-center gap-1">
                            <Info class="size-4 text-muted-foreground" />
                            <span class="text-sm font-medium">{{ reporte.parametros?.length || 0 }}</span>
                          </div>
                        </TableCell>
                        <TableCell class="text-center">
                          <div class="flex items-center justify-center gap-1 text-sm text-muted-foreground">
                            <Calendar class="size-4" />
                            <span>{{ reporte.creado_fecha }}</span>
                          </div>
                        </TableCell>
                        <TableCell class="text-center">
                          <Button 
                            @click="OpenFormGenerarReporte(reporte.parametros,reporte.id)"
                            size="sm"
                            class="group-hover:bg-primary group-hover:text-primary-foreground transition-colors"
                            variant="outline"
                          >
                            <Download class="size-4 mr-2" />
                            Generar
                          </Button>
                        </TableCell>
                      </TableRow>
                    </TableBody>
                  </Table>
                </div>

                <!-- Empty State -->
                <div v-if="(!reportes?.data || reportes?.data?.length === 0) && (!reportes || reportes?.length === 0)" class="text-center py-12">
                  <div class="mx-auto w-24 h-24 bg-muted rounded-full flex items-center justify-center mb-4">
                    <FileCog class="size-8 text-muted-foreground" />
                  </div>
                  <h3 class="text-lg font-semibold text-foreground mb-2">No hay reportes disponibles</h3>
                  <p class="text-muted-foreground">No se encontraron reportes que coincidan con tu búsqueda.</p>
                </div>
              </div>
            </div>
        </div>
       
        <Drawer v-model:open="FormGenerarExcel">
            <DrawerContent class="flex flex-col items-center justify-center w-full max-w-full ">
                <DrawerHeader class="w-full max-w-lg mx-auto">
                    <DrawerTitle>Generar reporte</DrawerTitle>
                    <DrawerDescription>Ingresa los parámetros necesarios para generar y descargar el reporte.</DrawerDescription>
                </DrawerHeader>
                <div class="w-full max-w-lg mx-auto px-4 py-2 space-y-4 max-h-[300px] overflow-auto">
                   
                    <div v-for="(parametro,index) in ParametrosReporte">
                        <Label>{{ parametro.etiqueta || 'Parámetro' }} *</Label> 
                        <Input v-if="parametro.lista==0" class="mt-1 w-full" :id="`${parametro.pid}`" @input="valor =>{setValorParametroInput(valor,parametro.pid)} " v-model="ParametrosRequest[`${parametro.pid}`]" />
                        <Select v-else 
                            multiple
                            :disabled="LoaderParametros"
                            v-model="ParametrosRequest[`${parametro.pid}`]"
                            @update:open="open => { if(open) CargarInformacionParametro(parametro) }"
                        >                          
                            <SelectTrigger  class="w-full">
                                <SelectValue placeholder="Selecciona una opción" />
                            </SelectTrigger>
                            <SelectContent  side="top">
                                <SelectGroup>
                                    <SelectItem
                                      v-for="item in (OpcionesSelect[parametro.pid] || [])"
                                      :key="item.id"
                                      :value="item[0]"
                                    >
                                      {{ item[1] ?? item[0]}}
                                      
                                    </SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                    </div>
                    <Progress indeterminate v-if="LoaderParametros" />
                </div>
                <DrawerFooter class="w-full max-w-lg mx-auto flex flex-row gap-2 justify-center">
                    <Button class="w-50" @click="GenerarReporte" :disabled="Object.keys(ParametrosRequest).length != ParametrosReporte.length || LoaderParametros">
                        <Download class="size-4 mr-2" />
                        Generar Reporte
                    </Button>
                    <DrawerClose>
                    <Button variant="outline" class="w-50" @click="LimpiarValoresdeParametros()">
                        Cancelar
                    </Button>
                    </DrawerClose>
                </DrawerFooter>
            </DrawerContent>
        </Drawer>
    </AppLayout>
</template>