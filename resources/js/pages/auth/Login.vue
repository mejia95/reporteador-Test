<script setup lang="ts">

    import { ref } from 'vue';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
    import { Eye, EyeOff } from 'lucide-vue-next';
    import { Link, useForm } from '@inertiajs/vue3';



    defineProps<{
        status?: string;
        canResetPassword: boolean;
    }>();

    const form = useForm({
        usuario_correo: '',
        // password: '',
        remember: false,
    });

    const submit = () => {
        form.post(route('login'), {
            onFinish: () => form.reset('password'),
        });
    };

    const handleSubmit = () => {
        // Aquí irá la lógica de inicio de sesión
        console.log('Login attempt:', { email: email.value, password: password.value });
    };
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-muted/40">
        <Card class="w-[400px]">
            <CardHeader class="space-y-1">
                <CardTitle class="text-2xl font-bold text-center">Iniciar sesión</CardTitle>
                <CardDescription class="text-center">
                    Ingresa tu correo electrónico para iniciar sesion en tu cuenta.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <form @submit.prevent="submit" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="usuario_correo">Correo electrónico</Label>
                        <Input id="usuario_correo" type="email" placeholder="ejemplo@correo.com"
                            v-model="form.usuario_correo" required />
                    </div>
                    <div class="error">
                        <span v-if="form.errors.usuario_correo" class="text-red-500">{{ form.errors.usuario_correo }}</span>
                    </div>
                    <Button type="submit" class="w-full">
                        Iniciar sesión
                    </Button>
                </form>
            </CardContent>
          
        </Card>
    </div>
</template>