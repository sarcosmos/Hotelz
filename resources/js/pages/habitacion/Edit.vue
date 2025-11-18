<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import Label from '@/components/ui/label/Label.vue';
import Input from '@/components/ui/input/Input.vue';
import Button from '@/components/ui/button/Button.vue';
import { useForm } from '@inertiajs/vue3';

interface Habitacion {
    id: number;
    numero: string;
    tipo: string;
    precio_noche: number;
    precio_formateado: string;
    estado: string;
    estado_formateado: string;
    disponible: boolean;
    caracteristicas: string[];
}

const props = defineProps<{ habitacion: Habitacion }>();

const form = useForm({
    numero: props.habitacion.numero,
    tipo: props.habitacion.tipo,
    precio_noche: props.habitacion.precio_noche,
    estado: props.habitacion.estado,
});

const handleSubmit = () => {
    form.put(`/habitacion/${props.habitacion.id}`);
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Habitaciones',
        href: '/habitacion',
    },
    {
        title: `Editar Habitación ${props.habitacion.numero}`,
        href: `/habitacion/${props.habitacion.id}/edit`,
    }
];
</script>

<template>
    <Head :title="`Editar Habitación ${habitacion.numero}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Información actual de la habitación -->
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Información Actual</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <span class="font-medium">Número:</span>
                        <p class="text-gray-600">{{ habitacion.numero }}</p>
                    </div>
                    <div>
                        <span class="font-medium">Tipo:</span>
                        <p class="text-gray-600">{{ habitacion.tipo }}</p>
                    </div>
                    <div>
                        <span class="font-medium">Precio/noche:</span>
                        <p class="text-gray-600">{{ habitacion.precio_formateado }}</p>
                    </div>
                    <div>
                        <span class="font-medium">Estado:</span>
                        <p class="text-gray-600">{{ habitacion.estado_formateado }}</p>
                    </div>
                </div>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6 max-w-2xl">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Número de habitación -->
                    <div class="space-y-2">
                        <Label for="numero">Número de Habitación</Label>
                        <Input 
                            v-model="form.numero" 
                            type="text" 
                            placeholder="Ej: 101" 
                            :disabled="form.processing"
                        />
                        <div class="text-sm text-red-600" v-if="form.errors.numero">
                            {{ form.errors.numero }}
                        </div>
                    </div>

                    <!-- Tipo de habitación -->
                    <div class="space-y-2">
                        <Label for="tipo">Tipo de Habitación</Label>
                        <select 
                            v-model="form.tipo"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            :disabled="form.processing"
                        >
                            <option value="Individual">Individual</option>
                            <option value="Doble">Doble</option>
                            <option value="Suite">Suite</option>
                            <option value="Familiar">Familiar</option>
                        </select>
                        <div class="text-sm text-red-600" v-if="form.errors.tipo">
                            {{ form.errors.tipo }}
                        </div>
                    </div>

                    <!-- Precio por noche -->
                    <div class="space-y-2">
                        <Label for="precio_noche">Precio por Noche</Label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">$</span>
                            <Input 
                                v-model="form.precio_noche" 
                                type="number" 
                                placeholder="150000" 
                                class="pl-8"
                                :disabled="form.processing"
                            />
                        </div>
                        <div class="text-sm text-red-600" v-if="form.errors.precio_noche">
                            {{ form.errors.precio_noche }}
                        </div>
                    </div>

                    <!-- Estado -->
                    <div class="space-y-2">
                        <Label for="estado">Estado</Label>
                        <select 
                            v-model="form.estado"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            :disabled="form.processing"
                        >
                            <option value="libre">Disponible</option>
                            <option value="ocupada">Ocupada</option>
                            <option value="mantenimiento">Mantenimiento</option>
                        </select>
                        <div class="text-sm text-red-600" v-if="form.errors.estado">
                            {{ form.errors.estado }}
                        </div>
                    </div>
                </div>

                <!-- Características (solo lectura) -->
                <div class="space-y-2">
                    <Label>Características (automáticas según el tipo)</Label>
                    <div class="flex flex-wrap gap-2 p-3 bg-gray-50 rounded-md">
                        <span 
                            v-for="(caracteristica, index) in habitacion.caracteristicas" 
                            :key="index"
                            class="px-3 py-1 bg-white border border-gray-300 rounded-full text-sm text-gray-700"
                        >
                            {{ caracteristica }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500">
                        Las características se actualizan automáticamente según el tipo de habitación seleccionado.
                    </p>
                </div>

                <!-- Botones de acción -->
                <div class="flex gap-4 pt-4">
                    <Button 
                        type="button" 
                        variant="outline" 
                        @click="router.visit('/habitacion')"
                        :disabled="form.processing"
                    >
                        Cancelar
                    </Button>
                    <Button 
                        type="submit" 
                        :disabled="form.processing"
                        class="bg-blue-600 hover:bg-blue-700"
                    >
                        {{ form.processing ? 'Guardando...' : 'Guardar Cambios' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>