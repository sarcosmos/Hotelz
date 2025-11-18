<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Plus, Pencil, Trash } from 'lucide-vue-next';

interface Props {
    reservas: any;
    clientes: any[];
    estados: any;
    filters: {
        cliente_id?: string;
        estado?: string;
        fecha_desde?: string;
        fecha_hasta?: string;
    };
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Reservas',
        href: '/reserva',
    },
];

// Función helper para rutas - CORREGIDA
const getRoute = (name: string, params?: any) => {
    // Intenta usar window.route si existe (después de instalar Ziggy)
    if (typeof window !== 'undefined' && (window as any).route) {
        return (window as any).route(name, params);
    }
    // Fallback a URLs directas - CORREGIDAS LAS RUTAS
    const routes: { [key: string]: any } = {
        'reservas.create': '/reserva/create',
        'reservas.index': '/reserva',
        'reservas.edit': (id: any) => `/reserva/${id}/edit`, // CORREGIDO: sin "s"
        'reservas.destroy': (id: any) => `/reserva/${id}`,   // CORREGIDO: sin "s"
    };
    
    // Si es una función (como para editar), ejecutarla con los parámetros
    if (typeof routes[name] === 'function') {
        return routes[name](params);
    }
    
    return routes[name] || '#';
};

// Función para eliminar reserva
const deleteReserva = (reservaId: number) => {
    if (confirm('¿Estás seguro de que quieres eliminar esta reserva?')) {
        router.delete(getRoute('reservas.destroy', reservaId));
    }
};

// Badge styles por estado
const getStatusBadgeVariant = (estado: string) => {
    const variants: any = {
        pendiente: 'secondary',
        confirmada: 'default',
        activa: 'default',
        completada: 'success',
        cancelada: 'destructive',
    };
    return variants[estado] || 'secondary';
};

// Formatear fecha
const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('es-ES');
};
</script>

<template>
    <Head title="Reservas" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Gestión de Reservas</h1>
                </div>
                <!-- USANDO LINK Y getRoute COMO EN CLIENTES -->
                <Link :href="getRoute('reservas.create')">
                    <Button>
                        <Plus class="w-4 h-4 mr-2" />
                        Nueva Reserva
                    </Button>
                </Link>
            </div>

            <!-- Lista de Reservas -->
            <Card>
                <CardHeader>
                    <CardTitle>Lista de Reservas</CardTitle>
                    <CardDescription>
                        Reservas recientes del sistema
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead class="text-center">Cliente</TableHead>
                                <TableHead class="text-center">Habitación</TableHead>
                                <TableHead class="text-center">Fecha Inicio</TableHead>
                                <TableHead class="text-center">Fecha Fin</TableHead>
                                <TableHead class="text-center">Total</TableHead>
                                <TableHead class="text-center">Estado</TableHead>
                                <TableHead class="text-center">Acciones</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="reserva in reservas.data" :key="reserva.id">
                                <TableCell class="text-center">
                                    {{ reserva.cliente?.nombre }}
                                </TableCell>
                                <TableCell class="text-center">
                                    {{ reserva.habitacion?.numero }}
                                </TableCell>
                                <TableCell class="text-center">
                                    {{ formatDate(reserva.fecha_inicio) }}
                                </TableCell>
                                <TableCell class="text-center">
                                    {{ formatDate(reserva.fecha_fin) }}
                                </TableCell>
                                <TableCell class="text-center">
                                    ${{ Number(reserva.total).toLocaleString() }}
                                </TableCell>
                                <TableCell class="text-center">
                                    <Badge :variant="getStatusBadgeVariant(reserva.estado)">
                                        {{ estados[reserva.estado] }}
                                    </Badge>
                                </TableCell>
                                <TableCell class="text-center">
                                    <div class="flex justify-center gap-2">
                                        <!-- USANDO LINK Y getRoute PARA EDITAR - CORREGIDO -->
                                        <Link :href="getRoute('reservas.edit', reserva.id)">
                                            <Button variant="outline" size="sm">
                                                <Pencil class="w-3 h-3 mr-1" />
                                                Editar
                                            </Button>
                                        </Link>
                                        <Button 
                                            variant="destructive" 
                                            size="sm"
                                            @click="deleteReserva(reserva.id)"
                                        >
                                            <Trash class="w-3 h-3 mr-1" />
                                            Eliminar
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="reservas.data.length === 0">
                                <TableCell colspan="7" class="text-center py-8 text-muted-foreground">
                                    No se encontraron reservas
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>

                    <!-- Paginación -->
                    <div class="mt-4 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            Mostrando página {{ reservas.current_page }} de {{ reservas.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="!reservas.prev_page_url"
                                :href="reservas.prev_page_url"
                            >
                                Anterior
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="!reservas.next_page_url"
                                :href="reservas.next_page_url"
                            >
                                Siguiente
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>