<script setup>
    const api_agregar = "/configuraciones/plantillas-reportes/nueva";
    import { ref,inject } from 'vue';
    import { Label } from '@/components/ui/label';
    import { toast } from 'vue-sonner';
    import { router } from '@inertiajs/vue3';
    import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert'
    import { Plus,AlertCircle, FileText } from 'lucide-vue-next';
    import Button from '@/components/ui/button/Button.vue';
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
    AlertDialog,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
    AlertDialogCancel,
    AlertDialogAction
    } from '@/components/ui/alert-dialog'
    import { Input } from '@/components/ui/input';
    import { Checkbox } from '@/components/ui/checkbox';
    defineProps({
        plantillas:{
            type:Array,
            default:[]
        }
    })
    const ConfiguracionReporte = inject('ConfiguracionReporte');
    const FormAddTemplate = ref(false);
    const PlantillaNombreArchivo = ref(null);
    const PlantillaArchivo = ref(null);
    const RespuestaPeticionAgregarPlantilla = ref(false);
    const MensajePeticionAgregarPlantilla = ref(false);
    const ShowFormAddTemplate = ()=>{
        FormAddTemplate.value=true;
    }
   
    const CerrarFormulario = ()=>{
        console.log("Cerrar formulario")
        PlantillaNombreArchivo.value=null;
        PlantillaArchivo.value=null;
        FormAddTemplate.value=false;
    }

    


    const AgregarPlantilla = ()=>{
        var request_data = {
            nombre_archivo: PlantillaNombreArchivo.value,
            archivo:PlantillaArchivo.value
        }

        console.log(PlantillaArchivo.value)
        axios.post(api_agregar,request_data,{
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(async (response)=>{
            console.log("ok");
            await CerrarFormulario();  
            await router.reload({only:['plantillas']})
            var mensaje_response = response.data.message;
            toast("Nueva plantilla registrada", {
                description: mensaje_response,
                action: {
                    label: 'Aceptar',
                    onClick: () => console.log('Undo'),
                },
            });
        }).catch((error)=>{
            console.log(error)
            MensajePeticionAgregarPlantilla.value = error.response? error.response.data.message:'Ha ocurrido un error.';
            RespuestaPeticionAgregarPlantilla.value = true;
            console.log("error");
        });
    }

    const onFileChange = (event) => {
        console.log("Que traes en el event",event)
        const file = event.target.files[0];
        PlantillaArchivo.value = file;
    };
</script>
<template>
    <div class="rounded-xl p-2 relative">
        <!-- Sección: Formato del Reporte -->
        <div>
            <div class="flex items-center gap-2 mb-4">
                <FileText class="w-5 h-5 text-primary" />
                <h3 class="text-lg font-bold tracking-tight">Formato del Reporte</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <Label for="plantilla" class="text-sm font-semibold">Plantilla</Label>
                    <div class="flex items-center gap-2">
                        <Select id="plantilla" v-model="ConfiguracionReporte.PlantillaReporte">
                            <SelectTrigger class="w-full border-gray-300 focus:border-primary focus:ring-1 focus:ring-primary/30 transition">
                                <SelectValue placeholder="Seleccione una plantilla" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectLabel>Plantillas disponibles</SelectLabel>
                                    <SelectItem :value="plantilla.id" v-for="plantilla in plantillas">
                                        {{ plantilla.nombre_archivo }}
                                    </SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                        <Button @click="ShowFormAddTemplate" class="ml-2" title="Agregar nueva plantilla" variant="outline" size="icon">
                            <Plus class="w-4 h-4" />
                        </Button>
                    </div>
                </div>
                <div class="space-y-2">
                    <Label for="renglon_inicio" class="text-sm font-semibold">Renglón de Inicio</Label>
                    <Input 
                        v-model="ConfiguracionReporte.RenglonInicioReporte"
                        type="number" 
                        id="renglon_inicio"
                        class="w-full border-gray-300 focus:border-primary focus:ring-1 focus:ring-primary/30 transition" 
                        placeholder="Ej: 5" 
                        :min="1" 
                    />
                    <p class="text-xs text-gray-500 mt-1">Posición inicial de los datos.</p>
                </div>
            </div>
            <div class="flex items-center mt-8 space-x-3">
                <Checkbox id="pintar_titulos" v-model="ConfiguracionReporte.ImprimirColumnasReporte" />
                <Label 
                    for="pintar_titulos" 
                    class="text-sm font-medium cursor-pointer"
                >
                    Imprimir columnas de la consulta
                </Label>
                <span class="text-xs text-gray-400 ml-2">(Muestra los nombres de las columnas en el reporte)</span>
            </div>
        </div>
    </div>  
    <AlertDialog :open="FormAddTemplate" >
        <AlertDialogTrigger as-child>
            <!-- El botón que abre el diálogo ya está en el template, así que puedes dejarlo vacío aquí o eliminarlo si no es necesario -->
        </AlertDialogTrigger>
        <AlertDialogContent class="sm:max-w-[455px]">
            <AlertDialogHeader>
                <AlertDialogTitle>Agregar plantilla</AlertDialogTitle>
                <AlertDialogDescription>
                    Agrega el archivo que se usara como plantilla para el reporte. Despues haz click en agregar.
                </AlertDialogDescription>
            </AlertDialogHeader>
            <Alert variant="destructive" class="border-destructive" v-if="RespuestaPeticionAgregarPlantilla">
                <AlertCircle class="w-4 h-4" />
                <AlertTitle>Error</AlertTitle>
                <AlertDescription>
                    {{ MensajePeticionAgregarPlantilla }}
                </AlertDescription>
            </Alert>
            <div class="grid gap-4 py-4">
                <div class="grid grid-cols-1 items-center gap-2 mb-4">
                    <div class="flex justify-between items-center">
                        <Label for="name" class="text-left">
                            Nombre de la plantilla
                        </Label>
                    </div>
                    <div>
                        <Input v-model="PlantillaNombreArchivo" placeholder="(ej. Reporte de asistencia)" class="col-span-3" />
                    </div>           
                </div>
                <div class="grid grid-cols-1 items-center gap-0">
                    <div class="flex justify-between items-center">
                        <Label for="name" class="text-left">
                            Archivo
                        </Label>
                        <span class="text-right text-xs text-muted-foreground"> Máx. 3MB</span>
                    </div>
                    <div>
                        <Input type="file" placeholder="(ej. Reporte de asistencia)" accept=".xls,.xlsx,.csv"  class="col-span-3" @change="onFileChange" />
                    </div>
                </div>
            </div>
            <AlertDialogFooter>
                <AlertDialogCancel @click="CerrarFormulario()">Cancelar</AlertDialogCancel>
                <AlertDialogAction @click="AgregarPlantilla">Agregar plantilla</AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>