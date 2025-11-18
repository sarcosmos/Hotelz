<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import Label from '@/components/ui/label/Label.vue';
import Input from '@/components/ui/input/Input.vue';
import Button from '@/components/ui/button/Button.vue';
import { useForm } from '@inertiajs/vue3';

interface Cliente {
    id: number;
    nombre: string;
    documento: number;
    correo: string;
    telefono: number;
    direccion: string;
}

const props = defineProps<{ cliente: Cliente }>();

const form = useForm({
    nombre: props.cliente.nombre,
    documento: props.cliente.documento,
    correo: props.cliente.correo,
    telefono: props.cliente.telefono,
    direccion: props.cliente.direccion,
});

const handleSubmit = () => {
    form.put(`/cliente/${props.cliente.id}`); 
}

const cancelar = () => {
    router.visit('/cliente'); // Redirige a la vista de clientes
}
</script>

<template>
    <Head title="Editar Cliente" />

    <AppLayout :breadcrumbs="[{ title: 'Editar Cliente', href: `/cliente/${props.cliente.id}/edit` }]">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <form @submit.prevent="handleSubmit" class="space-y-4">
                <div class="w-2/12 space-y-2">
                    <Label for="nombre">Nombre</Label>
                    <Input v-model="form.nombre" type="text" placeholder="Nombre" />
                    <div class="text-sm text-red-600" v-if="form.errors.nombre">{{ form.errors.nombre }}</div>
                </div>

                <div class="w-2/12 space-y-2">
                    <Label for="documento">Documento</Label>
                    <Input v-model="form.documento" type="number" placeholder="Documento" />
                    <div class="text-sm text-red-600" v-if="form.errors.documento">{{ form.errors.documento }}</div>
                </div>

                <div class="w-2/12 space-y-2">
                    <Label for="correo">Correo</Label>
                    <Input v-model="form.correo" type="email" placeholder="example@gmail.com" />
                    <div class="text-sm text-red-600" v-if="form.errors.correo">{{ form.errors.correo }}</div>
                </div>

                <div class="w-2/12 space-y-2">
                    <Label for="telefono">Telefono</Label>
                    <Input v-model="form.telefono" type="number" placeholder="Telefono" />
                    <div class="text-sm text-red-600" v-if="form.errors.telefono">{{ form.errors.telefono }}</div>
                </div>

                <div class="w-2/12 space-y-2">
                    <Label for="direccion">Direccion</Label>
                    <Input v-model="form.direccion" type="text" placeholder="Direccion" />
                    <div class="text-sm text-red-600" v-if="form.errors.direccion">{{ form.errors.direccion }}</div>
                </div>

                <div class="flex gap-4">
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
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Editando...' : 'Editar' }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>