<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import { Download, Filter, BarChart3 } from 'lucide-vue-next';
import {
    Table,
    TableBody,
    TableCaption,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/components/ui/table"
import { ref, watch } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Libro Diario',
        href: '/libroDiario',
    },
];

const page = usePage()

interface LibroDiario {
    id: number;
    fecha: string;
    cuenta: string;
    descripcion: string;
    tipo: string;
    monto: number;
    referencia: string;
    modulo_origen: string;
    created_at: string;
    updated_at: string;
}

interface Props {
    registros: {
        data: LibroDiario[];
        links: any[];
        current_page: number;
        last_page: number;
        from: number;
        to: number;
        total: number;
    };
    filters: {
        fecha_inicio?: string;
        fecha_fin?: string;
        cuenta?: string;
        tipo?: string;
    };
    totales: {
        debe: number;
        haber: number;
        diferencia: number;
    };
    cuentas: string[];
}

const props = defineProps<Props>();

// Reactive filters
const filters = ref({
    fecha_inicio: props.filters.fecha_inicio || '',
    fecha_fin: props.filters.fecha_fin || '',
    cuenta: props.filters.cuenta || '',
    tipo: props.filters.tipo || '',
});

// Función helper para rutas
const getRoute = (name: string, params?: any) => {
    if (typeof window !== 'undefined' && (window as any).route) {
        return (window as any).route(name, params);
    }
    const routes: { [key: string]: string | Function } = {
        'libro-diario.index': '/libroDiario',
        'libro-diario.exportar-pdf': '/libroDiario/exportar-pdf',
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
    return new Intl.NumberFormat('es-ES', {
        style: 'currency',
        currency: 'COP',
        minimumFractionDigits: 2,
    }).format(amount);
};

// Clases para los tipos (debe/haber)
const getTipoClass = (tipo: string) => {
    const classes: { [key: string]: string } = {
        debe: 'bg-red-100 text-red-800 border-red-200',
        haber: 'bg-green-100 text-green-800 border-green-200',
    };
    return classes[tipo] || 'bg-gray-100 text-gray-800 border-gray-200';
};

// Función para buscar con filtros
const buscar = () => {
    router.get(getRoute('libro-diario.index'), filters.value, {
        preserveState: true,
        replace: true,
    });
};

// Función para limpiar filtros
const limpiarFiltros = () => {
    filters.value = {
        fecha_inicio: '',
        fecha_fin: '',
        cuenta: '',
        tipo: '',
    };
    buscar();
};

// Watch para búsqueda automática cuando cambian los filtros
watch(filters, () => {
    // Usamos debounce para no hacer muchas peticiones
    setTimeout(buscar, 500);
}, { deep: true });

// Función para exportar a PDF
const exportarPDF = () => {
    const params = new URLSearchParams();
    if (filters.value.fecha_inicio) params.append('fecha_inicio', filters.value.fecha_inicio);
    if (filters.value.fecha_fin) params.append('fecha_fin', filters.value.fecha_fin);
    if (filters.value.cuenta) params.append('cuenta', filters.value.cuenta);
    if (filters.value.tipo) params.append('tipo', filters.value.tipo);
    
    window.open(`${getRoute('libro-diario.exportar-pdf')}?${params.toString()}`, '_blank');
};
</script>

<template>
    <Head title="Libro Diario" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Header con botones y filtros -->
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center gap-4">
                    <h1 class="text-2xl font-bold text-gray-800">Libro Diario</h1>
                </div>
                
                <div class="flex gap-2">
                    <!-- Botón para exportar PDF -->
                    <Button 
                        class="bg-blue-500 hover:bg-blue-600"
                        @click="exportarPDF"
                    >
                        <Download class="w-4 h-4 mr-2" />
                        Exportar PDF
                    </Button>
                </div>
            </div>

            <!-- Filtros -->
            <div class="bg-white p-4 rounded-lg shadow border">
                <div class="flex items-center gap-2 mb-4">
                    <Filter class="w-4 h-4 text-gray-600" />
                    <h3 class="font-semibold text-gray-700">Filtros</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Cuenta -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cuenta</label>
                        <select
                            v-model="filters.cuenta"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="">Todas las cuentas</option>
                            <option 
                                v-for="cuenta in props.cuentas" 
                                :key="cuenta" 
                                :value="cuenta"
                            >
                                {{ cuenta }}
                            </option>
                        </select>
                    </div>

                    <!-- Tipo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
                        <select
                            v-model="filters.tipo"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="">Todos los tipos</option>
                            <option value="debe">Debe</option>
                            <option value="haber">Haber</option>
                        </select>
                    </div>
                </div>

                <!-- Botón limpiar filtros -->
                <div class="flex justify-end mt-4">
                    <Button 
                        type="button" 
                        variant="outline" 
                        @click="limpiarFiltros"
                        class="text-gray-600 border-gray-300"
                    >
                        Limpiar Filtros
                    </Button>
                </div>
            </div>

            <!-- Resumen de totales -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                    <h3 class="text-sm font-semibold text-red-800 mb-1">Total Debe</h3>
                    <p class="text-2xl font-bold text-red-600">{{ formatCurrency(props.totales.debe) }}</p>
                </div>
                
                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                    <h3 class="text-sm font-semibold text-green-800 mb-1">Total Haber</h3>
                    <p class="text-2xl font-bold text-green-600">{{ formatCurrency(props.totales.haber) }}</p>
                </div>
                
                <div 
                    :class="[
                        'p-4 rounded-lg border',
                        props.totales.diferencia === 0 
                            ? 'bg-blue-50 border-blue-200' 
                            : 'bg-yellow-50 border-yellow-200'
                    ]"
                >
                    <h3 
                        :class="[
                            'text-sm font-semibold mb-1',
                            props.totales.diferencia === 0 ? 'text-blue-800' : 'text-yellow-800'
                        ]"
                    >
                        Diferencia
                    </h3>
                    <p 
                        :class="[
                            'text-2xl font-bold',
                            props.totales.diferencia === 0 ? 'text-blue-600' : 'text-yellow-600'
                        ]"
                    >
                        {{ formatCurrency(props.totales.diferencia) }}
                    </p>
                    <p 
                        v-if="props.totales.diferencia !== 0" 
                        class="text-xs text-yellow-600 mt-1"
                    >
                        Los totales no cuadran
                    </p>
                </div>
            </div>

            <!-- Tabla de registros -->
            <div class="bg-white rounded-lg shadow">
                <Table>
                    <TableCaption>
                        Registros del Libro Diario 
                        <span v-if="props.registros.total > 0">
                            - Mostrando {{ props.registros.from }} a {{ props.registros.to }} de {{ props.registros.total }} registros
                        </span>
                    </TableCaption>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="text-center">Fecha</TableHead>
                            <TableHead class="text-center">Cuenta</TableHead>
                            <TableHead class="text-center">Descripción</TableHead>
                            <TableHead class="text-center">Referencia</TableHead>
                            <TableHead class="text-center">Tipo</TableHead>
                            <TableHead class="text-center">Monto</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="registro in props.registros.data" :key="registro.id"> 
                            <TableCell class="text-center">{{ formatDate(registro.fecha) }}</TableCell>
                            <TableCell class="text-center font-medium">{{ registro.cuenta }}</TableCell>
                            <TableCell class="text-left max-w-md">
                                <div class="truncate" :title="registro.descripcion">
                                    {{ registro.descripcion }}
                                </div>
                                <div v-if="registro.modulo_origen" class="text-xs text-gray-500">
                                    Módulo: {{ registro.modulo_origen }}
                                </div>
                            </TableCell>
                            <TableCell class="text-center text-sm text-gray-600">
                                {{ registro.referencia || '-' }}
                            </TableCell>
                            <TableCell class="text-center">
                                <span 
                                    :class="getTipoClass(registro.tipo)" 
                                    class="px-2 py-1 text-xs font-medium rounded-full border"
                                >
                                    {{ registro.tipo.toUpperCase() }}
                                </span>
                            </TableCell>
                            <TableCell class="text-center font-semibold">
                                {{ formatCurrency(registro.monto) }}
                            </TableCell>
                        </TableRow>

                        <!-- Mensaje cuando no hay registros -->
                        <TableRow v-if="props.registros.data.length === 0">
                            <TableCell colspan="6" class="text-center py-8 text-gray-500">
                                No se encontraron registros para los filtros seleccionados.
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>

                <!-- Paginación -->
                <div class="px-6 py-4 border-t">
                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-600">
                            Página {{ props.registros.current_page }} de {{ props.registros.last_page }}
                        </div>
                        <div class="flex gap-1">
                            <Link
                                v-for="link in props.registros.links"
                                :key="link.label"
                                :href="link.url || '#'"
                                class="px-3 py-1 text-sm border rounded hover:bg-gray-50"
                                :class="{
                                    'bg-blue-500 text-white border-blue-500': link.active,
                                    'text-gray-400 cursor-not-allowed': !link.url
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