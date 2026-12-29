<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import {
    Building2,
    DraftingCompass,
    HardHat,
    House,
    KeyRound,
    Landmark,
    LampDesk,
    PencilRuler,
    Ruler,
} from 'lucide-vue-next'
import VForm from '@/Components/VForm.vue'
import VInput from '@/Components/VInput.vue'

const props = defineProps({
    email: { type: String, required: true },
    token: { type: String, required: true },
})

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
})

const enviar = () => {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}

const cuadricula = {
    backgroundImage: 'linear-gradient(rgba(15,23,42,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(15,23,42,0.05) 1px, transparent 1px)',
    backgroundSize: '32px 32px',
}

const cuadriculaPanel = {
    ...cuadricula,
    backgroundImage: cuadricula.backgroundImage.replaceAll('rgba(15,23,42,0.05)', 'rgba(255,255,255,0.06)'),
}
</script>

<template>
    <Head title="Restablecer contraseña" />

    <div class="flex min-h-screen flex-col lg:flex-row">
        <section
            class="relative flex flex-1 flex-col items-center justify-center overflow-hidden bg-slate-900 px-6 py-12 text-center lg:min-h-screen lg:flex-none lg:basis-1/2"
            :style="cuadriculaPanel"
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
                <h1 class="mt-10 max-w-md text-4xl font-light tracking-tight text-white lg:text-5xl">Pakamuros Soft</h1>
                <div class="mt-5 h-0.5 w-16 bg-amber-400"></div>
            </div>
        </section>

        <section
            class="flex flex-none items-center justify-center bg-slate-100 px-5 py-10 lg:min-h-screen lg:flex-1 lg:py-0"
            :style="cuadricula"
        >
            <div class="w-full max-w-md rounded-md border-t-4 border-amber-500 bg-white p-8 shadow-xl shadow-slate-900/10">
                <div class="flex h-11 w-11 items-center justify-center rounded bg-slate-900 text-amber-400">
                    <KeyRound class="h-5 w-5" />
                </div>

                <h2 class="mt-5 text-2xl font-bold text-slate-900">Nueva contraseña</h2>
                <p class="mt-1 text-sm text-slate-500">Ingresa tu nueva contraseña para continuar.</p>

                <VForm class="mt-7 space-y-5" @submit="enviar">
                    <VInput
                        v-model="form.email"
                        label="Correo electrónico"
                        name="email"
                        type="email"
                        rules="required|email"
                        autocomplete="email"
                        :server-error="form.errors.email"
                    />

                    <VInput
                        v-model="form.password"
                        label="Nueva contraseña"
                        name="password"
                        type="password"
                        rules="required|min:8"
                        autocomplete="new-password"
                        :server-error="form.errors.password"
                    />

                    <VInput
                        v-model="form.password_confirmation"
                        label="Confirmar contraseña"
                        name="password_confirmation"
                        type="password"
                        rules="required|confirmed:@password"
                        autocomplete="new-password"
                    />

                    <button
                        type="submit"
                        class="w-full rounded bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                        :disabled="form.processing"
                    >
                        Restablecer contraseña
                    </button>
                </VForm>
            </div>
        </section>
    </div>
</template>