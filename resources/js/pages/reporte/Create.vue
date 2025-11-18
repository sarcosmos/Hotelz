<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { ArrowLeft, FileText, BarChart3, TrendingUp, Users, Calculator, Building, CreditCard } from 'lucide-vue-next';
import { ref, computed, reactive } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Reportes',
        href: '/reporte',
    },
    {
        title: 'Generar Reporte',
        href: '/reporte/create',
    },
];

interface Props {
    tipos: { [key: string]: string };
}

const props = defineProps<Props>();

const form = reactive({
    tipo_reporte: 'ventas',
    fecha_inicio: new Date().toISOString().split('T')[0],
    fecha_fin: new Date().toISOString().split('T')[0],
});

const processing = ref(false);

// CORRECCIÓN: Función para obtener la ruta
const getRoute = (name: string, params?: any) => {
    if (typeof window !== 'undefined' && (window as any).route) {
        return (window as any).route(name, params);
    }
    const routes: { [key: string]: string | Function } = {
        'reportes.generar-ventas': '/reporte/ventas',
        'reportes.generar-ocupacion': '/reporte/ocupacion',
        'reportes.generar-clientes': '/reporte/clientes',
        'reportes.generar-contable': '/reporte/contable',
        'reportes.index': '/reporte',
    };
    
    if (typeof routes[name] === 'function') {
        return routes[name](params);
    }
    
    return routes[name] || '#';
};

const generarReporte = () => {
    processing.value = true;
    
    const routeName = `reportes.generar-${form.tipo_reporte}`;
    
    // CORRECCIÓN: Usar getRoute en lugar de route
    router.post(getRoute(routeName), form, {
        preserveScroll: true,
        onFinish: () => {
            processing.value = false;
        },
        onError: (errors) => {
            console.error('Error generando reporte:', errors);
        }
    });
};

const cancelar = () => {
    router.visit('/reporte'); 
};

// Información detallada de cada tipo de reporte BASADA EN TUS DATOS
const reporteInfo = computed(() => {
    const info: { [key: string]: { 
        icon: any, 
        description: string, 
        features: string[],
        color: string 
    } } = {
        ventas: {
            icon: CreditCard,
            description: 'Analiza facturas, métodos de pago y estados de las transacciones',
            features: [
                'Facturas por fecha de emisión',
                'Subtotal, impuestos y totales',
                'Métodos de pago (efectivo, tarjeta, transferencia)',
                'Estados: pagado o pendiente',
                'Análisis de tendencias de ventas'
            ],
            color: 'green'
        },
        ocupacion: {
            icon: Building,
            description: 'Evalúa ocupación de las 12 habitaciones por tipo y estado',
            features: [
                'Estados: Disponible, Ocupada, Mantenimiento',
                'Tipos: Individual, Doble, Suite, Familiar',
                'Reservas por período',
                'Total de ingresos por ocupación',
                'Tasa de ocupación por tipo de habitación'
            ],
            color: 'blue'
        },
        contable: {
            icon: Calculator,
            description: 'Reporte financiero con movimientos del libro diario',
            features: [
                'Asientos contables por fecha',
                'Movimientos débito y crédito',
                'Análisis por cuentas contables',
                'Balances y conciliaciones',
                'Estados financieros resumidos'
            ],
            color: 'purple'
        },
        clientes: {
            icon: Users,
            description: 'Estadísticas de clientes registrados en el sistema',
            features: [
                'Datos demográficos: Nombre, Documento',
                'Información de contacto: Correo, Teléfono',
                'Ubicación por Dirección',
                'Historial de reservas y consumo',
                'Segmentación por frecuencia de visita'
            ],
            color: 'orange'
        }
    };
    return info[form.tipo_reporte] || info.ventas;
});

// CORRECCIÓN: Función para obtener el icono correcto para cada tipo
const getTipoIcon = (tipo: string) => {
    const icons: { [key: string]: any } = {
        ventas: CreditCard,
        ocupacion: Building,
        contable: Calculator,
        clientes: Users,
    };
    return icons[tipo] || FileText;
};
</script>

<template>
    <Head title="Generar Reporte" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4 max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Button 
                    variant="outline" 
                    size="sm"
                    type="button"
                    @click="cancelar"
                >
                    <ArrowLeft class="w-4 h-4 mr-2" />
                    Volver a Reportes
                </Button>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Generar Nuevo Reporte</h1>
                    <p class="text-gray-600">Selecciona el tipo de reporte y el período deseado</p>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
                <!-- Panel de selección de tipo -->
                <div class="xl:col-span-1 space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow border sticky top-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Tipo de Reporte</h2>
                        
                        <div class="space-y-3">
                            <!-- CORRECCIÓN: Usar getTipoIcon y asegurar que key sea string -->
                            <div 
                                v-for="(nombre, key) in tipos" 
                                :key="String(key)"
                                :class="[
                                    'border-2 rounded-lg p-4 cursor-pointer transition-all',
                                    form.tipo_reporte === key 
                                        ? 'border-blue-500 bg-blue-50 shadow-sm' 
                                        : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'
                                ]"
                                @click="form.tipo_reporte = String(key)"
                            >
                                <div class="flex items-center gap-3">
                                    <component 
                                        :is="getTipoIcon(String(key))" 
                                        class="w-5 h-5"
                                        :class="form.tipo_reporte === key ? 'text-blue-600' : 'text-gray-600'"
                                    />
                                    <div>
                                        <h3 class="font-semibold text-gray-800">{{ nombre }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Panel de fechas -->
                    <div class="bg-white p-6 rounded-lg shadow border">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            Período del Reporte
                        </h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Fecha Inicio *
                                </label>
                                <input
                                    v-model="form.fecha_inicio"
                                    type="date"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Fecha Fin *
                                </label>
                                <input
                                    v-model="form.fecha_fin"
                                    type="date"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Botón generar -->
                        <div class="mt-6 pt-6 border-t">
                            <div class="flex gap-3">
                                <Button 
                                    type="button" 
                                    variant="outline" 
                                    @click="cancelar"
                                    class="flex-1"
                                    :disabled="processing"
                                >
                                    Cancelar
                                </Button>
                                <Button 
                                    @click="generarReporte"
                                    class="flex-1 bg-blue-600 hover:bg-blue-700"
                                    :disabled="processing || !form.fecha_inicio || !form.fecha_fin"
                                >
                                    <FileText class="w-4 h-4 mr-2" />
                                    <span v-if="processing">Generando...</span>
                                    <span v-else>Generar Reporte</span>
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panel de información -->
                <div class="xl:col-span-3">
                    <div class="bg-white p-6 rounded-lg shadow border">
                        <!-- Información del reporte seleccionado -->
                        <div class="flex items-center gap-3 mb-6">
                            <component :is="reporteInfo.icon" class="w-7 h-7 text-blue-600" />
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">
                                    {{ tipos[form.tipo_reporte] }}
                                </h2>
                                <p class="text-gray-600 text-sm">
                                    {{ reporteInfo.description }}
                                </p>
                            </div>
                        </div>

                        <!-- Información detallada -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Características incluidas -->
                            <div class="bg-gray-50 p-4 rounded-lg border">
                                <h3 class="font-semibold text-gray-800 mb-3">Datos Incluidos</h3>
                                <ul class="space-y-2">
                                    <li 
                                        v-for="(feature, index) in reporteInfo.features" 
                                        :key="index"
                                        class="flex items-start gap-2 text-sm text-gray-600"
                                    >
                                        <div class="w-2 h-2 bg-blue-500 rounded-full mt-2 flex-shrink-0"></div>
                                        <span>{{ feature }}</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Ejemplo de datos BASADO EN TUS DATOS REALES -->
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <h3 class="font-semibold text-blue-800 mb-3">Ejemplo de Resultados</h3>
                                <div class="text-sm text-blue-700 space-y-2">
                                    <template v-if="form.tipo_reporte === 'ventas'">
                                        <p>• <strong>Facturas emitidas:</strong> 24 documentos</p>
                                        <p>• <strong>Total ventas:</strong> $5,240,000</p>
                                        <p>• <strong>Subtotal:</strong> $4,800,000 | <strong>Impuestos:</strong> $440,000</p>
                                        <p>• <strong>Métodos de pago:</strong> Tarjeta 45%, Efectivo 35%, Transferencia 20%</p>
                                        <p>• <strong>Estados:</strong> 92% pagado, 8% pendiente</p>
                                    </template>
                                    <template v-else-if="form.tipo_reporte === 'ocupacion'">
                                        <p>• <strong>Total habitaciones:</strong> 12 unidades</p>
                                        <p>• <strong>Estados:</strong> 8 Ocupadas, 3 Disponibles, 1 Mantenimiento</p>
                                        <p>• <strong>Tipos:</strong> 4 Individual, 4 Doble, 2 Suite, 2 Familiar</p>
                                        <p>• <strong>Tasa ocupación:</strong> 67% promedio</p>
                                        <p>• <strong>Ingresos por reservas:</strong> $12,500,000</p>
                                    </template>
                                    <template v-else-if="form.tipo_reporte === 'contable'">
                                        <p>• <strong>Total Débito:</strong> $15,200,000</p>
                                        <p>• <strong>Total Crédito:</strong> $15,200,000</p>
                                        <p>• <strong>Asientos contables:</strong> 128 registros</p>
                                        <p>• <strong>Cuentas activas:</strong> 15 diferentes</p>
                                        <p>• <strong>Balance:</strong> $0 (equilibrado)</p>
                                    </template>
                                    <template v-else-if="form.tipo_reporte === 'clientes'">
                                        <p>• <strong>Clientes registrados:</strong> 156 personas</p>
                                        <p>• <strong>Documentos únicos:</strong> 156 identificados</p>
                                        <p>• <strong>Contactos:</strong> 156 correos, 142 teléfonos</p>
                                        <p>• <strong>Ubicaciones:</strong> 8 ciudades diferentes</p>
                                        <p>• <strong>Clientes frecuentes:</strong> 23 (15% del total)</p>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Nota importante -->
                        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <FileText class="w-5 h-5 text-yellow-600" />
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800">Información importante</h3>
                                    <div class="mt-1 text-sm text-yellow-700">
                                        <p>• El reporte se generará con los datos existentes en el sistema para el período seleccionado</p>
                                        <p>• Puedes exportar el resultado a PDF una vez generado el reporte</p>
                                        <p>• El proceso puede tomar algunos segundos dependiendo del volumen de datos</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>