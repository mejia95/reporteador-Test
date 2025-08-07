<script setup lang="ts">
    import NavFooter from '@/components/NavFooter.vue';
    import NavMain from '@/components/NavMain.vue';
    //import NavUser from '@/components/NavUser.vue';
    import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
    import { type NavItem } from '@/types';
    import { Link, usePage } from '@inertiajs/vue3';
    import { BookOpen, Folder, LayoutGrid, SquareTerminal, FileText, UsersRound,Cog } from 'lucide-vue-next';
    import AppLogo from './AppLogo.vue';
    import NavUser from './NavUser.vue';

    const page = usePage();
    const usuario = page.props.usuario;
    const mainNavItems: NavItem[] = [

        {
            title: 'Configuración',
            url: '#',
            icon: Cog,
            isActive: true,
            items: [
                {
                    title: 'Conexiones BD',
                    url: '/conexiones',
                },
                {
                    title: 'Reportes',
                    url: '/configuraciones/reportes',
                },

            ],
        }, {
            title: 'Reportes',
            url: '#',
            icon: FileText,
            isActive: true,
            items: [
                {
                    title: 'Consult. Internos',
                    url: '/reportes/internos',
                },

            ],
        },
        {
            title: 'Usuarios',
            url: '#',
            icon: UsersRound,
            isActive: true,
            items: [
                {
                    title: 'Usuarios',
                    url: '/usuarios',
                },

            ],
        },
    ];


    const footerNavItems: NavItem[] = [
        {
            title: 'Github Repo',
            href: 'https://github.com/laravel/vue-starter-kit',
            icon: Folder,
        },
        {
            title: 'Documentation',
            href: 'https://laravel.com/docs/starter-kits#vue',
            icon: BookOpen,
        },


    ];


</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('conexiones')">
                        <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>

        </SidebarHeader>
        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>
        <SidebarFooter>
            <NavUser :usuario="usuario" />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
