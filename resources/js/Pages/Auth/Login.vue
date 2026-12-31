<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import {
    Building2,
    DraftingCompass,
    HardHat,
    House,
    Landmark,
    LampDesk,
    PencilRuler,
    Ruler,
} from 'lucide-vue-next'
import VForm from '@/Components/VForm.vue'
import VInput from '@/Components/VInput.vue'
import VAlert from '@/Components/VAlert.vue'

defineProps({
    canResetPassword: { type: Boolean, default: false },
    status: { type: String, default: '' },
})

const form = useForm({
    dni: '',
    password: '',
})

const enviar = () => {
    form.post(route('login.try'), {
        onFinish: () => form.reset('password'),
    })
}

// Cuadrícula tipo plano
const cuadricula = (color) => ({
    backgroundImage: `linear-gradient(${color} 1px, transparent 1px), linear-gradient(90deg, ${color} 1px, transparent 1px)`,
    backgroundSize: '32px 32px',
})
</script>

<template>
    <Head title="Iniciar sesión" />

    <div class="flex min-h-screen flex-col lg:flex-row">
        <!-- Panel visual -->
        <section
            class="relative flex flex-1 flex-col items-center justify-center overflow-hidden bg-slate-900 px-6 py-12 text-center lg:min-h-screen lg:flex-none lg:basis-1/2"
            :style="cuadricula('rgba(255, 255, 255, 0.06)')"
        >
            <!-- Figuras decorativas -->
            <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rotate-12 border border-white/15"></div>
            <div class="pointer-events-none absolute -bottom-40 -right-28 h-[28rem] w-[28rem] rounded-full border border-amber-400/30"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-12 h-72 w-72 rounded-full border border-dashed border-white/20"></div>

            <!-- Íconos decorativos -->
            <Ruler class="pointer-events-none absolute left-[7%] top-[9%] h-12 w-12 text-white/30" :stroke-width="1.25" />
            <House class="pointer-events-none absolute right-[10%] top-[12%] h-10 w-10 text-white/30" :stroke-width="1.25" />
            <PencilRuler class="pointer-events-none absolute left-[11%] top-[46%] hidden h-10 w-10 text-white/30 lg:block" :stroke-width="1.25" />
            <Landmark class="pointer-events-none absolute right-[14%] top-[46%] hidden h-9 w-9 text-white/30 lg:block" :stroke-width="1.25" />
            <HardHat class="pointer-events-none absolute bottom-[9%] left-[9%] hidden h-12 w-12 text-white/30 lg:block" :stroke-width="1.25" />
            <LampDesk class="pointer-events-none absolute bottom-[10%] right-[12%] h-12 w-12 text-white/30" :stroke-width="1.25" />
            <Building2 class="pointer-events-none absolute bottom-[8%] left-1/2 hidden h-9 w-9 -translate-x-1/2 text-white/30 lg:block" :stroke-width="1.25" />

            <div class="relative z-10 flex flex-col items-center">
                <div class="flex h-24 w-24 rotate-45 items-center justify-center border-2 border-amber-400 bg-slate-900">
                    <DraftingCompass class="h-11 w-11 -rotate-45 text-amber-400" :stroke-width="1.5" />
                </div>

                <h1 class="mt-10 max-w-md text-4xl font-light tracking-tight text-white lg:text-5xl">
                    <!-- Somos Proyectos -->
                     Pakamuros Soft
                </h1>
                <div class="mt-5 h-0.5 w-16 bg-amber-400"></div>
                <!-- <p class="mt-5 text-sm text-slate-300">Estudio de Arquitectura</p> -->
            </div>
        </section>

        <!-- Formulario -->
        <section
            class="flex flex-none items-center justify-center bg-slate-100 px-5 py-10 lg:min-h-screen lg:flex-1 lg:py-0"
            :style="cuadricula('rgba(15, 23, 42, 0.05)')"
        >
            <div class="w-full max-w-md rounded-md border-t-4 border-amber-500 bg-white p-8 shadow-xl shadow-slate-900/10">
                <div class="flex h-11 w-11 items-center justify-center rounded bg-slate-900 text-amber-400">
                    <Building2 class="h-5 w-5" />
                </div>

                <h2 class="mt-5 text-2xl font-bold text-slate-900">¡Bienvenido!</h2>
                <p class="mt-1 text-sm text-slate-500">Ingresa con tu usuario para continuar.</p>

                <VForm class="mt-7 space-y-5" @submit="enviar">
                    <VInput
                        v-model="form.dni"
                        label="Usuario"
                        name="dni"
                        rules="required"
                        autocomplete="username"
                        :server-error="form.errors.dni"
                    />

                    <VInput
                        v-model="form.password"
                        label="Contraseña"
                        name="password"
                        type="password"
                        rules="required"
                        autocomplete="current-password"
                        :server-error="form.errors.password"
                    />

                    <button
                        type="submit"
                        class="w-full rounded bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                        :disabled="form.processing"
                    >
                        Iniciar sesión
                    </button>

                    <VAlert v-if="status" variant="success" :message="status" />
                    <VAlert variant="error" :message="form.errors.credentials" />
                </VForm>

                <div v-if="canResetPassword" class="mt-6 text-center">
                    <Link :href="route('password.request')" class="text-sm text-slate-500 transition hover:text-slate-900">
                        ¿Olvidaste tu contraseña?
                    </Link>
                </div>
            </div>
        </section>
    </div>
</template>