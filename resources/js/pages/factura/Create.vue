<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import Label from '@/components/ui/label/Label.vue';
import Input from '@/components/ui/input/Input.vue';
import Button from '@/components/ui/button/Button.vue';
import { useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Facturas',
        href: '/factura',
    },
    {
        title: 'Crear Factura',
        href: '/factura/create',
    },
];

interface Reserva {
    id: number;
    total_reserva: number;
    // Agrega otros campos si los necesitas
}

interface Props {
    reservas: Reserva[];
    metodosPago: string[];
    estados: string[];
}

const props = defineProps<Props>();

// Reactive references para los cálculos
const subtotalCalculado = ref(0);
const impuestosCalculados = ref(0);
const totalCalculado = ref(0);

const form = useForm({
    reserva_id: '',
    fecha_emision: '',
    subtotal: '',
    impuestos: '',
    metodo_pago: '',
    estado: '',
});

// Watcher para cuando cambia la reserva seleccionada
watch(() => form.reserva_id, (nuevaReservaId) => {
    if (nuevaReservaId) {
        const reservaSeleccionada = props.reservas.find(r => r.id == nuevaReservaId);
        if (reservaSeleccionada) {
            // Establecer el subtotal como el total de la reserva
            subtotalCalculado.value = reservaSeleccionada.total_reserva;
            form.subtotal = reservaSeleccionada.total_reserva.toString();
            
            // Calcular impuestos (19%)
            impuestosCalculados.value = reservaSeleccionada.total_reserva * 0.19;
            form.impuestos = impuestosCalculados.value.toFixed(2);
            
            // Calcular total
            totalCalculado.value = subtotalCalculado.value + impuestosCalculados.value;
        }
    } else {
        // Limpiar cálculos si no hay reserva seleccionada
        subtotalCalculado.value = 0;
        impuestosCalculados.value = 0;
        totalCalculado.value = 0;
        form.subtotal = '';
        form.impuestos = '';
    }
});

// También watch para cambios manuales en subtotal (por si acaso)
watch(() => form.subtotal, (nuevoSubtotal) => {
    if (nuevoSubtotal && form.reserva_id) {
        const subtotal = parseFloat(nuevoSubtotal) || 0;
        subtotalCalculado.value = subtotal;
        
        // Recalcular impuestos (19%)
        impuestosCalculados.value = subtotal * 0.19;
        form.impuestos = impuestosCalculados.value.toFixed(2);
        
        // Recalcular total
        totalCalculado.value = subtotalCalculado.value + impuestosCalculados.value;
    }
});

const handleSubmit = () => {
    // Asegurarse de que los valores numéricos estén correctos
    form.subtotal = subtotalCalculado.value.toString();
    form.impuestos = impuestosCalculados.value.toString();
    
    form.post('/factura');
}

const cancelar = () => {
    router.visit('/factura');
}

// Función para formatear moneda
const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('es-ES', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 2,
    }).format(amount);
}
</script>

<template>
    <Head title="Crear Factura" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Reserva -->
                <div class="w-2/12 space-y-2">
                    <Label for="reserva_id">Reserva</Label>
                    <select 
                        v-model="form.reserva_id"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        :class="{ 'border-red-500': form.errors.reserva_id }"
                    >
                        <option value="">Seleccionar Reserva</option>
                        <option 
                            v-for="reserva in props.reservas" 
                            :key="reserva.id" 
                            :value="reserva.id"
                        >
                            Reserva #{{ reserva.id }} - {{ formatCurrency(reserva.total_reserva) }}
                        </option>
                    </select>
                    <div class="text-sm text-red-600" v-if="form.errors.reserva_id">
                        {{ form.errors.reserva_id }}
                    </div>
                </div>

                <!-- Fecha Emisión -->
                <div class="w-2/12 space-y-2">
                    <Label for="fecha_emision">Fecha de Emisión</Label>
                    <Input 
                        v-model="form.fecha_emision" 
                        type="date" 
                        placeholder="Fecha de Emisión"
                        :class="{ 'border-red-500': form.errors.fecha_emision }"
                    />
                    <div class="text-sm text-red-600" v-if="form.errors.fecha_emision">
                        {{ form.errors.fecha_emision }}
                    </div>
                </div>

                <!-- Método de Pago -->
                <div class="w-2/12 space-y-2">
                    <Label for="metodo_pago">Método de Pago</Label>
                    <select 
                        v-model="form.metodo_pago"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        :class="{ 'border-red-500': form.errors.metodo_pago }"
                    >
                        <option value="">Seleccionar Método</option>
                        <option 
                            v-for="metodo in props.metodosPago" 
                            :key="metodo" 
                            :value="metodo"
                        >
                            {{ metodo.replace('_', ' ') }}
                        </option>
                    </select>
                    <div class="text-sm text-red-600" v-if="form.errors.metodo_pago">
                        {{ form.errors.metodo_pago }}
                    </div>
                </div>

                <!-- Estado -->
                <div class="w-2/12 space-y-2">
                    <Label for="estado">Estado</Label>
                    <select 
                        v-model="form.estado"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        :class="{ 'border-red-500': form.errors.estado }"
                    >
                        <option value="">Seleccionar Estado</option>
                        <option 
                            v-for="estado in props.estados" 
                            :key="estado" 
                            :value="estado"
                        >
                            {{ estado }}
                        </option>
                    </select>
                    <div class="text-sm text-red-600" v-if="form.errors.estado">
                        {{ form.errors.estado }}
                    </div>
                </div>

                <!-- Campos numéricos en una fila -->
                <div class="flex gap-4">
                    <!-- Subtotal (ahora se llena automáticamente) -->
                    <div class="w-2/12 space-y-2">
                        <Label for="subtotal">Subtotal</Label>
                        <Input 
                            v-model="form.subtotal" 
                            type="number" 
                            step="0.01"
                            placeholder="0.00"
                            :class="{ 'border-red-500': form.errors.subtotal }"
                            readonly
                            class="bg-gray-100 cursor-not-allowed"
                        />
                        <div class="text-sm text-gray-500">
                            Total de la reserva
                        </div>
                        <div class="text-sm text-red-600" v-if="form.errors.subtotal">
                            {{ form.errors.subtotal }}
                        </div>
                    </div>

                    <!-- Impuestos (calculado automáticamente 19%) -->
                    <div class="w-2/12 space-y-2">
                        <Label for="impuestos">Impuestos (19%)</Label>
                        <Input 
                            v-model="form.impuestos" 
                            type="number" 
                            step="0.01"
                            placeholder="0.00"
                            :class="{ 'border-red-500': form.errors.impuestos }"
                            readonly
                            class="bg-gray-100 cursor-not-allowed"
                        />
                        <div class="text-sm text-gray-500">
                            Calculado automáticamente
                        </div>
                        <div class="text-sm text-red-600" v-if="form.errors.impuestos">
                            {{ form.errors.impuestos }}
                        </div>
                    </div>

                    <!-- Total (calculado automáticamente) -->
                    <div class="w-2/12 space-y-2">
                        <Label for="total">Total</Label>
                        <Input 
                            :value="totalCalculado.toFixed(2)" 
                            type="text" 
                            placeholder="0.00"
                            disabled
                            class="bg-gray-100 cursor-not-allowed font-semibold"
                        />
                        <div class="text-sm text-gray-500">
                            Subtotal + Impuestos
                        </div>
                    </div>
                </div>

                <!-- Resumen de cálculos -->
                <div v-if="form.reserva_id" class="bg-blue-50 p-4 rounded-md">
                    <h3 class="font-semibold text-blue-800 mb-2">Resumen de Cálculos:</h3>
                    <div class="grid grid-cols-3 gap-4 text-sm">
                        <div>
                            <span class="font-medium">Subtotal (Reserva):</span><br>
                            {{ formatCurrency(subtotalCalculado) }}
                        </div>
                        <div>
                            <span class="font-medium">Impuestos (19%):</span><br>
                            {{ formatCurrency(impuestosCalculados) }}
                        </div>
                        <div>
                            <span class="font-medium">Total a Pagar:</span><br>
                            <span class="font-bold text-lg">{{ formatCurrency(totalCalculado) }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Botones -->
                <div class="flex gap-4 pt-4">
                    <Button 
                        type="button" 
                        variant="outline" 
                        @click="cancelar"
                        :disabled="form.processing"
                    >
                        Cancelar
                    </Button>
                    <Button 
                        type="submit" 
                        :disabled="form.processing || !form.reserva_id"
                    >
                        {{ form.processing ? 'Creando...' : 'Crear Factura' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>