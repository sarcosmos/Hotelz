<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { Plus, FileText, Download, BarChart3, Users, Calendar } from 'lucide-vue-next';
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
        title: 'Reportes',
        href: '/reporte',
    },
];

interface Reporte {
    id: number;
    nombre: string;
    tipo: string;
    fecha_inicio: string;
    fecha_fin: string;
    created_at: string;
    usuario?: {
        name: string;
    };
}

interface Props {
    reportes: {
        data: Reporte[];
        links: any[];
        current_page: number;
        last_page: number;
    };
    tipos: { [key: string]: string };
}

const props = defineProps<Props>();

const getRoute = (name: string, params?: any) => {
    if (typeof window !== 'undefined' && (window as any).route) {
        // Si params es un objeto, extrae id y tipo
        if (params && typeof params === 'object') {
            return (window as any).route(name, params.id, params.tipo);
        }
        return (window as any).route(name, params);
    }
    
    const routes: { [key: string]: string | Function } = {
        'reportes.create': '/reporte/create',
        'reportes.exportar-pdf': (id: any, tipo: any) => `/reporte/${id}/exportar-pdf/${tipo}`,
        'reportes.index': '/reporte',
    };
    
    if (typeof routes[name] === 'function') {
        // Si params es un objeto, pasa los valores individualmente
        if (params && typeof params === 'object') {
            return routes[name](params.id, params.tipo);
        }
        return routes[name](params);
    }
    
    return routes[name] || '#';
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('es-ES');
};

const formatDateTime = (dateString: string) => {
    return new Date(dateString).toLocaleString('es-ES');
};

const getTipoNombre = (tipo: string) => {
    return props.tipos[tipo] || tipo;
};

const getTipoColor = (tipo: string) => {
    const colors: { [key: string]: string } = {
        ventas: 'bg-green-100 text-green-800 border-green-200',
        ocupacion: 'bg-blue-100 text-blue-800 border-blue-200',
        contable: 'bg-purple-100 text-purple-800 border-purple-200',
        clientes: 'bg-orange-100 text-orange-800 border-orange-200',
    };
    return colors[tipo] || 'bg-gray-100 text-gray-800 border-gray-200';
};

const descargarPDF = (reporteId: number, tipo: string) => {
    window.open(getRoute('reportes.exportar-pdf', { id: reporteId, tipo }), '_blank');
};

// Contadores para las tarjetas
const getReportCountByType = (tipo: string) => {
    return props.reportes.data.filter(r => r.tipo === tipo).length;
};
</script>

<template>
    <Head title="Reportes" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Reportes del Sistema</h1>
                    <p class="text-gray-600">Genera y gestiona reportes de tu hotel</p>
                </div>
                <Link :href="getRoute('reportes.create')">
                    <Button class="bg-blue-600 hover:bg-blue-700">
                        <Plus class="w-4 h-4 mr-2" />
                        Generar Reporte
                    </Button>
                </Link>
            </div>

            <!-- Tarjetas de resumen -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                    <div class="flex items-center">
                        <FileText class="w-8 h-8 text-blue-600 mr-3" />
                        <div>
                            <p class="text-sm font-semibold text-blue-800">Total Reportes</p>
                            <p class="text-2xl font-bold text-blue-600">{{ reportes.data.length }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                    <div class="flex items-center">
                        <BarChart3 class="w-8 h-8 text-green-600 mr-3" />
                        <div>
                            <p class="text-sm font-semibold text-green-800">Reportes de Ventas</p>
                            <p class="text-2xl font-bold text-green-600">
                                {{ getReportCountByType('ventas') }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                    <div class="flex items-center">
                        <Calendar class="w-8 h-8 text-purple-600 mr-3" />
                        <div>
                            <p class="text-sm font-semibold text-purple-800">Reportes de Ocupación</p>
                            <p class="text-2xl font-bold text-purple-600">
                                {{ getReportCountByType('ocupacion') }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-orange-50 p-4 rounded-lg border border-orange-200">
                    <div class="flex items-center">
                        <Users class="w-8 h-8 text-orange-600 mr-3" />
                        <div>
                            <p class="text-sm font-semibold text-orange-800">Reportes de Clientes</p>
                            <p class="text-2xl font-bold text-orange-600">
                                {{ getReportCountByType('clientes') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-200">
                    <div class="flex items-center">
                        <FileText class="w-8 h-8 text-indigo-600 mr-3" />
                        <div>
                            <p class="text-sm font-semibold text-indigo-800">Reportes Contables</p>
                            <p class="text-2xl font-bold text-indigo-600">
                                {{ getReportCountByType('contable') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de reportes -->
            <div class="bg-white rounded-lg shadow border">
                <Table>
                    <TableCaption>Historial de Reportes Generados</TableCaption>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="font-semibold">Nombre del Reporte</TableHead>
                            <TableHead class="font-semibold">Tipo</TableHead>
                            <TableHead class="font-semibold">Período</TableHead>
                            <TableHead class="font-semibold">Generado por</TableHead>
                            <TableHead class="font-semibold">Fecha Generación</TableHead>
                            <TableHead class="text-center font-semibold">Acciones</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="reporte in reportes.data" :key="reporte.id" class="hover:bg-gray-50">
                            <TableCell class="font-medium text-gray-900">
                                <div class="flex items-center">
                                    <FileText class="w-4 h-4 text-gray-400 mr-2" />
                                    {{ reporte.nombre }}
                                </div>
                            </TableCell>
                            <TableCell>
                                <span :class="['px-3 py-1 text-xs font-medium rounded-full border', getTipoColor(reporte.tipo)]">
                                    {{ getTipoNombre(reporte.tipo) }}
                                </span>
                            </TableCell>
                            <TableCell class="text-sm text-gray-600">
                                <div class="flex flex-col">
                                    <span>Del {{ formatDate(reporte.fecha_inicio) }}</span>
                                    <span>al {{ formatDate(reporte.fecha_fin) }}</span>
                                </div>
                            </TableCell>
                            <TableCell class="text-sm text-gray-600">
                                {{ reporte.usuario?.name || 'Sistema' }}
                            </TableCell>
                            <TableCell class="text-sm text-gray-600">
                                {{ formatDateTime(reporte.created_at) }}
                            </TableCell>
                            <TableCell>
                                <div class="flex justify-center">
                                    <Button 
                                        size="sm" 
                                        class="bg-red-500 hover:bg-red-600 text-white"
                                        @click="descargarPDF(reporte.id, reporte.tipo)"
                                    >
                                        <Download class="w-3 h-3 mr-1" />
                                        PDF
                                    </Button>
                                </div>
                            </TableCell>
                        </TableRow>

                        <TableRow v-if="reportes.data.length === 0">
                            <TableCell colspan="6" class="text-center py-12 text-gray-500">
                                <FileText class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                                <p class="text-lg font-medium text-gray-600">No hay reportes generados aún</p>
                                <p class="text-sm text-gray-500 mb-4">Comienza generando tu primer reporte</p>
                                <Link :href="getRoute('reportes.create')" class="inline-block">
                                    <Button class="bg-blue-600 hover:bg-blue-700">
                                        <Plus class="w-4 h-4 mr-2" />
                                        Generar Reporte
                                    </Button>
                                </Link>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>

                <!-- Paginación -->
                <div v-if="reportes.data.length > 0" class="px-6 py-4 border-t bg-gray-50">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="text-sm text-gray-600">
                            Mostrando {{ reportes.data.length }} de {{ reportes.total || 'varios' }} reportes
                        </div>
                        <div class="flex gap-1">
                            <Link
                                v-for="link in reportes.links"
                                :key="link.label"
                                :href="link.url || '#'"
                                class="px-3 py-2 text-sm border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                                :class="{
                                    'bg-blue-500 text-white border-blue-500 hover:bg-blue-600': link.active,
                                    'text-gray-400 cursor-not-allowed bg-gray-100': !link.url,
                                    'text-gray-700': !link.active && link.url
                                }"
                                v-html="link.label"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>