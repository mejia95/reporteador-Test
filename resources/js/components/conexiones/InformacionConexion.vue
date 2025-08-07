<script setup>
import { Button } from '@/components/ui/button'
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
  DialogClose
} from '@/components/ui/dialog';
import { Badge } from '@/components/ui/badge'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label';
import {Eye, Pencil}  from 'lucide-vue-next';
import { Link } from '@inertiajs/vue3';

defineProps({
    Conexion:{
        type:Object,
        default:null
    }
});

const maskedPassword = (password) => {
    if (!password) return '';
    const masked = '•'.repeat(8);
    return masked;
};
</script>
<template>
    <Dialog>
      <DialogTrigger as-child>
        <Button variant="ghost" size="icon" class="cursor-pointer">
            <Eye class="h-4 w-4" />
        </Button>
      </DialogTrigger>
      <DialogContent class="sm:max-w-[500px]">
        <DialogHeader>
          <DialogTitle class="text-2xl font-bold">Información de la conexión</DialogTitle>
          <DialogDescription>
            <div class="grid gap-4 -mt-2 mb-2">
                <div class="grid grid-cols-1">
                    <div class="text-sm text-muted-foreground">
                        <span>Creada por </span>
                        <span class="uppercase font-medium">{{Conexion.perfil_nombre}} {{Conexion.perfil_primer_apellido}} {{Conexion.perfil_segundo_apellido}}</span>
                        <span class="mx-2">-</span>
                        <span>{{Conexion.fecha_creacion}}</span>
                    </div>
                </div>
            </div>
          </DialogDescription>
        </DialogHeader>
        <div class="grid gap-6 py-6">
            <div class="space-y-2">
                <Label for="name" class="text-xl font-semibold text-center block">
                    {{Conexion.conexion_nombre}}
                </Label>
                <!--<div class="flex justify-center -mt-2">
                    <Badge variant="secondary">{{Conexion.tipo_conexion_nombre}}</Badge>
                </div>-->
                <div class="flex justify-center">
                  <Link :href="`/conexiones/${Conexion.id}/editar`" class="cursor-pointer">
                                            <Button 
                        variant="outline" 
                        class="flex items-center text-xs px-2 cursor-pointer"
                    >
                        <Pencil class="h-3 w-3" />
                        <span>Editar conexión</span>
                    </Button>

                                        </Link>
                </div>
            </div>

            <div class="grid gap-6 bg-muted/50 p-4 rounded-lg">
                <div class="space-y-2">
                    <Label class="text-sm font-medium text-muted-foreground">Tipo de conexión</Label>
                    <span class="text-base font-medium">
                        {{Conexion.tipo_conexion_nombre}}
                    </span>
                </div>
                
                <div class="space-y-2 w-full">
                    <Label class="text-sm font-medium text-muted-foreground">Host</Label>
                    <div class="text-base font-medium break-all max-w-full">
                        <span>{{ Conexion.conexion_host }}:{{ Conexion.conexion_puerto }}</span>
                    </div>
                </div>

                <div class="space-y-2 w-full">
                    <Label class="text-sm font-medium text-muted-foreground">Base de datos</Label>
                    <div class="text-base font-medium break-all max-w-full">
                        {{Conexion.conexion_nombre_db}}
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <Label class="text-sm font-medium text-muted-foreground">Usuario</Label>
                        <div class="text-base font-medium">
                            {{Conexion.conexion_usuario}}
                        </div>
                    </div>
                    <div class="space-y-2">
                        <Label class="text-sm font-medium text-muted-foreground">Contraseña</Label>
                        <div class="text-base font-medium text-muted-foreground">
                            {{maskedPassword(Conexion.conexion_password)}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <DialogFooter>
            <DialogClose as-child>
                <Button type="button" variant="outline" class="cursor-pointer" >
                    Cerrar
                </Button>
            </DialogClose>
            
        </DialogFooter>
      </DialogContent>
    </Dialog>
  </template>