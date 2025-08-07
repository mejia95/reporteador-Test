<script>
    import { ref, computed, onMounted } from 'vue';
    import { Head, router, Link } from '@inertiajs/vue3';
    import AppLayout from '@/layouts/AppLayout.vue';
    import InformacionConexion from '@/components/conexiones/InformacionConexion.vue';
    import { Button } from '@/components/ui/button';
    import { Badge } from '@/components/ui/badge';
    import { toast } from 'vue-sonner'
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label'
    import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from '@/components/ui/accordion'

    import { PlugZap, Plus, Settings2, Eye, Pencil, Database, Search, Filter, Check, RotateCw, ChevronLeft, ChevronRight, Save, X, EyeOff } from 'lucide-vue-next';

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

    export default {
        components: {
            AppLayout,
            InformacionConexion,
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
            Link,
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
            Save,
            EyeOff,
            X
        },
        props: {
            tipos_conexion: {
                type: Array,
                default: [],
            },
            conexion: {
                type: Object,
                default: null,
            }

        },
        setup(props) {

            const breadcrumbs = ref([
                {
                    title: 'Conexiones BD',
                    href: '/conexiones',
                },
                // {
                //     title: 'Agregar conexión',
                //     href: '/conexiones/agregar',
                // },
                {
                    title: 'Modificar conexión',
                    href: '/conexiones/editar',
                },
            ]);


            const ConexionBD = ref({
                NombreConexion: props.conexion ? props.conexion.conexion_nombre : null,
                HostConexion: props.conexion ? props.conexion.conexion_host : null,
                UsuarioConexion: props.conexion ? props.conexion.conexion_usuario : null,
                // PassConexion: null,
                PassConexion: props.conexion ? props.conexion.conexion_password : null,
                BdConexion: props.conexion ? props.conexion.conexion_nombre_db : null,
                TipoConexion: props.conexion ? props.conexion.conexion_tipo : null,
                PuertoConexion: props.conexion ? props.conexion.conexion_puerto : null,
                UriConexion: props.conexion ? (props.conexion.UriConexion ?? null) : null,
                conexion_estado: props.conexion ? (props.conexion.conexion_estado === 1 || props.conexion.conexion_estado === true ? 'Activo' : 'Inactivo') : 'Activo',
            });
            const isMongo = computed(() => {
                const tipo = props.tipos_conexion.find(t => t.id == ConexionBD.value.TipoConexion);
                return tipo && tipo.etiqueta && tipo.etiqueta.toLowerCase() === 'mongo';
            });

            const debounce = (func, delay) => {
                let timeout;
                return function (...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        func.apply(this, args);
                    }, delay);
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
                { value: 1, etiqueta: "Mysql" },
                { value: 2, etiqueta: "Oracle" },
            ])



            // Variables de conexiones
            const CampoBusquedaFiltros = ref();
            const showPassword = ref(false);
            // const ConexionBD = ref({
            //     NombreConexion:null,
            //     HostConexion : null,
            //     UsuarioConexion : null,
            //     PassConexion : null,
            //     BdConexion : null,
            //     TipoConexion : null,
            //     PuertoConexion : null,
            //      UriConexion:null
            // });

            const LoaderConexiones = ref(false);

            const PaginaInformacion = ref(1);
            const FiltrosContent = ref(false);
            const TipoConexionFiltro = ref([])
            const ListadeConexiones = ref([]);
            const FiltrosAplicados = ref(false);
            const ColumnasdeTablaVista = ref([]);
            // Attr computed
            const SinInformacion = computed(() => {
                if (ListadeConexiones.value.length < 1 && FiltrosAplicados.value) {
                    return "sin_registros_filtros";
                }
                return "sin_registros";
            });

            const FiltroTipoConexionAplicado = computed(() => {
                return TipoConexionFiltro.value.length > 0;
            });

            const handleChange = (valor) => {
                const index = TipoConexionFiltro.value.indexOf(valor);
                if (index === -1) {
                    TipoConexionFiltro.value.push(valor);
                } else {
                    TipoConexionFiltro.value.splice(index, 1);
                }
            }


            const setPuertoDefPorConexion = (valor) => {
                var arreglo = [];
                arreglo = props.tipos_conexion.filter((item) => {
                    return item.id == valor ? item.puerto_default : undefined;
                });
                console.log(arreglo[0].puerto_default)
                ConexionBD.value.PuertoConexion = arreglo[0].puerto_default;
                ConexionBD.value.TipoConexion = valor;
            }

            const ProbarConexion = async () => {
                var titulo_response = null;
                var mensaje_response = null;
                var request_data = {
                    conexion_tipo: ConexionBD.value.TipoConexion,
                    conexion_nombre: ConexionBD.value.NombreConexion,
                    conexion_host: ConexionBD.value.HostConexion,
                    conexion_puerto: ConexionBD.value.PuertoConexion,
                    conexion_usuario: ConexionBD.value.UsuarioConexion,
                    conexion_password: ConexionBD.value.PassConexion,
                    conexion_nombre_db: ConexionBD.value.BdConexion,
                    conexion_uri:ConexionBD.value.UriConexion
                };
                LoaderConexiones.value = true;
                await axios.post('/conexiones/probar', request_data).then((response) => {
                    titulo_response = "Conexión exitosa";
                    mensaje_response = "Se ha establecido la conexión con la base de datos.";
                }).catch((error) => {
                    titulo_response = "Error de conexión";
                    mensaje_response = error.response ? error.response.data.error : 'No se pudo completar la operación. Por favor, intente nuevamente.';
                })
                    .finally(() => {
                        toast(titulo_response, {
                            description: mensaje_response,
                            action: {
                                label: 'Aceptar',
                                onClick: () => console.log('Undo'),
                            },
                        });
                        LoaderConexiones.value = false;
                    })
                    ;
            }
            const GuardarConexion = async () => {
                var titulo_response = null;
                var status_response = 500;
                var mensaje_response = null;
                var request_data = {
                    conexion_tipo: ConexionBD.value.TipoConexion,
                    conexion_nombre: ConexionBD.value.NombreConexion,
                    conexion_host: ConexionBD.value.HostConexion,
                    conexion_puerto: ConexionBD.value.PuertoConexion,
                    conexion_usuario: ConexionBD.value.UsuarioConexion,
                    conexion_password: ConexionBD.value.PassConexion,
                    conexion_nombre_db: ConexionBD.value.BdConexion,
                    conexion_uri:ConexionBD.value.UriConexion,
                    conexion_estado: ConexionBD.value.conexion_estado === 'Activo' ? 1 : 0,
                };
                if (isMongo.value) {
                    request_data.conexion_uri = ConexionBD.value.HostConexion; // O crea un campo específico para la URI si lo prefieres
                }
                LoaderConexiones.value = true;
                // let url = `/conexiones/${props.conexion.id}/actualizar`;
                let url = `/conexiones/${props.conexion.id_encrypted}/actualizar`;
                await axios.put(url, request_data)
                    .then((response) => {
                        status_response = 200;
                        titulo_response = "Conexión actualizada";
                        mensaje_response = "Se ha actualizado la conexión correctamente.";
                    })
                    .catch((error) => {
                        titulo_response = "Error de conexión";
                        mensaje_response = error.response ? error.response.data.error : 'No se pudo completar la operación. Por favor, intente nuevamente.';
                    })
                    .finally(async () => {
                        await toast(titulo_response, {
                            description: mensaje_response,
                            action: {
                                label: 'Aceptar',
                                onClick: () => console.log("Ok"),
                            },
                        });
                        if (status_response == 200) {
                            setTimeout(() => {
                                router.visit('/conexiones');
                            }, 650);
                        }
                        LoaderConexiones.value = false;
                    });
            };

            const AplicarFiltrosBusqueda = () => {
                FiltrosContent.value = false;
                FiltrosAplicados.value = true;
                ListadeConexiones.value = [];
                console.log("Aqui se ejecutan los filtros")
            }
            const LimpiarFiltrosBusqueda = async () => {
                FiltrosContent.value = false;
                FiltrosAplicados.value = false;
                TipoConexionFiltro.value = [];
                await ObtenerInformacion();
                console.log("Aqui se limpian los filtros")
            }


            const RecargarInformacion = async () => {
                await ObtenerInformacionPorPagina();
            }

            const ObtenerInformacionPorPagina = () => {
                console.log("La pagina es", PaginaInformacion.value)
            }

            const ObtenerInformacion = () => {
                console.log("Obtener informacion")
                console.log("Campo busqueda");
                console.log(CampoBusquedaFiltros.value);
                ListadeConexiones.value = [
                    { "nombre_conexion": "Sistema de constancias digitales", "tipo_conexion": "Mysql", "host_conexion": "bases.dev.uaemex.mx:3306", "bd_conexion": "dbsicodi", "creado_por": "Miguel Alejandro Mejia Vazquez", "fecha_creacion": "26 Ago 2025 15:35:00" },
                    { "nombre_conexion": "Sistema de Control Escolar", "tipo_conexion": "PostgreSQL", "host_conexion": "bases.uaemex.mx:5432", "bd_conexion": "dbcontrol", "creado_por": "Laura Martínez González", "fecha_creacion": "15 Mar 2024 09:20:00" },
                    { "nombre_conexion": "Base de Datos de Investigación", "tipo_conexion": "Mysql", "host_conexion": "investigacion.uaemex.mx:3306", "bd_conexion": "dbinvestigacion", "creado_por": "Carlos Rodríguez Pérez", "fecha_creacion": "03 Ene 2024 14:15:00" },
                    { "nombre_conexion": "Sistema de Recursos Humanos", "tipo_conexion": "SQL Server", "host_conexion": "rh.uaemex.mx:1433", "bd_conexion": "dbrh", "creado_por": "Ana Sánchez López", "fecha_creacion": "20 Feb 2024 11:45:00" },
                    { "nombre_conexion": "Base de Datos de Biblioteca", "tipo_conexion": "PostgreSQL", "host_conexion": "biblioteca.uaemex.mx:5432", "bd_conexion": "dbbiblioteca", "creado_por": "Juan Pérez Ramírez", "fecha_creacion": "10 Mar 2024 16:30:00" },
                    { "nombre_conexion": "Sistema de Finanzas", "tipo_conexion": "Mysql", "host_conexion": "finanzas.uaemex.mx:3306", "bd_conexion": "dbfinanzas", "creado_por": "María García Torres", "fecha_creacion": "05 Feb 2024 13:20:00" },
                    { "nombre_conexion": "Base de Datos de Posgrado", "tipo_conexion": "SQL Server", "host_conexion": "posgrado.uaemex.mx:1433", "bd_conexion": "dbposgrado", "creado_por": "Roberto Hernández Díaz", "fecha_creacion": "18 Mar 2024 10:15:00" },
                    { "nombre_conexion": "Sistema de Servicios Escolares", "tipo_conexion": "PostgreSQL", "host_conexion": "escolares.uaemex.mx:5432", "bd_conexion": "dbescolares", "creado_por": "Patricia López Mendoza", "fecha_creacion": "25 Feb 2024 15:40:00" },
                    { "nombre_conexion": "Base de Datos de Extensión", "tipo_conexion": "Mysql", "host_conexion": "extension.uaemex.mx:3306", "bd_conexion": "dbextension", "creado_por": "Fernando Torres Ruiz", "fecha_creacion": "12 Mar 2024 09:50:00" },
                    { "nombre_conexion": "Sistema de Gestión Académica", "tipo_conexion": "SQL Server", "host_conexion": "academica.uaemex.mx:1433", "bd_conexion": "dbacademica", "creado_por": "Sandra Vargas Luna", "fecha_creacion": "28 Feb 2024 14:25:00" }
                ]
            }
            const PeticionObtenerConexiones = debounce(ObtenerInformacion, 355);
            //OnMounted- Get All connections

            onMounted(async () => {
                ColumnasdeTablaVista.value = [
                    'nombre_conexion',
                    'tipo_conexion',
                    'host_conexion',
                    'bd_conexion',
                    'creada_por',
                ];
                await ObtenerInformacion();
            })

            return {
                showPassword,
                ConexionBD,
                LoaderConexiones,
                breadcrumbs,
                SinInformacion,
                PaginaInformacion,
                ColumnasdeTabla,
                CatTipoConexiones,
                FiltroTipoConexionAplicado,
                ColumnasdeTablaVista,
                ListadeConexiones,
                FiltrosContent,
                TipoConexionFiltro,
                setPuertoDefPorConexion,
                ProbarConexion,
                GuardarConexion,
                AplicarFiltrosBusqueda,
                FiltrosAplicados,
                LimpiarFiltrosBusqueda,
                ObtenerInformacionPorPagina,
                RecargarInformacion,
                CampoBusquedaFiltros,
                handleChange,
                PeticionObtenerConexiones,
                isMongo,
            }
        }
    }
</script>

<template>

    <Head title="Modificar conexión a BD" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-8">

            <div class="relative flex-1">
                <div class="row-span-full ">
                    <div class="grid grid-cols-1 gap-4 ">
                        <div class="md:col-span-2 lg:col-span-2 sm:col-span-12 items-center-safe">
                            <div class="text-2xl font-bold ">Modificar nueva conexión a BD</div>
                            <div class="text-balance text-muted-foreground">Por favor completa toda la información para
                                guardar una nueva conexion abase de datos.</div>
                        </div>

                    </div>
                </div>
                <div class="row-span-full gap-4 mt-10">
                    <div class="grid grid-cols-1">

                        <div class="relative w-full max-w-sm items-center">
                            <div class="relative w-full max-w-sm items-center">
                                <!-- <Label class="font-bold">Tipo de conexión</Label>
                                <Select @update:modelValue="setPuertoDefPorConexion"
                                    :modelValue="ConexionBD.TipoConexion">
                                    <SelectTrigger class="w-[100%] mt-1 rounded-lg">
                                        <SelectValue placeholder="Selecciona el tipo de conexión" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectGroup>
                                            <SelectItem v-for="conexion in tipos_conexion" :key="conexion.id"
                                                :value="conexion.id">
                                                {{ conexion.etiqueta }}
                                            </SelectItem>
                                        </SelectGroup>
                                    </SelectContent>
                                </Select>
                                <Label class="text-balance text-muted-foreground">Selecciona el tipo de base de datos a
                                    la que te conectarás</Label> -->

                                    <Label class="font-bold">Tipo de conexión</Label>
                                    <h1 class="text-lg font-bold mt-2 mb-2">
                                        {{
                                            (tipos_conexion.find(t => t.id == ConexionBD.TipoConexion)?.etiqueta ||
                                        'Desconocido').toUpperCase()
                                        }}
                                    </h1>
                                    <Label class="text-balance text-muted-foreground">
                                Es el tipo de Base de datos 
                                    </Label>

                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 my-10">

                        <div class="items-center">
                            <Label class="font-bold">Nombre de la conexion</Label>
                            <Input type="text" placeholder="ej. test" v-model="ConexionBD.NombreConexion" />
                            <Label class="text-balance text-muted-foreground">Asigna un nombre descriptivo para
                                identificar fácilmente esta conexión</Label>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 my-10 gap-4" v-if="isMongo">
                        <div class="col-span-2 sm:col-span-2 md:col-span-1">
                            <Label class="font-bold">URI de MongoDB</Label>
                            <Input type="text" placeholder="mongodb://usuario:pass@host:puerto/bd"
                                v-model="ConexionBD.UriConexion" />
                            <Label class="text-balance text-muted-foreground">Ingresa la URI de conexión de
                                MongoDB</Label>
                        </div>
                    </div>
                    <div class="mongo" v-else :disabled>


                        <div class="grid grid-cols-2 my-10 gap-4">
                            <div class="col-span-2 sm:col-span-2 md:col-span-1">
                                <Label class="font-bold">Host</Label>
                                <Input type="text" placeholder="ej. 127.0.0.1 , ejemplo.base.com"
                                    v-model="ConexionBD.HostConexion" />
                                <Label class="text-balance text-muted-foreground">Ingresa el host de la base de
                                    datos</Label>
                            </div>
                            <div class="col-span-2 sm:col-span-2  md:mt-0 md:col-span-1 mt-5 ">
                                <Label class="font-bold">Puerto</Label>
                                <Input type="text" placeholder="ej. 3306" v-model="ConexionBD.PuertoConexion" />
                                <Label class="text-balance text-muted-foreground">Ingresa el puerto de la base de
                                    datos</Label>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 my-10 gap-4">
                            <div class="col-span-2 sm:col-span-2  md:mt-0 md:col-span-1">
                                <Label class="font-bold">Usuario</Label>
                                <Input type="text" placeholder="admin" v-model="ConexionBD.UsuarioConexion" />
                                <Label class="text-balance text-muted-foreground">Ingresa el nombre de usuario con
                                    permisos
                                    para acceder a la base de datos</Label>
                            </div>
                            <div class="col-span-2 sm:col-span-2  md:mt-0 md:col-span-1 mt-5">
                                <Label class="font-bold">Contraseña</Label>
                                <div class="flex w-full max-w-sm items-center gap-1.5">
                                    <Input :type="!showPassword ? 'password' : 'text'" placeholder="••••••••"
                                        v-model="ConexionBD.PassConexion" />
                                    <Button variant="ghost" size="icon" class="h-6 w-6"
                                        @click="showPassword = !showPassword">
                                        <Eye v-if="!showPassword" class="h-4 w-4" />
                                        <EyeOff v-else class="h-4 w-4" />
                                    </Button>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="grid grid-cols-1 my-10 gap-4">
                        <div class="col-span-2 sm:col-span-2 md:col-span-1">
                            <Label class="font-bold">Base de datos</Label>
                            <Input type="text" placeholder="dbtest" v-model="ConexionBD.BdConexion" />
                            <Label class="text-balance text-muted-foreground">Ingresa el nombre de la base de datos a la
                                que te conectarás</Label>
                        </div>



                    </div>
                    <div class="grid grid-cols-1 my-10 gap-4">
                        <div class="col-span-2 sm:col-span-2 md:col-span-1">
                            <Label class="font-bold">Estado</Label>
                            <Select v-model="ConexionBD.conexion_estado">
                                <SelectTrigger class="w-[100%] mt-1 rounded-lg">
                                    <SelectValue placeholder="Selecciona el estado de la conexión" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectGroup>
                                        <SelectItem value="Activo">Activo</SelectItem>
                                        <SelectItem value="Inactivo">Inactivo</SelectItem>
                                    </SelectGroup>
                                </SelectContent>
                            </Select>
                            <Label class="text-balance text-muted-foreground">Selecciona el estado de la
                                conexión</Label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-span-full gap-4 ">
                <div class="grid grid-cols-1 ">
                    <div class="col-span-1 ">
                        <Button class="cursor-pointer" :disabled="LoaderConexiones" @click="GuardarConexion">
                            <Save class="mr-1 h-4 w-4" />
                            Guardar
                        </Button>
                        <Button class="mx-4 cursor-pointer" :disabled="LoaderConexiones" variant="secondary"
                            @click="ProbarConexion">
                            <PlugZap class="mr-1 h-4 w-4" />
                            Probar conexión
                        </Button>

                        <Link href="/conexiones">
                        <Button class="cursor-pointer" variant="ghost">
                            <X class="mr-1 h-4 w-4" />
                            Cancelar
                        </Button>
                        </Link>

                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
