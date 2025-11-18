<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

interface Props {
    habitaciones: any[];
    estadosHabitaciones: any[];
    tiposHabitaciones: any[];
    reservasMensuales: any[];
    metodosPago: any[];
    ingresosMensuales: any[];
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

// Estadísticas rápidas
const stats = computed(() => {
    const totalHabitaciones = props.habitaciones.reduce((sum, h) => sum + (h.total || 0), 0);
    
    // Buscar habitaciones libres en los estados
    const habitacionesLibres = props.estadosHabitaciones
        .find(e => e.estado === 'libre')?.count || 0;
        
    const totalIngresos = props.ingresosMensuales.reduce((sum, i) => sum + (i.total || 0), 0);
    const totalReservas = props.reservasMensuales.reduce((sum, r) => sum + (r.total || 0), 0);

    return {
        totalHabitaciones,
        habitacionesLibres,
        totalIngresos,
        totalReservas
    };
});

// Datos para gráfica de estados de habitaciones
const estadosChartData = computed(() => {
    return props.estadosHabitaciones.map(item => ({
        estado: item.estado === 'Libre' ? 'Disponible' : item.estado,
        count: item.count,
        estadoOriginal: item.estado
    }));
});

// Nombres de meses para mejor visualización
const nombresMeses = [
    'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
    'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-6">
            <!-- Estadísticas rápidas -->
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg bg-white p-6 shadow-sm border border-sidebar-border/70 dark:bg-gray-800 dark:border-sidebar-border">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Habitaciones</p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ stats.totalHabitaciones }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm border border-sidebar-border/70 dark:bg-gray-800 dark:border-sidebar-border">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Disponibles</p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ stats.habitacionesLibres }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm border border-sidebar-border/70 dark:bg-gray-800 dark:border-sidebar-border">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Ingresos</p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-white">${{ stats.totalIngresos.toLocaleString() }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm border border-sidebar-border/70 dark:bg-gray-800 dark:border-sidebar-border">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Reservas</p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ stats.totalReservas }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficas principales - Solo 2 columnas ahora -->
            <div class="grid gap-6 lg:grid-cols-2">
                <!-- Gráfica de estados de habitaciones -->
                <div class="rounded-lg bg-white p-6 shadow-sm border border-sidebar-border/70 dark:bg-gray-800 dark:border-sidebar-border">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Estados de Habitaciones</h3>
                    <div class="space-y-4">
                        <div v-for="item in estadosChartData" :key="item.estado" class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="font-medium text-gray-700 dark:text-gray-300 capitalize">{{ item.estado }}</span>
                                <span class="text-gray-500 dark:text-gray-400">{{ item.count }} habitaciones</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                                <div 
                                    class="h-2.5 rounded-full"
                                    :class="{
                                        'bg-green-500': item.estadoOriginal === 'Libre',
                                        'bg-blue-500': item.estado === 'Ocupada',
                                        'bg-red-500': item.estado === 'Mantenimiento',
                                        'bg-gray-500': !['Libre', 'Ocupada', 'Mantenimiento'].includes(item.estadoOriginal)
                                    }"
                                    :style="`width: ${(item.count / stats.totalHabitaciones) * 100}%`"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráfica de métodos de pago -->
                <div class="rounded-lg bg-white p-6 shadow-sm border border-sidebar-border/70 dark:bg-gray-800 dark:border-sidebar-border">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Métodos de Pago</h3>
                    <div class="space-y-4">
                        <div v-for="metodo in metodosPago" :key="metodo.metodo_pago" class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="font-medium text-gray-700 dark:text-gray-300">{{ metodo.metodo_pago }}</span>
                                <span class="text-gray-500 dark:text-gray-400">{{ metodo.total }} transacciones</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                                <div 
                                    class="bg-yellow-500 h-2.5 rounded-full" 
                                    :style="`width: ${(metodo.total / Math.max(...metodosPago.map(m => m.total))) * 100}%`"
                                ></div>
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                Total: ${{ metodo.monto_total.toLocaleString() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráfica de reservas mensuales -->
            <div class="rounded-lg bg-white p-6 shadow-sm border border-sidebar-border/70 dark:bg-gray-800 dark:border-sidebar-border">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Reservas e Ingresos Mensuales</h3>
                <div class="space-y-6">
                    <div v-for="(mesData, index) in reservasMensuales" :key="index" class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="font-medium text-gray-700 dark:text-gray-300">
                                {{ nombresMeses[mesData.mes - 1] || `Mes ${mesData.mes}` }}
                            </span>
                            <span class="text-gray-500 dark:text-gray-400">
                                {{ mesData.total }} reservas - ${{ (mesData.ingresos || 0).toLocaleString() }}
                            </span>
                        </div>
                        <div class="flex space-x-1 h-4">
                            <div 
                                class="bg-blue-500 rounded-l" 
                                :style="`width: ${(mesData.total / Math.max(...reservasMensuales.map(r => r.total))) * 50}%`"
                                :title="`Reservas: ${mesData.total}`"
                            ></div>
                            <div 
                                class="bg-green-500 rounded-r" 
                                :style="`width: ${((mesData.ingresos || 0) / Math.max(...reservasMensuales.map(r => r.ingresos || 0))) * 50}%`"
                                :title="`Ingresos: $${(mesData.ingresos || 0).toLocaleString()}`"
                            ></div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-center mt-4 space-x-4 text-xs text-gray-500 dark:text-gray-400">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded mr-1"></div>
                        <span>Reservas</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded mr-1"></div>
                        <span>Ingresos</span>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>