<script>
    const api = "/configuraciones/reportes";

    import {ref,computed, onMounted, provide}  from 'vue';
    import 'vue-virtual-scroller/dist/vue-virtual-scroller.css'
    import { RecycleScroller } from 'vue-virtual-scroller'
    import { Head,router, usePage} from '@inertiajs/vue3';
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
            rid:String,
            lista_conexiones:{
                type:Array,
                default:{}
            },
            reporte:Object,
            parametros_reporte:Object,
            usuarios_seleccionados:Object,
        },
        setup(props){
            const page = usePage();
            const plantillas = ref([]);
            const CatalogoUsuarios = ref([]);
            const PestaniaPrincipal = ()=>{
                VistaPestania.value = 0;
            }
            const PestaniaAlcance = async()=>{
                await axios.get("/api/catalogos/usuarios").then((response)=>{
                    CatalogoUsuarios.value = response.data??[];
                }).catch((error)=>{
                    CatalogoUsuarios.value = [];
                });
                VistaPestania.value = 2;
            }
            const PestaniaParametros = ()=>{
                VistaPestania.value = 3;
            }

            const PestaniaFormato = async ()=>{
                await axios.get("/api/catalogos/plantillas").then((response)=>{
                    plantillas.value = response.data??[];
                    console.log("ue traes en plantillas", plantillas.value)
                }).catch((error)=>{
                    plantillas.value = [];
                });
                VistaPestania.value=1;
            }
            const SiguientePestania = (valor)=>{
               var aux = valor+1;
                if(valor   != PestaniasDisponibles.value.length  - 1){                    
                    return AccionPestania(aux);                
                    
                }else{
                    return GuardarConfiguracion();
                }
                
            }
            const AnteriorPestania = ()=>{
                VistaPestania.value  = VistaPestania.value > 0 ? VistaPestania.value-1 :0;
            }

            const AccionPestania = async (valor)=>{
                console.log("Que traes en valor accion",valor);
                switch (valor) {
                    
                    case 0:
                        PestaniaPrincipal();
                        break;
                    case 1:
                        await PestaniaFormato();
                        break;
                    case 2:
                        PestaniaAlcance();
                        break;
                    case 3:
                        PestaniaParametros();
                        break;
                }

                
            };

            const ConfiguracionReporte = ref({
                NombreReporte: props.reporte.nombre_reporte,
                ColeccionPrincipalReporte: props.reporte.coleccion_principal,
                TipoConexionReporte: props.reporte.TipoConexionReporte,
                ConexionReporte: props.reporte.ConexionReporte,
                ConsultaReporte: props.reporte.consulta_sql,
                PlantillaReporte: props.reporte.id_plantilla,
                RenglonInicioReporte: props.reporte.renglon_inicio,
                ImprimirColumnasReporte: props.reporte.pintar_encabezado > 0 ? true :false,
                AlcanceReporte: props.reporte.alcance,
                UsuariosConPermisoReporte: props.usuarios_seleccionados,
                ParametrosReporte: props.parametros_reporte,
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
                    title: 'Modificar reporte',
                    href: '/#',
                },
            ]);

           
            const VerificarParametrosenReporte = ()=>{

            }

            const GuardarConfiguracion = ()=>{
                var errorPeticion = false;
                var url = `${api}/${props.rid}/editar`;
                var request_data = {
                    'conexion' : ConfiguracionReporte.value.ConexionReporte,
                    'nombre_reporte' : ConfiguracionReporte.value.NombreReporte,
                    'tipo_conexion' : ConfiguracionReporte.value.TipoConexionReporte,
                    'coleccion_principal' : ConfiguracionReporte.value.ColeccionPrincipalReporte,
                    'consulta' : ConfiguracionReporte.value.ConsultaReporte,
                    'renglon' : ConfiguracionReporte.value.RenglonInicioReporte,
                    'alcance' : ConfiguracionReporte.value.AlcanceReporte,
                    'titulo' : ConfiguracionReporte.value.NombreReporte,
                    'archivo' : ConfiguracionReporte.value.ArchivoPlantillaReporte,
                    'plantilla_existente_id': ConfiguracionReporte.value.PlantillaReporte,
                    'p_usuarios': ConfiguracionReporte.value.UsuariosConPermisoReporte,
                    'titulos_columnas': ConfiguracionReporte.value.ImprimirColumnasReporte,
                    'parametros_adicionales':ConfiguracionReporte.value.ParametrosReporte
                }
                axios.put(url,request_data).then( (response)=>{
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
                plantillas,
                breadcrumbs,
                searchQuery,
                ListaParametros,
                VistaPestania,
                PestaniasDisponibles,
                InfoBasicaRef,
                CatalogoUsuarios,
                AccionPestania,
                AnteriorPestania,
                SiguientePestania

            }
        }
    }
</script>

<template>
    <Head title="Actualizar reporte" />
   
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-6">
            <div class="relative min-h-[100vh] flex-1 md:min-h-min">
                <!-- Header Section -->
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-primary">Modificar Reporte - {{reporte.nombre_reporte}}</h1>
                            <p class="text-sm text-muted-foreground mt-1">Configure los detalles y permisos del reporte</p>
                        </div>
                    </div>
                </div>
                {{ usuarios_seleccionados }}
                <!-- Tabs Navigation -->
                <Tabs v-model="VistaPestania" class="w-full mb-5">
                    <TabsList class="flex h-16 bg-muted rounded-xl shadow-sm p-1 gap-2">
                        <TabsTrigger 
                            v-for="pestania in PestaniasDisponibles" 
                            :key="pestania.valor" 
                            :value="pestania.valor" 
                            @click="AccionPestania(pestania.valor)"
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
                                <AlcanceReporte :usuarios="CatalogoUsuarios" />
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
                        <Button @click="SiguientePestania(VistaPestania)">{{VistaPestania != PestaniasDisponibles.length - 1 ? 'Siguiente' : 'Guardar'}}</Button>
                      
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

