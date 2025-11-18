<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button'
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from '@/components/ui/card'
import { Badge } from '@/components/ui/badge'
import { FileUser, Pencil, RefreshCw } from 'lucide-vue-next';
import { ref } from 'vue';

// Definir el tipo para las habitaciones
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

// Props recibidas desde el controlador
const props = defineProps<{
    habitaciones: Habitacion[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Habitaciones',
        href: '/habitacion',
    },
];

// Estado para el modal de cambio de estado
const mostrarModalEstado = ref(false);
const habitacionSeleccionada = ref<Habitacion | null>(null);
const nuevoEstado = ref('');

// Función para obtener el color del badge según el estado
const getEstadoColor = (estado: string) => {
    switch (estado) {
        case 'libre':
            return 'bg-green-100 text-green-800 hover:bg-green-100';
        case 'ocupada':
            return 'bg-red-100 text-red-800 hover:bg-red-100';
        case 'mantenimiento':
            return 'bg-yellow-100 text-yellow-800 hover:bg-yellow-100';
        default:
            return 'bg-gray-100 text-gray-800 hover:bg-gray-100';
    }
};

// Función para obtener la capacidad según el tipo de habitación
const getCapacidad = (tipo: string): string => {
    if (tipo.includes('Individual')) return '1 persona';
    if (tipo.includes('Doble')) return '2 personas';
    if (tipo.includes('Suite')) return '4 personas';
    if (tipo.includes('Familiar')) return '6 personas';
    return '1 persona';
};

// Función para manejar la acción de editar (parámetros generales)
const editarHabitacion = (habitacion: Habitacion) => {
    console.log('Editar parámetros de habitación:', habitacion);
    // Aquí puedes implementar la lógica para editar número, tipo, precio
};

// Función para abrir el modal de cambio de estado
const abrirModalEstado = (habitacion: Habitacion) => {
    habitacionSeleccionada.value = habitacion;
    nuevoEstado.value = habitacion.estado;
    mostrarModalEstado.value = true;
};

// Función para cerrar el modal
const cerrarModalEstado = () => {
    mostrarModalEstado.value = false;
    habitacionSeleccionada.value = null;
    nuevoEstado.value = '';
};

// Función para manejar el cambio de estado
const cambiarEstado = () => {
    if (!habitacionSeleccionada.value) return;

    // Usar router.visit para redirigir a la ruta que devuelve la vista
    router.visit(`/habitacion/${habitacionSeleccionada.value.id}/cambiar-estado`, {
        method: 'patch',
        data: {
            estado: nuevoEstado.value
        },
        preserveScroll: true,
        onSuccess: () => {
            console.log('Estado cambiado exitosamente');
            cerrarModalEstado();
        },
        onError: (errors) => {
            console.error('Error al cambiar estado:', errors);
            cerrarModalEstado();
        }
    });
};
</script>

<template>

    <Head title="Habitaciones" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <!-- Título y estadísticas -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-black-900">Habitaciones</h1>
                    <p class="text-gray-600 mt-2">Gestión de las 12 habitaciones del hotel</p>
                </div>
                <div class="flex gap-4 text-sm">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-800">
                            {{ habitaciones.filter(h => h.estado === 'libre').length }}
                        </div>
                        <div class="text-gray-600">Disponibles</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-red-800">
                            {{ habitaciones.filter(h => h.estado === 'ocupada').length }}
                        </div>
                        <div class="text-gray-600">Ocupadas</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-yellow-800">
                            {{ habitaciones.filter(h => h.estado === 'mantenimiento').length }}
                        </div>
                        <div class="text-gray-600">Mantenimiento</div>
                    </div>
                </div>
            </div>

            <!-- Grid de habitaciones -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <Card 
                    v-for="habitacion in habitaciones" 
                    :key="habitacion.id"
                    class="w-full max-w-sm transition-all duration-200 hover:shadow-lg"
                >
                    <CardHeader>
                        <div class="flex justify-between items-start">
                            <div>
                                <CardTitle class="text-xl">{{ habitacion.numero }}</CardTitle>
                                <CardDescription>{{ habitacion.tipo }}</CardDescription>
                            </div>
                            <Badge 
                                variant="secondary" 
                                :class="getEstadoColor(habitacion.estado)"
                            >
                                {{ habitacion.estado_formateado }}
                            </Badge>
                        </div>
                    </CardHeader>

                    <CardContent class="space-y-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <FileUser class="h-4 w-4 mr-1" />
                            <span>{{ getCapacidad(habitacion.tipo) }}</span>
                        </div>

                        <div class="text-2xl font-bold text-black-600">
                            {{ habitacion.precio_formateado }}/noche
                        </div>

                        <div>
                            <h4 class="font-medium mb-2 text-gray-700">Características:</h4>
                            <div class="flex flex-wrap gap-2">
                                <Badge 
                                    v-for="(caracteristica, index) in habitacion.caracteristicas" 
                                    :key="index"
                                    variant="outline" 
                                    class="text-xs"
                                >
                                    {{ caracteristica }}
                                </Badge>
                            </div>
                        </div>
                    </CardContent>

                    <CardFooter class="flex flex-col gap-2">
                        <!-- Botones principales -->
                        <div class="flex gap-2 w-full">
                            <Button 
                                class="flex-1 bg-yellow-500 hover:bg-yellow-600"
                                @click="router.visit(`/habitacion/${habitacion.id}/edit`)"
                            >
                                <Pencil class="h-4 w-4 mr-2" />
                                Editar
                            </Button>
                        </div>
                        
                        <!-- Botón de estado separado -->
                        <Button 
                            variant="outline"
                            class="w-full"
                            @click="abrirModalEstado(habitacion)"
                        >
                            <RefreshCw class="h-4 w-4 mr-2" />
                            Cambiar Estado
                        </Button>
                    </CardFooter>
                </Card>
            </div>

            <!-- Mensaje si no hay habitaciones -->
            <div v-if="habitaciones.length === 0" class="text-center py-12">
                <p class="text-gray-500 text-lg">No hay habitaciones registradas</p>
            </div>
        </div>

        <!-- Modal para cambiar estado -->
        <div v-if="mostrarModalEstado" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        Cambiar Estado - Habitación {{ habitacionSeleccionada?.numero }}
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Selecciona el nuevo estado para esta habitación
                    </p>

                    <div class="space-y-3 mb-6">
                        <label class="flex items-center space-x-3 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input 
                                type="radio" 
                                v-model="nuevoEstado" 
                                value="libre" 
                                class="text-blue-600 focus:ring-blue-500"
                            >
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium">Disponible</span>
                                    <Badge class="bg-green-100 text-green-800">Libre</Badge>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Habitación disponible para reservas</p>
                            </div>
                        </label>

                        <label class="flex items-center space-x-3 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input 
                                type="radio" 
                                v-model="nuevoEstado" 
                                value="ocupada" 
                                class="text-blue-600 focus:ring-blue-500"
                            >
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium">Ocupada</span>
                                    <Badge class="bg-red-100 text-red-800">Ocupada</Badge>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Habitación actualmente ocupada</p>
                            </div>
                        </label>

                        <label class="flex items-center space-x-3 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input 
                                type="radio" 
                                v-model="nuevoEstado" 
                                value="mantenimiento" 
                                class="text-blue-600 focus:ring-blue-500"
                            >
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium">Mantenimiento</span>
                                    <Badge class="bg-yellow-100 text-yellow-800">Mantenimiento</Badge>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">En reparación o limpieza</p>
                            </div>
                        </label>
                    </div>

                    <div class="flex gap-3 justify-end">
                        <Button variant="outline" @click="cerrarModalEstado">
                            Cancelar
                        </Button>
                        <Button 
                            @click="cambiarEstado"
                            :disabled="nuevoEstado === habitacionSeleccionada?.estado"
                            class="bg-blue-600 hover:bg-blue-700"
                        >
                            <RefreshCw class="h-4 w-4 mr-2" />
                            Cambiar Estado
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
