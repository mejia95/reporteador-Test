<script setup>
    import { ref, inject,nextTick } from 'vue';
    import { Switch } from '@/components/ui/switch'
    import {
        Table,
        TableCaption,
        TableBody,
        TableCell,
        TableHead,
        TableHeader,
        TableRow,
    } from '@/components/ui/table';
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
    } from '@/components/ui/alert-dialog';
    import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert'
    import { Minus, Plus, SlidersHorizontal, Check, Circle, Trash2,AlertCircle } from 'lucide-vue-next';
    import Button from '@/components/ui/button/Button.vue';
    import { Input } from '@/components/ui/input';
    import { Textarea } from '@/components/ui/textarea'
    import { Label } from '@/components/ui/label'
    const ConfiguracionReporte = inject('ConfiguracionReporte');


    const FormAddParameter = ref(false);
    const MostrarMensajePeticion = ref(false);
    const MensajePeticion = ref(null);
    const ParametroReporte = ref({
        nombre:null,
        listaValores:null,
        coleccion:null,
        orden:null,
        valor:null
    });
    const CerrarFormulario = ()=>{
        ParametroReporte.value.nombre = null;
        ParametroReporte.value.listaValores = null;
        ParametroReporte.value.coleccion = null;
        ParametroReporte.value.orden = null;
        ParametroReporte.value.valor = null;
        FormAddParameter.value=false;
    };
    const ShowFormAddParameter = ()=>{
        ParametroReporte.value.nombre = null;
        ParametroReporte.value.listaValores = null;
        ParametroReporte.value.coleccion = null;
        ParametroReporte.value.orden = null;
        ParametroReporte.value.valor = null;
        FormAddParameter.value=true;
    };

   
    const validarFormulario = ()=>{
        var mensaje = null;
        var mostrar = false;
        
        console.log("Valor de e consulta");
        console.log(ParametroReporte.value.valor);


        if (!ParametroReporte.value.nombre){
            mostrar = true;
            mensaje = "El nombre del parámetro es obligatorio.";
        }

        if(ParametroReporte.value.listaValores && ConfiguracionReporte.value.TipoConexionReporte == 'mongo' && !ParametroReporte.value.coleccion){
            mostrar = true;
            mensaje = "Para conexiones MongoDB, es necesario especificar la colección de la que se obtendrán los valores.";
        }

        if(!ParametroReporte.value.valor && ParametroReporte.value.listaValores){
            mostrar = true;
            mensaje = "Cuando la opción de \"Lista de Valores Dinámica\" está activada, el campo \"Consulta o Pipeline\" no puede estar vacío. Debes especificar la consulta o pipeline que se utilizará para obtener la lista de valores.";

        }


        MostrarMensajePeticion.value = mostrar;
        MensajePeticion.value = mensaje;
        return mostrar;
        

    }

    const AddParamtoArray = ()=>{
        var mostrarError = validarFormulario();
        if(!mostrarError){
            let arrayAux =
                {
                    nombre:ParametroReporte.value.nombre.toUpperCase().replace(/\s/g, ''),
                    orden: ParametroReporte.value.orden ?? null,
                    valor: ParametroReporte.value.valor ?? null,
                    lista:ParametroReporte.value.listaValores ?? null,
                    lista_coleccion:ParametroReporte.value.coleccion ?? null
                }
            ;

            
            ConfiguracionReporte.value.ParametrosReporte.push(arrayAux);
            ConfiguracionReporte.value.ParametrosReporte.sort((a,b)=>a.orden - b.orden);
            FormAddParameter.value=false;
        }

        

    }

    const parametroSeleccionado = ref(null);
    const nuevoParametro = ref({ nombre: '', valor: '', orden: '' });

    const eliminarParametro = (parametro)=>{
        // Lógica para eliminar el parámetro seleccionado
        console.log("EliminarElemento")
        
        ConfiguracionReporte.value.ParametrosReporte = ConfiguracionReporte.value.ParametrosReporte.filter((item)=> item.nombre != parametro.nombre);
    }

    function formatearNombreParametro(event) {
        let valor = event.target.value;
        valor = valor.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        valor = valor.replace(/ñ/gi, 'n');
        valor = valor.replace(/\s+/g, '_');
        valor = valor.replace(/[^a-zA-Z0-9_]/g, '');
        valor = valor.toLowerCase();
        ParametroReporte.value.nombre = valor;
        
    }

    const handleTab = async (event)=>{
          const textarea = event.target;
          const start = textarea.selectionStart;
          const end = textarea.selectionEnd;

          // Insert tab character (or spaces)
          const indentation = '\t'; // Or '\t' for a literal tab character
          ParametroReporte.value.valor = ParametroReporte.value.valor.substring(0, start) + indentation + ParametroReporte.value.valor.substring(end);

          // Restore cursor position after insertion
          await nextTick(() => {
            textarea.selectionStart = textarea.selectionEnd = start + indentation.length;
          });
    }

    const  filtrarSoloNumeros = (event)=>{
        const allowedKeys = ['Backspace', 'ArrowLeft', 'ArrowRight', 'Tab','Delete'];
        const isNumber = /^[0-9]$/.test(event.key); 
        if (!isNumber && !allowedKeys.includes(event.key)) {
            event.preventDefault();
        }
    }
</script>
<template>
    <div class=" rounded-xl p-2 relative">
        <div class="flex items-center gap-2 mb-6">
            <SlidersHorizontal class="w-5 h-5 text-primary" />
            <h3 class="text-lg font-bold tracking-tight">Parámetros del Reporte</h3>
        </div>
        <div class="flex gap-2 mb-6">
            <Button variant="outline" @click="ShowFormAddParameter" class="flex items-center gap-1">
                <Plus class="w-4 h-4" /> Agregar
            </Button>
        </div>
        <div>
            
            <div class="overflow-x-auto">
                {{ ConfiguracionReporte.ParametrosReporte }}
            <Table class="rounded-lg overflow-hidden min-w-[700px]">
                <TableCaption>Lista de parámetros para el reporte</TableCaption>
                <TableHeader>
                    <TableRow class="bg-gray-50">
                        <TableHead class="w-12 text-center px-3">#</TableHead>
                        <TableHead class="px-3">Orden</TableHead>
                        <TableHead class="px-3">Parámetro</TableHead>
                        <TableHead class="px-3">Lista de valores</TableHead>
                        <TableHead class="px-3 max-w-xs">Valor</TableHead>
                        <TableHead class="text-right px-3">Acciones</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-if="ConfiguracionReporte.ParametrosReporte.length > 0"
                        v-for="(parametro, idx) in ConfiguracionReporte.ParametrosReporte"
                        :key="parametro.nombre"
                        class="border-b last:border-b-0 hover:bg-gray-50"
                    >
                        <TableCell class="font-medium text-center px-3 text-sm">{{ idx + 1 }}</TableCell>
                        <TableCell class="px-3 text-sm text-center">{{ parametro.orden }}</TableCell>
                        <TableCell class="px-3 text-sm">{{ parametro.nombre }}</TableCell>
                        <TableCell class="px-3 text-sm text-center">{{ parametro.lista == 1 ? 'Si':'No'}}</TableCell>
                        <TableCell class="px-3 text-sm max-w-xs break-words">
                            <p v-if="parametro.lista_coleccion" class="truncate" :title="parametro.lista_coleccion">
                                <span class="font-medium">Colección:</span> {{ parametro.lista_coleccion }}
                            </p>
                            <p class="truncate" :title="parametro.valor">
                                <span class="font-medium">Consulta:</span> {{ parametro.valor ?? 'S/C' }}
                            </p>
                        </TableCell>
                        <TableCell class="text-right flex gap-2 justify-end px-3">
                            <Button
                                variant="ghost"
                                size="icon"
                                @click="eliminarParametro(parametro)"
                                :title="'Eliminar parámetro ' + parametro.nombre"
                            >
                                <Trash2 class="w-4 h-4 text-red-500" />
                            </Button>
                        </TableCell>
                    </TableRow>
                    <TableRow v-else>
                        <TableCell colspan="6" class="text-center text-gray-400 px-3">No hay parámetros agregados.</TableCell>
                    </TableRow>
                </TableBody>
            </Table>
            </div>
        </div>
    </div>
    <AlertDialog :open="FormAddParameter">
        <AlertDialogTrigger as-child>
            <!-- El botón que abre el diálogo ya está en el template, así que puedes dejarlo vacío aquí o eliminarlo si no es necesario -->
        </AlertDialogTrigger>
        <AlertDialogContent class="sm:max-w-[555px] max-h-[755px]">
            <AlertDialogHeader>
                <AlertDialogTitle>Agregar parametro</AlertDialogTitle>
                <AlertDialogDescription>
                    Agrega los parametros que se usaran para generar el reporte. Despues haz click en agregar.
                </AlertDialogDescription>
            </AlertDialogHeader>
            <Alert variant="destructive" class="border-destructive" v-if="MostrarMensajePeticion">
                <AlertCircle class="w-4 h-4" />
                <AlertTitle>Error</AlertTitle>
                <AlertDescription>
                   {{MensajePeticion}}
                </AlertDescription>
            </Alert>
            <div class="space-y-6 py-4 max-h-[400px] overflow-y-auto">
                <!-- Campo Parámetro -->
                <div class="space-y-2">
                    <Label for="name" class="text-sm font-medium text-gray-700">
                        Nombre del Parámetro
                    </Label>
                    <div class="relative">
                        <Input 
                            v-model="ParametroReporte.nombre"  
                            @input="formatearNombreParametro" 
                            id="name" 
                            placeholder="Ej: ANIO, CVE_EMPLEADO, FECHA_INICIO" 
                            class="pl-10 pr-4 py-3 border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        />
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500">Usa mayúsculas y guiones bajos para separar palabras</p>
                </div>

                <!-- Campo Orden -->
                <div class="space-y-2">
                    <Label for="orden" class="text-sm font-medium text-gray-700">
                        Orden de Aparición
                    </Label>
                    <div class="relative">
                        <Input 
                            type="number" 
                            v-model="ParametroReporte.orden" 
                            @keydown="filtrarSoloNumeros" 
                            placeholder="Ej: 1, 2, 3..." 
                            :min="1" 
                            class="pl-10 pr-4 py-3 border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        />
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500">Define el orden en que aparecerá este parámetro en el formulario</p>
                </div>

                

                <!-- Opción Lista de Valores -->
                <div class="space-y-3">
                    <div class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <Switch id="lista-valores" v-model="ParametroReporte.listaValores" />
                        <div class="flex-1">
                            <Label for="lista-valores" class="text-sm font-medium text-gray-700">
                                Lista de Valores Dinámica
                            </Label>
                            <p class="text-xs text-gray-500 mt-1">
                                <span v-if="ParametroReporte.listaValores">
                                    <strong>Activado:</strong> Los valores se cargarán dinámicamente desde la base de datos usando la consulta especificada.
                                </span>
                                <span v-else>
                                    <strong>Desactivado:</strong> El usuario ingresará el valor manualmente en el formulario del reporte.
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Campo Colección Principal (solo para MongoDB) -->
                <!--<div class="space-y-2" v-if="ParametroReporte.listaValores && ConfiguracionReporte.TipoConexionReporte == 'mongo'">-->
                <div class="space-y-2" v-if="ParametroReporte.listaValores && ConfiguracionReporte.TipoConexionReporte == 'mongo'">
                    <Label for="coleccion" class="text-sm font-medium text-gray-700">
                        Colección Principal
                    </Label>
                    <div class="relative">
                        <Input 
                            v-model="ParametroReporte.coleccion"  
                            id="coleccion" 
                            placeholder="Ej: usuarios, productos, ventas" 
                            class="pl-10 pr-4 py-3 border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        />
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500">Nombre de la colección MongoDB para obtener los valores</p>
                </div>

                <!-- Campo Consulta/Pipeline (cuando SÍ es lista de valores) -->
                <div class="space-y-2" v-if="ParametroReporte.listaValores">
                    <Label for="consulta-textarea" class="text-sm font-medium text-gray-700">
                        Consulta o Pipeline
                    </Label>
                    <div class="relative">
                        <Textarea  
                            @keydown.tab.prevent="handleTab"
                            id="consulta-textarea" 
                            v-model="ParametroReporte.valor" 
                            placeholder="Para SQL: SELECT id, nombre FROM tabla WHERE activo = 1&#10;Para MongoDB: [['$match'=> ['activo' => true]], ['$project'=> ['_id'=> 1, 'nombre'=> 1]]]" 
                            class="min-h-[120px] border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none font-mono text-sm"
                        />
                        <div class="absolute top-3 right-3">
                            <div class="flex space-x-2">
                                <button 
                                    type="button"
                                    class="p-1 text-gray-400 hover:text-blue-600 transition-colors"
                                    title="Ejemplos de consultas"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-start space-x-2 text-xs text-gray-500 bg-blue-50 p-3 rounded-md">
                        <svg class="h-4 w-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="font-medium text-blue-700 mb-1">Tipos de consulta soportados:</p>
                            <ul class="space-y-1 text-blue-600">
                                <li>• <strong>SQL:</strong> SELECT id, nombre FROM tabla WHERE condición</li>
                                <li>• <strong>MongoDB:</strong> ['$match' => [...]], ['$project' => [...]]]</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <AlertDialogFooter>
                <AlertDialogCancel @click="CerrarFormulario">Cancelar</AlertDialogCancel>
                <AlertDialogAction @click="AddParamtoArray">Agregar</AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>