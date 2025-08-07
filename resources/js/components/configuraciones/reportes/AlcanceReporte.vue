<script setup>
    import {ref,computed, inject}  from 'vue';
    import 'vue-virtual-scroller/dist/vue-virtual-scroller.css'
    import { RecycleScroller } from 'vue-virtual-scroller'
     import { Label } from '@/components/ui/label';
     import { Textarea } from '@/components/ui/textarea';
     import { Minus, Plus, Search, SearchCheck, SearchCheckIcon, SearchCode, SearchCodeIcon, X, Users } from 'lucide-vue-next';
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
    import { Checkbox } from '@/components/ui/checkbox';

    const props = defineProps({
        usuarios:{
            type:Array,
        }
    })
    
    const searchQuery = ref('')
    const MostrarAlcancePorUsuarios = ref(false);
    const AlcancesdelReporte = ref([
        
        {
            valor:0, label:"Global"
        },
        {
            valor:1, label:"Por usuario"
        }
    ]);

    const ManejarAlcancedelReporte = (valor)=>{
        ConfiguracionReporte.value.AlcanceReporte = valor;
        ConfiguracionReporte.value.UsuariosConPermisoReporte = [];
        
    }
    const handleSearch = (event) => {
                console.log("Que traes en el handle",searchQuery.value)
                searchQuery.value = event.target.value;
    }
    const AgregarUsuarioSeleccionado = (checked, userId) => {
        if (checked) {
            if (!ConfiguracionReporte.value.UsuariosConPermisoReporte.includes(userId)) {
                ConfiguracionReporte.value.UsuariosConPermisoReporte.push(userId);
            }
        } else {
            ConfiguracionReporte.value.UsuariosConPermisoReporte = ConfiguracionReporte.value.UsuariosConPermisoReporte.filter(id => id !== userId);
        }
    }
    const isUserSelected = (userId) => {
        return ConfiguracionReporte.value.UsuariosConPermisoReporte.includes(userId);
    }
    const filteredUsers = computed(() => {
        if (!searchQuery.value) return props.usuarios;
        
        const query = searchQuery.value.toLowerCase();
        return props.usuarios.filter(usuario => {
            const fullName = `${usuario.perfil_nombre} ${usuario.perfil_primer_apellido} ${usuario.perfil_segundo_apellido}`.toLowerCase();
            return fullName.includes(query);
        });
    });
    const ConfiguracionReporte = inject('ConfiguracionReporte')

    const todosSeleccionados = computed(() => {
        return filteredUsers.value.length > 0 &&
            filteredUsers.value.every(user => isUserSelected(user.id));
    });


    const UsuariosSeleccionadosEstado = computed(()=>{
      console.log("props",props.usuarios)
        return ConfiguracionReporte.value.UsuariosConPermisoReporte.length == props.usuarios.length ? true : (ConfiguracionReporte.value.UsuariosConPermisoReporte.length>0 && ConfiguracionReporte.value.UsuariosConPermisoReporte.length < props.usuarios.length) ? 'indeterminate' : false; 
    })

    const todosIndeterminados = computed(() => {
        const seleccionados = filteredUsers.value.filter(user => isUserSelected(user.id)).length;
        return seleccionados > 0 && seleccionados < filteredUsers.value.length;
    });

    function toggleSeleccionarTodos() {
        if (todosSeleccionados.value) {
            // Deselecciona todos
            filteredUsers.value.forEach(user => AgregarUsuarioSeleccionado(false, user.id));
        } else {
            // Selecciona todos
            filteredUsers.value.forEach(user => AgregarUsuarioSeleccionado(true, user.id));
        }
    }
</script>
<template>
  <div class=" rounded-xl p-2 relative">
    <!-- Sección: Alcance del Reporte -->
    <div>
      <div class="flex items-center gap-2 mb-4">
        <Users class="w-5 h-5 text-primary" />
        <h3 class="text-lg font-bold tracking-tight">Alcance del Reporte</h3>
      </div>
      <div class="grid grid-cols-1 gap-6">
        <Label for="alcance" class="text-sm font-semibold">Alcance</Label>
        <Select id="alcance" v-model="ConfiguracionReporte.AlcanceReporte" @update:modelValue="ManejarAlcancedelReporte">
          <SelectTrigger class="w-full border-gray-300 focus:border-primary focus:ring-1 focus:ring-primary/30 transition">
            <SelectValue placeholder="Seleccione el alcance del reporte" />
          </SelectTrigger>
          <SelectContent>
            <SelectGroup>
              <SelectLabel>Alcances disponibles</SelectLabel>
              <SelectItem v-for="alcance in AlcancesdelReporte" :value="alcance.valor">
                {{ alcance.label }}
              </SelectItem>
            </SelectGroup>
          </SelectContent>
        </Select>
      </div>
      <!-- Usuarios permitidos -->
      <div v-if="ConfiguracionReporte.AlcanceReporte==1" class="mt-10">
        <div class="space-y-2">
          <Label for="usuarios" class="text-md font-bold">Usuarios permitidos</Label>
          <p class="text-sm text-gray-500">Selecciona los usuarios que tendrán permitido generar el reporte.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6 items-center">
          <div class="relative w-full max-w-sm">
            <Input 
              id="search" 
              type="text" 
              placeholder="Buscar usuario..." 
              class="pl-10 w-full border-gray-300 focus:border-primary focus:ring-1 focus:ring-primary/30 transition"
              v-model="searchQuery"
              @input="handleSearch"
            />
            <span class="absolute left-0 inset-y-0 flex items-center justify-center px-2">
              <Search class="w-5 h-5 text-gray-400" />
            </span>
          </div>
          <div class="flex justify-end text-sm text-primary font-semibold">
            Seleccionados: {{ ConfiguracionReporte.UsuariosConPermisoReporte.length }}
          </div>
        </div>
        <div class="mt-4">
          <div
            class="flex items-center gap-3 p-3 rounded-lg border bg-gray-50 hover:bg-gray-100 transition cursor-pointer select-none"
            @click="toggleSeleccionarTodos"
            
            role="checkbox"
            tabindex="0"
          >
            <Checkbox
              :model-value="UsuariosSeleccionadosEstado"
              @update:model-value="toggleSeleccionarTodos"
              class="!ml-0"
              id="todos"
            />
            <Users class="w-5 h-5 text-primary" />
            <div>
              <span class="text-sm font-semibold">Todos</span>
              <div class="text-xs text-gray-500">Seleccionar o deseleccionar todos los usuarios</div>
            </div>
          </div>
        </div>
        <div class="mt-4">
          <RecycleScroller
            class="scroller"
            :items="filteredUsers"
            :item-size="60"
            key-field="id"
            v-slot="{ item }"
          >
            <div class="flex items-center gap-3 py-3 px-4 border-b hover:bg-gray-50 transition">
              <Checkbox 
                class="ml-2"
                :model-value="isUserSelected(item.id)"
                @update:model-value="(checked) => AgregarUsuarioSeleccionado(checked, item.id)" 
              />
              <div class="flex-1">
                <span class="text-sm font-medium">{{ item.perfil_nombre }} {{ item.perfil_primer_apellido }} {{ item.perfil_segundo_apellido }}</span>
              </div>
            </div>
          </RecycleScroller>
        </div>
      </div>
    </div>
  </div>
</template>
<style scoped>
.scroller {
  height: 350px;
}

.usuario-div {
  min-height: 60px;
  display: flex;
  align-items: center;
  transition: background-color 0.2s ease;
}

.usuario-div:hover {
  background: hsl(240 5.3% 96.1%);
}

.usuario-div:not(:last-child) {
  border-bottom: 1px solid hsl(240 5.9% 90%);
}
</style>