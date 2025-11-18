<script setup lang="ts">
import { dashboard, login, register } from '@/routes';
import { Head, Link } from '@inertiajs/vue3';
import { Hotel, Sun, Moon } from 'lucide-vue-next';

withDefaults(
    defineProps<{
        canRegister: boolean;
    }>(),
    {
        canRegister: true,
    },
);
</script>

<template>
    <Head title="Hotel Boutique" />

    <div
        class="flex min-h-screen flex-col bg-[#FDFDFC] text-[#1b1b18] dark:bg-[#0a0a0a] dark:text-[#EDEDEC]"
    >
        <!-- NAV -->
        <header class="w-full p-6 flex justify-end lg:px-12">
            <nav class="flex items-center justify-end gap-4">
                <Link
                    v-if="$page.props.auth.user"
                    :href="dashboard()"
                    class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm hover:border-[#1915014a] dark:border-[#3E3E3A] dark:hover:border-[#62605b]"
                >
                    Dashboard
                </Link>

                <template v-else>
                    <Link
                        :href="login()"
                        class="inline-block rounded-sm border border-transparent px-5 py-1.5 text-sm hover:border-[#19140035] dark:hover:border-[#3E3E3A]"
                    >
                        Log in
                    </Link>

                    <Link
                        v-if="canRegister"
                        :href="register()"
                        class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm hover:border-[#1915014a] dark:border-[#3E3E3A] dark:hover:border-[#62605b]"
                    >
                        Register
                    </Link>
                </template>
            </nav>
        </header>

        <!-- HERO SIN IMÁGENES -->
        <section
            class="flex flex-col items-center justify-center text-center px-6 grow py-20 animate-fadeIn"
        >
            <div
                class="flex flex-col items-center gap-4 opacity-0 animate-fadeSlideIn"
            >
                <!-- ICONO PRINCIPAL -->
                <Hotel class="w-16 h-16 text-[#1b1b18] dark:text-[#EDEDEC]" />

                <h1
                    class="text-4xl lg:text-6xl font-bold tracking-tight"
                >
                    Hotel Perez
                </h1>

                <p class="text-lg lg:text-xl max-w-2xl opacity-80">
                    Descubre un espacio de confort, elegancia y tranquilidad.  
                    Inspirado en la armonía, pensado para tu descanso.
                </p>

                <!-- ICONOS AMBIENTALES -->
                <div class="flex gap-6 mt-6 animate-floatSlow">
                    <Sun class="w-10 h-10 opacity-70 dark:hidden" />
                    <Moon class="w-10 h-10 opacity-70 hidden dark:block" />
                </div>
            </div>
        </section>

        <div class="h-12"></div>
    </div>
</template>

<style scoped>
/* Aparición suave */
@keyframes fadeIn {
    from { opacity: 0 }
    to { opacity: 1 }
}

.animate-fadeIn {
    animation: fadeIn 1s ease-in-out;
}

/* Aparición con desplazamiento */
@keyframes fadeSlideIn {
    from { opacity: 0; transform: translateY(20px) }
    to { opacity: 1; transform: translateY(0) }
}

.animate-fadeSlideIn {
    animation: fadeSlideIn 1.2s ease-out forwards;
}

/* flotación lenta de los iconos */
@keyframes floatSlow {
    0% { transform: translateY(0) }
    50% { transform: translateY(-8px) }
    100% { transform: translateY(0) }
}

.animate-floatSlow {
    animation: floatSlow 4s ease-in-out infinite;
}
</style>

