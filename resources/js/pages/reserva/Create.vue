<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import Label from '@/components/ui/label/Label.vue';
import Input from '@/components/ui/input/Input.vue';
import Button from '@/components/ui/button/Button.vue';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

interface Props {
    clientes: any[];
    habitaciones: any[];
    estados: any;
}

const props = defineProps<Props>();

// DEBUG: Ver qué datos llegan
console.log('Habitaciones recibidas:', props.habitaciones);
console.log('Número de habitaciones:', props.habitaciones.length);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Reservas',
        href: '/reserva',
    },
    {
        title: 'Crear Reserva',
        href: '/reserva/create',
    },
];

const form = useForm({
    cliente_id: '',
    habitacion_id: '',
    fecha_inicio: '',
    fecha_fin: '',
    total: '0',
    estado: 'pendiente',
});

// Computed para calcular número de noches
const noches = computed(() => {
    if (!form.fecha_inicio || !form.fecha_fin) return 0;
    
    const start = new Date(form.fecha_inicio);
    const end = new Date(form.fecha_fin);
    const diffTime = end.getTime() - start.getTime();
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    return diffDays > 0 ? diffDays : 0;
});

// Computed para obtener la habitación seleccionada
const habitacionSeleccionada = computed(() => {
    if (!form.habitacion_id) return null;
    return props.habitaciones.find(h => h.id.toString() === form.habitacion_id);
});

// Computed para calcular el precio por noche
const precioPorNoche = computed(() => {
    if (!habitacionSeleccionada.value) return 0;
    return habitacionSeleccionada.value.precio_noche || 0;
});

// Computed para calcular el total automáticamente
const totalCalculado = computed(() => {
    if (noches.value > 0 && precioPorNoche.value > 0) {
        return (noches.value * precioPorNoche.value).toFixed(2);
    }
    return '0';
});

// Watch para actualizar el total cuando cambien las noches o el precio
watch([noches, precioPorNoche], () => {
    form.total = totalCalculado.value;
});

// Función para formatear moneda
const formatCurrency = (value: string | number) => {
    const num = typeof value === 'string' ? parseFloat(value) : value;
    return new Intl.NumberFormat('es-CO', {
        style: 'currency',
        currency: 'COP'
    }).format(num);
};

const handleSubmit = () => {
    form.post('/reserva');
}

const cancelar = () => {
    router.visit('/reserva');
}
</script>

<template>
    <Head title="Crear Reserva" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Información de debug -->
            <div class="bg-blue-100 border border-blue-400 p-3 rounded mb-4">
                <p class="text-blue-800 font-bold">ℹ️ Información de carga</p>
                <p class="text-blue-700">Habitaciones disponibles: {{ habitaciones.length }}</p>
                <p class="text-blue-700">Clientes disponibles: {{ clientes.length }}</p>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-4">
                <!-- Cliente -->
                <div class="w-2/12 space-y-2">
                    <Label for="cliente_id">Cliente *</Label>
                    <Select v-model="form.cliente_id" required>
                        <SelectTrigger>
                            <SelectValue placeholder="Seleccione un cliente" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem 
                                v-for="cliente in clientes" 
                                :key="cliente.id" 
                                :value="cliente.id.toString()"
                            >
                                {{ cliente.nombre }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <div class="text-sm text-red-600" v-if="form.errors.cliente_id">
                        {{ form.errors.cliente_id }}
                    </div>
                </div>

                <!-- Habitación -->
                <div class="w-2/12 space-y-2">
                    <Label for="habitacion_id">Habitación *</Label>
                    <Select v-model="form.habitacion_id" required :disabled="habitaciones.length === 0">
                        <SelectTrigger>
                            <SelectValue placeholder="Seleccione una habitación" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem 
                                v-for="habitacion in habitaciones" 
                                :key="habitacion.id" 
                                :value="habitacion.id.toString()"
                            >
                                Hab. {{ habitacion.numero }} - {{ habitacion.tipo }} 
                                (${{ habitacion.precio_noche || habitacion.precio || '0' }}/noche)
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <div class="text-sm text-red-600" v-if="form.errors.habitacion_id">
                        {{ form.errors.habitacion_id }}
                    </div>
                    <div class="text-sm text-orange-600" v-if="habitaciones.length === 0">
                        No hay habitaciones disponibles (estado: libre)
                    </div>
                </div>

                <!-- Fechas -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <Label for="fecha_inicio">Fecha Check-in *</Label>
                        <Input 
                            v-model="form.fecha_inicio" 
                            type="date" 
                            required
                            :min="new Date().toISOString().split('T')[0]"
                        />
                        <div class="text-sm text-red-600" v-if="form.errors.fecha_inicio">
                            {{ form.errors.fecha_inicio }}
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="fecha_fin">Fecha Check-out *</Label>
                        <Input 
                            v-model="form.fecha_fin" 
                            type="date" 
                            required
                            :min="form.fecha_inicio || new Date().toISOString().split('T')[0]"
                        />
                        <div class="text-sm text-red-600" v-if="form.errors.fecha_fin">
                            {{ form.errors.fecha_fin }}
                        </div>
                    </div>
                </div>

                <!-- Información de cálculo -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-gray-50 rounded-lg">
                    <div class="text-center">
                        <Label class="text-sm text-gray-600">Noches de estadía</Label>
                        <div class="text-2xl font-bold text-blue-600">{{ noches }}</div>
                        <div class="text-xs text-gray-500">Días calculados</div>
                    </div>
                    
                    <div class="text-center">
                        <Label class="text-sm text-gray-600">Precio por noche</Label>
                        <div class="text-2xl font-bold text-green-600">
                            {{ formatCurrency(precioPorNoche) }}
                        </div>
                        <div class="text-xs text-gray-500" v-if="habitacionSeleccionada">
                            Hab. {{ habitacionSeleccionada.numero }}
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <Label class="text-sm text-gray-600">Total a pagar</Label>
                        <div class="text-2xl font-bold text-purple-600">
                            {{ formatCurrency(form.total) }}
                        </div>
                        <div class="text-xs text-gray-500">Calculado automáticamente</div>
                    </div>
                </div>

                <!-- Total (oculto pero necesario para el formulario) -->
                <div class="hidden">
                    <Input 
                        v-model="form.total" 
                        type="number" 
                        step="0.01"
                        required
                    />
                </div>

                <!-- Estado -->
                <div class="w-2/12 space-y-2">
                    <Label for="estado">Estado *</Label>
                    <Select v-model="form.estado" required>
                        <SelectTrigger>
                            <SelectValue placeholder="Seleccione estado" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem 
                                v-for="(label, key) in estados" 
                                :key="key" 
                                :value="key"
                            >
                                {{ label }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <div class="text-sm text-red-600" v-if="form.errors.estado">
                        {{ form.errors.estado }}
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
                        :disabled="form.processing || habitaciones.length === 0 || noches === 0"
                        class="bg-green-600 hover:bg-green-700"
                    >
                        {{ form.processing ? 'Creando...' : 'Crear Reserva' }}
                    </Button>
                </div>
            </form>

            <!-- Lista de habitaciones disponibles (para debug) -->
            <div class="mt-6 p-4 border rounded-lg bg-gray-50">
                <h3 class="font-semibold mb-2">Habitaciones Disponibles ({{ habitaciones.length }})</h3>
                <div class="text-sm text-gray-600 space-y-1">
                    <div v-for="habitacion in habitaciones" :key="habitacion.id">
                        • Hab. {{ habitacion.numero }} - {{ habitacion.tipo }} - ${{ habitacion.precio_noche }}/noche
                    </div>
                    <div v-if="habitaciones.length === 0" class="text-orange-600">
                        No hay habitaciones con estado "libre"
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>