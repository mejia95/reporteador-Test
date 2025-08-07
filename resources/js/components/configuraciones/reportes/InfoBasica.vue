<script setup>
    import { ref,inject,nextTick } from 'vue';
     import { Label } from '@/components/ui/label';
     import { Textarea } from '@/components/ui/textarea';
     import { Badge } from '@/components/ui/badge';
     import {
        Select,
        SelectContent,
        SelectGroup,
        SelectItem,
        SelectLabel,
        SelectTrigger,
        SelectValue,
    } from '@/components/ui/select';
    import { Input } from '@/components/ui/input';
    import { Info, Database,Cable } from 'lucide-vue-next';

    defineProps({
        lista_conexiones:{
            type:Array,
        }
    });

    const TipoConexion = ref(null);

    const setTipoConexion = (valor)=>{
      
      if(valor!='mongo'){
        ConfiguracionReporte.value.ColeccionPrincipalReporte = null;
      }
      ConfiguracionReporte.value.TipoConexionReporte=valor;
    }

    const handleTab = async (event)=>{
          const textarea = event.target;
          const start = textarea.selectionStart;
          const end = textarea.selectionEnd;

          const indentation = '    '; // Or '\t' for a literal tab character
          ConfiguracionReporte.value.ConsultaReporte = ConfiguracionReporte.value.ConsultaReporte.substring(0, start) + indentation + ConfiguracionReporte.value.ConsultaReporte.substring(end);

          // Restore cursor position after insertion
          await nextTick(() => {
            textarea.selectionStart = textarea.selectionEnd = start + indentation.length;
          });
        }


    const ConfiguracionReporte = inject('ConfiguracionReporte')
    //const NombreReporte = ref(null);
</script>
<template>
  <div class="rounded-xl p-2 relative">
    <!-- Sección: Información Básica -->
    <div>
      <div class="flex items-center gap-2 mb-4">
        <Info class="w-4 h-4 text-primary" />
        <h3 class="text-lg font-bold tracking-tight">Información Básica</h3>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-2">
          <Label for="nombre_reporte" class="text-sm font-semibold">Nombre del Reporte</Label>
          <Input 
            id="nombre_reporte" 
            type="text" 
            placeholder="Ej: Reporte de Ventas Mensual" 
            class="w-full border-gray-300 focus:border-primary focus:ring-1 focus:ring-primary/30 transition"
            v-model="ConfiguracionReporte.NombreReporte"
          />
          <p class="text-xs text-gray-500 mt-1">Asigne un nombre descriptivo al reporte.</p>
        </div>
        <div class="space-y-2">
          <Label for="conexiones" class="text-sm font-semibold">Conexión</Label>
          <Select id="conexiones" v-model="ConfiguracionReporte.ConexionReporte">
            <SelectTrigger class="w-full border-gray-300 focus:border-primary focus:ring-1 focus:ring-primary/30 transition">
              <SelectValue placeholder="Seleccione la base de datos" />
            </SelectTrigger>
            <SelectContent>
              <SelectGroup>
                <SelectLabel>Conexiones disponibles</SelectLabel>
                <SelectItem @select="setTipoConexion(conexion.etiqueta)" :value="conexion.id" v-for="conexion in lista_conexiones">
                  <Database />{{ conexion.conexion_nombre }} - {{ conexion.conexion_nombre_db }} - <Badge>{{conexion.etiqueta}}</Badge>
                </SelectItem>
              </SelectGroup>
            </SelectContent>
          </Select>
          <p class="text-xs text-gray-500 mt-1">Seleccione la conexión que se usará para el reporte.</p>
        </div>
      </div>
    </div>

    <!-- Sección: Consulta -->
    <div class="mt-10">
      <div class="flex items-center gap-2 mb-4">
        <Database class="w-4 h-4 text-primary" />
        <h3 class="text-lg font-bold tracking-tight">Consulta</h3>
      </div>
      <div class="space-y-2 mb-8" v-if=" ConfiguracionReporte.TipoConexionReporte === 'mongo'">
        <Label for="query" class="text-sm font-semibold">Colección principal del reporte</Label>
        <Input 
            id="nombre_reporte" 
            type="text" 
            placeholder="Ej: Reporte de Ventas Mensual" 
            class="w-full border-gray-300 focus:border-primary focus:ring-1 focus:ring-primary/30 transition"
            v-model="ConfiguracionReporte.ColeccionPrincipalReporte"
          />
        <p class="text-xs text-gray-500 mt-1">Escriba la consulta SQL que generará los datos del reporte.</p>
      </div>
      <div class="space-y-2">
        <Label for="query" class="text-sm font-semibold">Consulta para Generar el Reporte</Label>
        <div class="relative">
          <Textarea 
            @keydown.tab.prevent="handleTab"
            id="query" 
            v-model="ConfiguracionReporte.ConsultaReporte"
            placeholder="SELECT * FROM tabla WHERE..." 
            class="w-full h-48 font-mono text-sm border-gray-300 focus:border-primary focus:ring-1 focus:ring-primary/30 transition"
          />
          <span class="absolute bottom-2 right-2 bg-primary text-white text-xs px-2 py-0.5 rounded shadow">SQL</span>
        </div>
        <p class="text-xs text-gray-500 mt-1">Escriba la consulta SQL que generará los datos del reporte.</p>
      </div>
    </div>
  </div>
</template>