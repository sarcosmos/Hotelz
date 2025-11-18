<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Download } from 'lucide-vue-next';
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
        title: 'Facturas',
        href: '/factura',
    },
];

interface Factura {
    id: number;
    reserva_id: number;
    fecha_emision: string;
    subtotal: number;
    impuestos: number;
    total: number;
    metodo_pago: string;
    estado: string;
    created_at: string;
    updated_at: string;
    reserva?: {
        id: number;
    };
}

interface Props {
    facturas: {
        data: Factura[];
        links: any[];
        current_page: number;
        last_page: number;
        from: number;
        to: number;
        total: number;
    };
}

const props = defineProps<Props>();

// Función helper para rutas
const getRoute = (name: string, params?: any) => {
    if (typeof window !== 'undefined' && (window as any).route) {
        return (window as any).route(name, params);
    }
    const routes: { [key: string]: string | Function } = {
        'facturas.create': '/factura/create',
        'facturas.index': '/factura',
        'facturas.pdf': (id: any) => `/factura/${id}/pdf`,
    };
    
    if (typeof routes[name] === 'function') {
        return routes[name](params);
    }
    
    return routes[name] || '#';
};

// Formatear fecha
const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('es-ES');
};

// Formatear moneda 
const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('es-CO', {
        style: 'currency',
        currency: 'COP',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(amount);
};

// Clases para los estados
const getEstadoClass = (estado: string) => {
    const classes: { [key: string]: string } = {
        pendiente: 'bg-yellow-100 text-yellow-800 border-yellow-200',
        pagada: 'bg-green-100 text-green-800 border-green-200',
        cancelada: 'bg-red-100 text-red-800 border-red-200',
    };
    return classes[estado] || 'bg-gray-100 text-gray-800 border-gray-200';
};

// Función para descargar PDF
const descargarPDF = (facturaId: number) => {
    window.open(getRoute('facturas.pdf', facturaId), '_blank');
};
</script>

<template>
    <Head title="Facturas" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Boton para crear factura -->
            <div>
                <Link :href="getRoute('facturas.create')">
                    <Button>Crear Factura</Button>
                </Link>
            </div>

            <!-- Tabla de facturas -->
            <div>
                <Table>
                    <TableCaption>Lista de Facturas</TableCaption>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="text-center">Reserva ID</TableHead>
                            <TableHead class="text-center">Fecha Emisión</TableHead>
                            <TableHead class="text-center">Subtotal</TableHead>
                            <TableHead class="text-center">Impuestos</TableHead>
                            <TableHead class="text-center">Total</TableHead>
                            <TableHead class="text-center">Método Pago</TableHead>
                            <TableHead class="text-center">Estado</TableHead>
                            <TableHead class="text-center">Acciones</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="factura in props.facturas.data" :key="factura.id"> 
                            <TableCell class="text-center">#{{ factura.reserva_id }}</TableCell>
                            <TableCell class="text-center">{{ formatDate(factura.fecha_emision) }}</TableCell>
                            <TableCell class="text-center">{{ formatCurrency(factura.subtotal) }}</TableCell>
                            <TableCell class="text-center">{{ formatCurrency(factura.impuestos) }}</TableCell>
                            <TableCell class="text-center font-semibold">{{ formatCurrency(factura.total) }}</TableCell>
                            <TableCell class="text-center capitalize">{{ factura.metodo_pago.replace('_', ' ') }}</TableCell>
                            <TableCell class="text-center">
                                <span 
                                    :class="getEstadoClass(factura.estado)" 
                                    class="px-2 py-1 text-xs font-medium rounded-full border"
                                >
                                    {{ factura.estado }}
                                </span>
                            </TableCell>
                            <TableCell>
                                <div class="flex justify-center items-center gap-1">
                                    <!-- SOLO BOTÓN DE DESCARGAR PDF -->
                                    <Button 
                                        size="sm" 
                                        class="bg-blue-500 hover:bg-blue-600"
                                        @click="descargarPDF(factura.id)"
                                    >
                                        <Download class="w-3 h-3 mr-1" />
                                        PDF
                                    </Button>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>

    </AppLayout>
</template>