<script>
    const api = "/configuraciones/reportes/crear";

    import {ref,computed, onMounted, provide}  from 'vue';
    import 'vue-virtual-scroller/dist/vue-virtual-scroller.css'
    import { RecycleScroller } from 'vue-virtual-scroller'
    import { Head,router } from '@inertiajs/vue3';
    import InfoBasica from '@/components/configuraciones/reportes/InfoBasica.vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import { Link } from '@inertiajs/vue3';
    import { Label } from '@/components/ui/label';
    import { Textarea } from '@/components/ui/textarea';
    import { Button } from '@/components/ui/button'
    import { Checkbox } from '@/components/ui/checkbox'
    import { ScrollArea } from '@/components/ui/scroll-area'
    import { Separator } from '@/components/ui/separator';
    import { toast } from 'vue-sonner';


    import {
        Stepper,
        StepperItem,
        StepperIndicator,
        StepperTitle,
        StepperDescription,
        StepperSeparator,
        StepperTrigger
    } from '@/components/ui/stepper'
    import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs'
    import {
        Select,
        SelectContent,
        SelectGroup,
        SelectItem,
        SelectLabel,
        SelectTrigger,
        SelectValue,
    } from '@/components/ui/select';
    import { Input } from '@/components/ui/input'
    import { Minus, Plus, Search, SearchCheck, SearchCheckIcon, SearchCode, SearchCodeIcon, X, Settings, FileText, Users, SlidersHorizontal } from 'lucide-vue-next';
    
import FormatoReporte from '@/components/configuraciones/reportes/FormatoReporte.vue';
import AlcanceReporte from '@/components/configuraciones/reportes/AlcanceReporte.vue';
import ParametrosReporte from '@/components/configuraciones/reportes/ParametrosReporte.vue';
    export default{
        components:{
            InfoBasica,
            FormatoReporte,
            AlcanceReporte,
            ParametrosReporte,
            RecycleScroller,
            Checkbox,
            Button,
            Label,
            Input,
            Textarea,
            Link,
            AppLayout,
            Head,
            Stepper,
            StepperItem,
            StepperIndicator,
            StepperTitle,
            StepperDescription,
            StepperSeparator,
            StepperTrigger,
            Select,
            SelectContent,
            SelectGroup,
            SelectItem,
            SelectLabel,
            SelectTrigger,
            SelectValue,
            Tabs, TabsContent, TabsList, TabsTrigger,
            Plus,
            ScrollArea,
            Separator,
            Search,
            Minus,
            
        },
        props:{
            lista_conexiones:{
                type:Array,
                default:{}
            },
            usuarios: {
                type: Array,
                default: () => []
            },
            plantillas: {
                type: Array,
                default: () => []
            }
        },
        setup(props){

            const SiguientePestania = ()=>{
                VistaPestania.value  = VistaPestania.value+1;
            }
            const AnteriorPestania = ()=>{
                VistaPestania.value  = VistaPestania.value > 0 ? VistaPestania.value-1 :0;
            }

            const AccionPestania = ()=>{
                if(VistaPestania.value != PestaniasDisponibles.value.length - 1){
                    return SiguientePestania();
                }else{
                    return GuardarConfiguracion();
                }
                
            };

            const ConfiguracionReporte = ref({
                NombreReporte: null,
                ColeccionPrincipalReporte: null,
                TipoConexionReporte: null,
                ConexionReporte: null,
                ConsultaReporte: null,
                PlantillaReporte: null,
                RenglonInicioReporte: 1,
                ImprimirColumnasReporte: null,
                AlcanceReporte: 0,
                UsuariosConPermisoReporte: [],
                ParametrosReporte: [],
            })
            const ListaParametros = ref([]);
            const InfoBasicaRef = ref(null);
            const VistaPestania = ref(0);
            const PestaniasDisponibles = ref([
                { valor: 0, label: "Configuración principal", icono: Settings },
                { valor: 1, label: "Formato", icono: FileText },
                { valor: 2, label: "Alcance", icono: Users },
                { valor: 3, label: "Parámetros", icono: SlidersHorizontal }
            ])
            const UsuariosSeleccionados = ref([])
            const searchQuery = ref('')
            const breadcrumbs = ref([
                {
                    title: 'Configuraciones-Reporte',
                    href: '/configuraciones/reportes',
                },
                {
                    title: 'Nuevo reporte',
                    href: '/#',
                },
            ]);

           
            const VerificarParametrosenReporte = ()=>{

            }

            const GuardarConfiguracion = ()=>{
                var errorPeticion = false;
                var request_data = {
                    'conexion' : ConfiguracionReporte.value.ConexionReporte,
                    'tipo_conexion' : ConfiguracionReporte.value.TipoConexionReporte,
                    'coleccion_principal' : ConfiguracionReporte.value.ColeccionPrincipalReporte,
                    'consulta' : ConfiguracionReporte.value.ConsultaReporte,
                    'renglon' : ConfiguracionReporte.value.RenglonInicioReporte,
                    'alcance' : ConfiguracionReporte.value.AlcanceReporte,
                    'titulo' : ConfiguracionReporte.value.NombreReporte,
                    'archivo' : ConfiguracionReporte.value.ArchivoPlantillaReporte,
                    'plantilla_existente_id': ConfiguracionReporte.value.PlantillaReporte,
                    'p_usuarios': ConfiguracionReporte.value.UsuariosConPermisoReporte,
                    'parametros_adicionales':ConfiguracionReporte.value.ParametrosReporte
                }
                axios.post(api,request_data).then( (response)=>{
                    console.log("Ok")
                    
                   toast('¡Listo!',{
                        description: response.data ?? 'Se ha guardado la configuración del reporte de forma correcta',
                    })
                    
                }).catch((error)=>{
                    errorPeticion = true;
                    console.log("error",error)
                    toast('¡Error!',{
                        description: error.response?.data?.message || 'Ocurrió un error al guardar la configuración. Por favor, revise todos los campos e inténtelo de nuevo.',
                    })
                }).finally(()=>{
                    console.log("termino")
                    if(!errorPeticion){
                        setTimeout(() => {
                            router.get('/configuraciones/reportes')
                        }, 650);
                    }
                });
            }
            

            provide('ConfiguracionReporte',ConfiguracionReporte)
            return{
                breadcrumbs,
                searchQuery,
                ListaParametros,
                VistaPestania,
                PestaniasDisponibles,
                InfoBasicaRef,
                AccionPestania,
                AnteriorPestania
            }
        }
    }
</script>

<template>
    <Head title="Crear reporte" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-6">
            <div class="relative min-h-[100vh] flex-1 md:min-h-min">
                <!-- Header Section -->
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-primary">Configurar Nuevo Reporte</h1>
                            <p class="text-sm text-muted-foreground mt-1">Configure los detalles y permisos del reporte</p>
                        </div>
                    </div>
                </div>
                <!-- Tabs Navigation -->
                <Tabs v-model="VistaPestania" class="w-full mb-5">
                    <TabsList class="flex h-16 bg-muted rounded-xl shadow-sm p-1 gap-2">
                        <TabsTrigger 
                            v-for="pestania in PestaniasDisponibles" 
                            :key="pestania.valor" 
                            :value="pestania.valor" 
                            class="flex flex-col items-center flex-1 py-2 rounded-lg transition-all duration-200"
                        >
                            <component :is="pestania.icono" class="w-4 h-4 mb-1" />
                            <span class="text-sm font-medium">{{ pestania.label }}</span>
                        </TabsTrigger>
                    </TabsList>
                    <div class="mt-6 rounded-lg border  p-6 shadow">
                        <TabsContent v-for="pestania in PestaniasDisponibles" :key="pestania.valor" :value="pestania.valor" class="mt-0">
                            <div v-if="VistaPestania === 0">
                                <InfoBasica :lista_conexiones="lista_conexiones" ref="InfoBasicaRef" />
                            </div>
                            <div v-if="VistaPestania === 1">
                                <FormatoReporte :plantillas="plantillas" />
                                
                            </div>
                            <div v-if="VistaPestania === 2">
                                <AlcanceReporte :usuarios="usuarios" />
                            </div>
                            <div v-if="pestania.valor === 3">
                                <ParametrosReporte></ParametrosReporte>
                            </div>
                        </TabsContent>
                    </div>
                   
                </Tabs>

                <!-- Stepper Controls -->
                <div class="grid grid-cols-2 gap-6 mt-8">
                    <div>
                        <Button @click="AnteriorPestania" variant="outline"  :disabled="VistaPestania === 0">Anterior</Button>
                    </div>
                    <div class="flex justify-end">
                        <Button @click="AccionPestania">{{VistaPestania != PestaniasDisponibles.length - 1 ? 'Siguiente' : 'Guardar'}}</Button>
                      
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

