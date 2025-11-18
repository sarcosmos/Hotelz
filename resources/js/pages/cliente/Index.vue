<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import { Check, Trash, Pencil } from 'lucide-vue-next';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert'
import {
    Table,
    TableBody,
    TableCaption,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/components/ui/table"

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Clientes',
        href: '/cliente',
    },
];

const page = usePage()

const handleDelete = (id: number) => {
    if(confirm('¿Estás seguro de eliminar el cliente?')){
        router.delete(`/cliente/${id}`); // Cambiado: usar URL directa
    }
}

interface Cliente{
    id: number,
    nombre: string,
    documento: number,
    correo: string,
    telefono: number,
    direccion: string,
}

interface Props{
    clientes: Cliente[];
}

const props = defineProps<Props>();

// Función helper para rutas
const getRoute = (name: string, params?: any) => {
    // Intenta usar window.route si existe (después de instalar Ziggy)
    if (typeof window !== 'undefined' && (window as any).route) {
        return (window as any).route(name, params);
    }
    // Fallback a URLs directas
    const routes: { [key: string]: string } = {
        'clientes.create': '/cliente/create',
        'clientes.index': '/cliente',
        'clientes.edit': (id: any) => `/cliente/${id}/edit`,
        'cliente.destroy': (id: any) => `/cliente/${id}`, // Agregar esta ruta
    };
    
    // Si es una función (como para editar), ejecutarla con los parámetros
    if (typeof routes[name] === 'function') {
        return routes[name](params);
    }
    
    return routes[name] || '#';
};
</script>

<template>
    <Head title="Clientes" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Boton para crear cliente -->
            <div>
                <Link :href="getRoute('clientes.create')"><Button>Crear Cliente</Button></Link>
            </div>
            <!-- Tabla de clientes -->
            <div>
                <Table>
                    <TableCaption>Lista de Clientes</TableCaption>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="text-center">Nombre</TableHead>
                            <TableHead class="text-center">Documento</TableHead>
                            <TableHead class="text-center">Correo</TableHead>
                            <TableHead class="text-center">Telefono</TableHead>
                            <TableHead class="text-center">Dirección</TableHead>
                            <TableHead class="text-center">Acción</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="cliente in props.clientes" :key="cliente.id"> 
                            <TableCell class="text-center">{{ cliente.nombre }}</TableCell>
                            <TableCell class="text-center">{{ cliente.documento }}</TableCell>
                            <TableCell class="text-center">{{ cliente.correo }}</TableCell>
                            <TableCell class="text-center">{{ cliente.telefono }}</TableCell>
                            <TableCell class="text-center">{{ cliente.direccion }}</TableCell>
                            <TableCell>
                                <div class="flex justify-center items-center gap-1">
                                    <!-- BOTON DE BORRAR -->
                                    <Button size="sm" class="bg-red-500 hover:bg-red-600" @click="handleDelete(cliente.id)">
                                        <Trash class="w-3 h-3 mr-1" />
                                        Borrar
                                    </Button>
                                    <!-- BOTON DE EDITAR -->
                                    <Link :href="getRoute('clientes.edit', cliente.id)"> 
                                        <Button size="sm" class="bg-yellow-500 hover:bg-yellow-600">
                                            <Pencil class="w-3 h-3 mr-1" />
                                            Editar
                                        </Button>
                                    </Link>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>
        <!-- Alerta http 200 -->
        <div v-if="$page.props.flash?.message" class="grid w-full max-w-xl items-start gap-4">
            <Alert class="bg-green-500">
                <Check class="h-4 w-4" />
                <AlertTitle>Notificación</AlertTitle>
                <AlertDescription>
                    {{ $page.props.flash.message }}
                </AlertDescription>
            </Alert>
        </div>
    </AppLayout>
</template>