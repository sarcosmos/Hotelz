<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Download, FileText, BarChart3, TrendingUp, Users, Calculator, Building, CreditCard } from 'lucide-vue-next';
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
    {
        title: 'Resultado del Reporte',
        href: '#',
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
    reporte: Reporte;
    datos: any;
    tipo: string;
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
        'reportes.index': '/reporte',
        'reportes.exportar-pdf': (id: any, tipo: any) => `/reporte/${id}/exportar-pdf/${tipo}`,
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

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('es-CO', {
        style: 'currency',
        currency: 'COP',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(amount || 0);
};

const descargarPDF = () => {
    window.open(getRoute('reportes.exportar-pdf', { id: props.reporte.id, tipo: props.tipo }), '_blank');
};

// Iconos actualizados según los nuevos datos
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
    <Head :title="reporte.nombre" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4">
            <!-- Header -->
            <div class="flex justify-between items-start">
                <div class="flex items-center gap-4">
                    <Link :href="getRoute('reportes.index')">
                        <Button variant="outline" size="sm">
                            <ArrowLeft class="w-4 h-4 mr-2" />
                            Volver a Reportes
                        </Button>
                    </Link>
                    <div>
                        <div class="flex items-center gap-2">
                            <component :is="getTipoIcon(tipo)" class="w-6 h-6 text-blue-600" />
                            <h1 class="text-2xl font-bold text-gray-800">{{ reporte.nombre }}</h1>
                        </div>
                        <p class="text-gray-600">
                            Generado el {{ formatDate(reporte.created_at) }} por {{ reporte.usuario?.name || 'Sistema' }} • 
                            Período: {{ datos.fechaInicio }} - {{ datos.fechaFin }}
                        </p>
                    </div>
                </div>
                
                <Button 
                    @click="descargarPDF"
                    class="bg-red-600 hover:bg-red-700"
                >
                    <Download class="w-4 h-4 mr-2" />
                    Exportar PDF
                </Button>
            </div>

            <!-- Reporte de Ventas -->
            <div v-if="tipo === 'ventas'" class="space-y-6">
                <!-- Resumen de ventas -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                        <h3 class="text-sm font-semibold text-green-800 mb-1">Total Ventas</h3>
                        <p class="text-2xl font-bold text-green-600">{{ formatCurrency(datos.totales.total_ventas) }}</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                        <h3 class="text-sm font-semibold text-blue-800 mb-1">Facturas</h3>
                        <p class="text-2xl font-bold text-blue-600">{{ datos.totales.cantidad_facturas }}</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                        <h3 class="text-sm font-semibold text-green-800 mb-1">Pagadas</h3>
                        <p class="text-2xl font-bold text-green-600">{{ datos.totales.facturas_pagadas }}</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                        <h3 class="text-sm font-semibold text-yellow-800 mb-1">Pendientes</h3>
                        <p class="text-2xl font-bold text-yellow-600">{{ datos.totales.facturas_pendientes }}</p>
                    </div>
                </div>

                <!-- Métodos de pago -->
                <div class="bg-white p-6 rounded-lg shadow border">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Métodos de Pago</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div 
                            v-for="(info, metodo) in datos.metodosPago" 
                            :key="metodo"
                            class="bg-gray-50 p-4 rounded-lg border"
                        >
                            <h4 class="font-medium text-gray-800 capitalize">{{ metodo }}</h4>
                            <p class="text-2xl font-bold text-gray-900">{{ formatCurrency(info.total) }}</p>
                            <div class="text-sm text-gray-600 space-y-1">
                                <div>{{ info.cantidad }} facturas</div>
                                <div>{{ info.pagadas }} pagadas</div>
                                <div>{{ info.pendientes }} pendientes</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de facturas -->
                <div class="bg-white rounded-lg shadow">
                    <Table>
                        <TableCaption>Detalle de Facturas - {{ datos.totales.cantidad_facturas }} facturas</TableCaption>
                        <TableHeader>
                            <TableRow>
                                <TableHead># Factura</TableHead>
                                <TableHead>Cliente</TableHead>
                                <TableHead>Fecha Emisión</TableHead>
                                <TableHead class="text-right">Subtotal</TableHead>
                                <TableHead class="text-right">Impuestos</TableHead>
                                <TableHead class="text-right">Total</TableHead>
                                <TableHead>Método Pago</TableHead>
                                <TableHead>Estado</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="factura in datos.facturas" :key="factura.id">
                                <TableCell class="font-medium">#{{ factura.id }}</TableCell>
                                <TableCell>{{ factura.reserva?.cliente?.nombre || 'N/A' }}</TableCell>
                                <TableCell>{{ formatDate(factura.fecha_emision) }}</TableCell>
                                <TableCell class="text-right">{{ formatCurrency(factura.subtotal) }}</TableCell>
                                <TableCell class="text-right">{{ formatCurrency(factura.impuestos) }}</TableCell>
                                <TableCell class="text-right font-semibold">{{ formatCurrency(factura.total) }}</TableCell>
                                <TableCell class="capitalize">{{ factura.metodo_pago }}</TableCell>
                                <TableCell>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" 
                                          :class="factura.estado === 'pagado' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'">
                                        {{ factura.estado }}
                                    </span>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>

            <!-- Reporte de Ocupación -->
            <div v-else-if="tipo === 'ocupacion'" class="space-y-6">
                <!-- Estadísticas principales -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                        <h3 class="text-sm font-semibold text-blue-800 mb-1">Tasa de Ocupación</h3>
                        <p class="text-2xl font-bold text-blue-600">{{ datos.estadisticas.tasa_ocupacion }}%</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                        <h3 class="text-sm font-semibold text-green-800 mb-1">Total Reservas</h3>
                        <p class="text-2xl font-bold text-green-600">{{ datos.estadisticas.total_reservas }}</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                        <h3 class="text-sm font-semibold text-purple-800 mb-1">Habitaciones</h3>
                        <p class="text-2xl font-bold text-purple-600">{{ datos.estadisticas.total_habitaciones }}</p>
                    </div>
                    <div class="bg-orange-50 p-4 rounded-lg border border-orange-200">
                        <h3 class="text-sm font-semibold text-orange-800 mb-1">Ingreso Total</h3>
                        <p class="text-2xl font-bold text-orange-600">{{ formatCurrency(datos.estadisticas.ingreso_total) }}</p>
                    </div>
                </div>

                <!-- Estados de habitaciones -->
                <div class="bg-white p-6 rounded-lg shadow border">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Estados de Habitaciones</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <h4 class="font-medium text-green-800">Disponibles</h4>
                            <p class="text-2xl font-bold text-green-600">{{ datos.estadisticas.habitaciones_disponibles }}</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <h4 class="font-medium text-blue-800">Ocupadas</h4>
                            <p class="text-2xl font-bold text-blue-600">{{ datos.estadisticas.habitaciones_ocupadas }}</p>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                            <h4 class="font-medium text-yellow-800">Mantenimiento</h4>
                            <p class="text-2xl font-bold text-yellow-600">{{ datos.estadisticas.habitaciones_mantenimiento }}</p>
                        </div>
                    </div>
                </div>

                <!-- Ocupación por tipo -->
                <div class="bg-white p-6 rounded-lg shadow border">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Ocupación por Tipo de Habitación</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div 
                            v-for="tipoHabitacion in datos.ocupacionPorTipo" 
                            :key="tipoHabitacion.tipo"
                            class="bg-gray-50 p-4 rounded-lg border"
                        >
                            <h4 class="font-medium text-gray-800">{{ tipoHabitacion.tipo }}</h4>
                            <p class="text-2xl font-bold text-gray-900">{{ tipoHabitacion.tasa_ocupacion }}%</p>
                            <div class="text-sm text-gray-600 space-y-1">
                                <div>Total: {{ tipoHabitacion.total_habitaciones }}</div>
                                <div>Ocupadas: {{ tipoHabitacion.ocupadas }}</div>
                                <div>Disponibles: {{ tipoHabitacion.disponibles }}</div>
                                <div>Reservas: {{ tipoHabitacion.reservas }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de reservas -->
                <div class="bg-white rounded-lg shadow">
                    <Table>
                        <TableCaption>Reservas del Período - {{ datos.estadisticas.total_reservas }} reservas</TableCaption>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Cliente</TableHead>
                                <TableHead>Habitación</TableHead>
                                <TableHead>Tipo</TableHead>
                                <TableHead>Fecha Inicio</TableHead>
                                <TableHead>Fecha Fin</TableHead>
                                <TableHead class="text-right">Total</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="reserva in datos.reservas" :key="reserva.id">
                                <TableCell class="font-medium">{{ reserva.cliente?.nombre || 'N/A' }}</TableCell>
                                <TableCell>{{ reserva.habitacion?.numero || 'N/A' }}</TableCell>
                                <TableCell class="capitalize">{{ reserva.habitacion?.tipo || 'N/A' }}</TableCell>
                                <TableCell>{{ formatDate(reserva.fecha_inicio) }}</TableCell>
                                <TableCell>{{ formatDate(reserva.fecha_fin) }}</TableCell>
                                <TableCell class="text-right font-semibold">{{ formatCurrency(reserva.total) }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>

            <!-- Reporte Contable -->
            <div v-else-if="tipo === 'contable'" class="space-y-6">
                <!-- Totales -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                        <h3 class="text-sm font-semibold text-red-800 mb-1">Total Débito</h3>
                        <p class="text-2xl font-bold text-red-600">{{ formatCurrency(datos.totales.debe) }}</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                        <h3 class="text-sm font-semibold text-blue-800 mb-1">Total Crédito</h3>
                        <p class="text-2xl font-bold text-blue-600">{{ formatCurrency(datos.totales.haber) }}</p>
                    </div>
                    <div :class="[
                        'p-4 rounded-lg border',
                        datos.totales.diferencia === 0 
                            ? 'bg-green-50 border-green-200' 
                            : 'bg-yellow-50 border-yellow-200'
                    ]">
                        <h3 class="text-sm font-semibold mb-1" 
                            :class="datos.totales.diferencia === 0 ? 'text-green-800' : 'text-yellow-800'">
                            Diferencia
                        </h3>
                        <p class="text-2xl font-bold" 
                           :class="datos.totales.diferencia === 0 ? 'text-green-600' : 'text-yellow-600'">
                            {{ formatCurrency(datos.totales.diferencia) }}
                        </p>
                        <p v-if="datos.totales.diferencia !== 0" class="text-sm text-yellow-600 mt-1">
                            Los totales no cuadran
                        </p>
                    </div>
                </div>

                <!-- Resumen por cuenta -->
                <div class="bg-white p-6 rounded-lg shadow border">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Resumen por Cuenta</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div 
                            v-for="(resumen, cuenta) in datos.resumenCuentas" 
                            :key="cuenta"
                            class="bg-gray-50 p-4 rounded-lg border"
                        >
                            <h4 class="font-medium text-gray-800 truncate" :title="cuenta">{{ cuenta }}</h4>
                            <p class="text-sm text-gray-600">Débito: {{ formatCurrency(resumen.debe) }}</p>
                            <p class="text-sm text-gray-600">Crédito: {{ formatCurrency(resumen.haber) }}</p>
                            <p class="text-sm font-semibold mt-1" 
                               :class="resumen.saldo >= 0 ? 'text-green-600' : 'text-red-600'">
                                Saldo: {{ formatCurrency(resumen.saldo) }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">{{ resumen.cantidad }} registros</p>
                        </div>
                    </div>
                </div>

                <!-- Tabla de registros contables -->
                <div class="bg-white rounded-lg shadow">
                    <Table>
                        <TableCaption>Registros Contables - {{ datos.totales.total_registros }} asientos</TableCaption>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Fecha</TableHead>
                                <TableHead>Cuenta</TableHead>
                                <TableHead>Descripción</TableHead>
                                <TableHead>Tipo</TableHead>
                                <TableHead class="text-right">Monto</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="registro in datos.registros" :key="registro.id">
                                <TableCell>{{ formatDate(registro.fecha) }}</TableCell>
                                <TableCell class="font-medium">{{ registro.cuenta }}</TableCell>
                                <TableCell class="max-w-xs truncate" :title="registro.descripcion">{{ registro.descripcion }}</TableCell>
                                <TableCell>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" 
                                          :class="registro.tipo === 'debe' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800'">
                                        {{ registro.tipo }}
                                    </span>
                                </TableCell>
                                <TableCell class="text-right font-semibold">{{ formatCurrency(registro.monto) }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>

            <!-- Reporte de Clientes -->
            <div v-else-if="tipo === 'clientes'" class="space-y-6">
                <!-- Estadísticas principales -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                        <h3 class="text-sm font-semibold text-blue-800 mb-1">Total Clientes</h3>
                        <p class="text-2xl font-bold text-blue-600">{{ datos.estadisticas.total_clientes }}</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                        <h3 class="text-sm font-semibold text-green-800 mb-1">Clientes Activos</h3>
                        <p class="text-2xl font-bold text-green-600">{{ datos.estadisticas.clientes_con_reservas }}</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                        <h3 class="text-sm font-semibold text-purple-800 mb-1">Total Reservas</h3>
                        <p class="text-2xl font-bold text-purple-600">{{ datos.estadisticas.total_reservas }}</p>
                    </div>
                    <div class="bg-orange-50 p-4 rounded-lg border border-orange-200">
                        <h3 class="text-sm font-semibold text-orange-800 mb-1">Ingreso Total</h3>
                        <p class="text-2xl font-bold text-orange-600">{{ formatCurrency(datos.estadisticas.ingreso_total_clientes) }}</p>
                    </div>
                </div>

                <!-- Clientes más frecuentes -->
                <div class="bg-white p-6 rounded-lg shadow border">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Clientes Más Frecuentes</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div 
                            v-for="cliente in datos.clientesFrecuentes" 
                            :key="cliente.id"
                            class="bg-gray-50 p-4 rounded-lg border"
                        >
                            <h4 class="font-medium text-gray-800">{{ cliente.nombre }}</h4>
                            <p class="text-2xl font-bold text-gray-900">{{ cliente.reservas.length }} reservas</p>
                            <div class="text-sm text-gray-600 space-y-1">
                                <div>{{ cliente.correo }}</div>
                                <div>{{ cliente.telefono || 'Sin teléfono' }}</div>
                                <div class="font-semibold text-green-600">
                                    {{ formatCurrency(cliente.reservas.reduce((sum, r) => sum + (r.total || 0), 0)) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Distribución por ciudad -->
                <div class="bg-white p-6 rounded-lg shadow border">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribución por Ciudad</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div 
                            v-for="ciudad in datos.clientesPorCiudad" 
                            :key="ciudad.ciudad"
                            class="bg-gray-50 p-4 rounded-lg border"
                        >
                            <h4 class="font-medium text-gray-800">{{ ciudad.ciudad }}</h4>
                            <p class="text-2xl font-bold text-gray-900">{{ ciudad.cantidad }} clientes</p>
                            <p class="text-sm text-gray-600">{{ ciudad.reservas }} reservas</p>
                        </div>
                    </div>
                </div>

                <!-- Tabla de clientes -->
                <div class="bg-white rounded-lg shadow">
                    <Table>
                        <TableCaption>Lista de Clientes - {{ datos.estadisticas.total_clientes }} clientes registrados</TableCaption>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Nombre</TableHead>
                                <TableHead>Documento</TableHead>
                                <TableHead>Correo</TableHead>
                                <TableHead>Teléfono</TableHead>
                                <TableHead>Dirección</TableHead>
                                <TableHead>Reservas</TableHead>
                                <TableHead class="text-right">Total Gastado</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="cliente in datos.clientes" :key="cliente.id">
                                <TableCell class="font-medium">{{ cliente.nombre }}</TableCell>
                                <TableCell>{{ cliente.documento || 'N/A' }}</TableCell>
                                <TableCell>{{ cliente.correo }}</TableCell>
                                <TableCell>{{ cliente.telefono || 'N/A' }}</TableCell>
                                <TableCell>{{ cliente.direccion || 'N/A' }}</TableCell>
                                <TableCell>{{ cliente.reservas ? cliente.reservas.length : 0 }}</TableCell>
                                <TableCell class="text-right font-semibold">
                                    {{ formatCurrency(cliente.reservas ? cliente.reservas.reduce((sum, r) => sum + (r.total || 0), 0) : 0) }}
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>

            <!-- Mensaje para otros tipos de reporte -->
            <div v-else class="bg-white p-8 rounded-lg shadow border text-center">
                <FileText class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Vista previa no disponible</h3>
                <p class="text-gray-600 mb-4">Este tipo de reporte no tiene una vista previa configurada.</p>
                <Button @click="descargarPDF" class="bg-red-600 hover:bg-red-700">
                    <Download class="w-4 h-4 mr-2" />
                    Descargar PDF
                </Button>
            </div>
        </div>
    </AppLayout>
</template>