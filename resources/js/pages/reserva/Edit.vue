<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { ArrowLeft, Save } from 'lucide-vue-next';

interface Props {
    reserva?: any; // La reserva existente para edición
    clientes: any[];
    habitaciones: any[];
    estados: any;
}

const props = defineProps<Props>();

// Determinar si es edición o creación
const isEditing = !!props.reserva;

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Reservas',
        href: '/reserva',
    },
    {
        title: isEditing ? 'Editar Reserva' : 'Nueva Reserva',
    },
];

// Función helper para rutas - MANTENIENDO TU FORMA ORIGINAL
const getRoute = (name: string, params?: any) => {
    if (typeof window !== 'undefined' && (window as any).route) {
        return (window as any).route(name, params);
    }
    const routes: { [key: string]: any } = {
        'reservas.create': '/reserva/create',
        'reservas.index': '/reserva',
        'reservas.edit': (id: any) => `/reserva/${id}/edit`,
        'reservas.update': (id: any) => `/reserva/${id}`,
        'reservas.destroy': (id: any) => `/reserva/${id}`,
    };
    
    if (typeof routes[name] === 'function') {
        return routes[name](params);
    }
    
    return routes[name] || '#';
};

// Inicializar el formulario con datos existentes si estamos editando
const form = useForm({
    cliente_id: props.reserva?.cliente_id || '',
    habitacion_id: props.reserva?.habitacion_id || '',
    fecha_inicio: props.reserva?.fecha_inicio ? formatDateForInput(props.reserva.fecha_inicio) : '',
    fecha_fin: props.reserva?.fecha_fin ? formatDateForInput(props.reserva.fecha_fin) : '',
    estado: props.reserva?.estado || 'pendiente',
    total: props.reserva?.total || 0,
});

// Función para formatear fecha al formato YYYY-MM-DD para input type="date"
function formatDateForInput(dateString: string) {
    const date = new Date(dateString);
    return date.toISOString().split('T')[0];
}

// Función para enviar el formulario
const submit = () => {
    if (isEditing) {
        form.put(getRoute('reservas.update', props.reserva.id));
    } else {
        form.post(getRoute('reservas.store'));
    }
};

// Función para calcular el total automáticamente
const calcularTotal = () => {
    if (form.fecha_inicio && form.fecha_fin) {
        const start = new Date(form.fecha_inicio);
        const end = new Date(form.fecha_fin);
        const diffTime = Math.abs(end.getTime() - start.getTime());
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        
        const habitacion = props.habitaciones.find(h => h.id == form.habitacion_id);
        if (habitacion && diffDays > 0) {
            form.total = habitacion.precio * diffDays;
        }
    }
};
</script>

<template>
    <Head :title="isEditing ? 'Editar Reserva' : 'Nueva Reserva'" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link :href="getRoute('reservas.index')">
                        <Button variant="outline" size="sm">
                            <ArrowLeft class="w-4 h-4 mr-2" />
                            Volver
                        </Button>
                    </Link>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">
                            {{ isEditing ? 'Editar Reserva' : 'Nueva Reserva' }}
                        </h1>
                        <p class="text-muted-foreground">
                            {{ isEditing ? 'Modificar los datos de la reserva existente' : 'Crear una nueva reserva en el sistema' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Formulario -->
            <Card>
                <CardHeader>
                    <CardTitle>Información de la Reserva</CardTitle>
                    <CardDescription>
                        Complete los datos de la reserva {{ isEditing ? 'existente' : 'nueva' }}
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Cliente -->
                            <div class="space-y-2">
                                <Label for="cliente_id">Cliente *</Label>
                                <Select v-model="form.cliente_id" required>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Seleccione un cliente" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem 
                                            v-for="cliente in clientes" 
                                            :key="cliente.id" 
                                            :value="cliente.id"
                                        >
                                            {{ cliente.nombre }} {{ cliente.apellido }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>

                            <!-- Habitación -->
                            <div class="space-y-2">
                                <Label for="habitacion_id">Habitación *</Label>
                                <Select v-model="form.habitacion_id" required @update:model-value="calcularTotal">
                                    <SelectTrigger>
                                        <SelectValue placeholder="Seleccione una habitación" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem 
                                            v-for="habitacion in habitaciones" 
                                            :key="habitacion.id" 
                                            :value="habitacion.id"
                                        >
                                            Habitación {{ habitacion.numero }} - ${{ habitacion.precio }}/noche
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>

                            <!-- Fecha Check-in -->
                            <div class="space-y-2">
                                <Label for="fecha_inicio">Fecha Check-in *</Label>
                                <Input
                                    id="fecha_inicio"
                                    type="date"
                                    v-model="form.fecha_inicio"
                                    required
                                    @change="calcularTotal"
                                />
                            </div>

                            <!-- Fecha Check-out -->
                            <div class="space-y-2">
                                <Label for="fecha_fin">Fecha Check-out *</Label>
                                <Input
                                    id="fecha_fin"
                                    type="date"
                                    v-model="form.fecha_fin"
                                    required
                                    @change="calcularTotal"
                                />
                            </div>

                            <!-- Estado (solo para edición) -->
                            <div class="space-y-2" v-if="isEditing">
                                <Label for="estado">Estado</Label>
                                <Select v-model="form.estado">
                                    <SelectTrigger>
                                        <SelectValue placeholder="Seleccione un estado" />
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
                            </div>

                            <!-- Total -->
                            <div class="space-y-2">
                                <Label for="total">Total</Label>
                                <Input
                                    id="total"
                                    type="number"
                                    v-model="form.total"
                                    readonly
                                    class="bg-muted"
                                />
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="flex justify-end gap-4 pt-6">
                            <Link :href="getRoute('reservas.index')">
                                <Button type="button" variant="outline">
                                    Cancelar
                                </Button>
                            </Link>
                            <Button 
                                type="submit" 
                                :disabled="form.processing"
                            >
                                <Save class="w-4 h-4 mr-2" />
                                {{ form.processing ? 'Guardando...' : (isEditing ? 'Actualizar' : 'Crear') }} Reserva
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>