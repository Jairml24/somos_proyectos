<script>
    // Fuera del componente: se conserva al cambiar de página y al recargar
    import { ref as refGlobal } from "vue";

    const CLAVE_STORAGE = "avisos-cerrados";

    function leerCerrados() {
        try {
            return JSON.parse(localStorage.getItem(CLAVE_STORAGE)) ?? [];
        } catch {
            return [];
        }
    }

    const descartados = refGlobal(leerCerrados());

    function descartar(clave) {
        // Se guardan solo los últimos 50 para que no crezca sin fin
        descartados.value = [...descartados.value, clave].slice(-50);
        try {
            localStorage.setItem(CLAVE_STORAGE, JSON.stringify(descartados.value));
        } catch {}
    }
</script>

<script setup>
    import { computed, onMounted, onUnmounted, ref } from "vue";
    import { Link, router, usePage } from "@inertiajs/vue3";
    import { Bell, X } from "lucide-vue-next";
    import { useClickOutside } from "@/composables/useClickOutside";
    import { usePermisos } from "@/composables/usePermisos";

    const page = usePage();
    const { can } = usePermisos();

    const abierto = ref(false);
    const caja = ref(null);
    useClickOutside(caja, () => (abierto.value = false));

    const ahora = ref(new Date());
    let reloj;
    onMounted(() => {
        reloj = setInterval(() => {
            ahora.value = new Date();
            router.reload({ only: ["avisos"], showProgress: false });
        }, 60000);
    });
    onUnmounted(() => clearInterval(reloj));

    function preparar(r) {
        const inicio = new Date(`${r.fecha}T${r.hora_inicio}`);
        const fin = new Date(`${r.fecha}T${r.hora_fin}`);
        if (ahora.value >= fin) return null;

        const minutos = Math.ceil((inicio - ahora.value) / 60000);
        let estado = "";
        if (minutos <= 0) estado = "En curso";
        else if (minutos <= 30) estado = `En ${minutos} min`;

        return {
            ...r,
            estado,
            esHoy: inicio.toDateString() === ahora.value.toDateString(),
            clave: `${r.id}-${r.fecha}-${r.hora_inicio}`,
        };
    }

    const avisos = computed(() => (page.props.avisos ?? []).map(preparar).filter(Boolean));

    const grupos = computed(() =>
        [
            { titulo: "Hoy", items: avisos.value.filter((r) => r.esHoy) },
            { titulo: "Mañana", items: avisos.value.filter((r) => !r.esHoy) },
        ].filter((g) => g.items.length),
    );

    const urgentes = computed(() => avisos.value.filter((r) => r.estado && !descartados.value.includes(r.clave)));
</script>

<template>
    <div v-if="can('agenda.ver')" ref="caja" class="relative">
        <button type="button" class="relative rounded-full p-2 text-slate-600 hover:bg-slate-100" aria-label="Reuniones de hoy y mañana" @click="abierto = !abierto">
            <Bell :size="20" />
            <span v-if="avisos.length" class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white">
                {{ avisos.length }}
            </span>
        </button>

        <div v-if="abierto" class="fixed inset-x-3 top-16 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-80">
            <div class="border-b border-slate-100 px-4 py-3">
                <p class="text-sm font-semibold text-slate-900">Reuniones próximas</p>
                <p class="text-xs text-slate-400">Solo se muestran las de hoy y mañana</p>
            </div>

            <p v-if="!avisos.length" class="px-4 py-6 text-center text-sm text-slate-400">No tienes reuniones hoy ni mañana.</p>

            <div class="max-h-80 overflow-y-auto">
                <section v-for="g in grupos" :key="g.titulo">
                    <h4 class="bg-slate-50 px-4 py-1.5 text-xs font-semibold uppercase text-slate-500">{{ g.titulo }}</h4>
                    <Link v-for="r in g.items" :key="r.clave" :href="route('agenda.index')" class="block border-b border-slate-50 px-4 py-3 text-sm hover:bg-slate-50">
                        <span class="text-xs font-semibold" :class="r.estado ? 'text-red-600' : 'text-primary-700'">
                            <template v-if="r.estado">{{ r.estado }} · </template>{{ r.hora_inicio }} – {{ r.hora_fin }}
                        </span>
                        <span class="block font-medium text-slate-900">{{ r.titulo }}</span>
                        <span class="block text-slate-500">{{ r.cliente }}</span>
                    </Link>
                </section>
            </div>

            <Link :href="route('agenda.index')" class="block border-t border-slate-100 px-4 py-2.5 text-center text-xs font-semibold text-primary-700 hover:bg-slate-50">
                Ver todas en la agenda
            </Link>
        </div>

        <Teleport to="body">
            <div class="fixed bottom-4 right-4 z-40 flex w-72 flex-col gap-2">
                <div v-for="r in urgentes" :key="r.clave" role="alert" class="flex items-start gap-3 rounded-xl border-l-4 border-amber-500 bg-white p-3 text-sm shadow-xl">
                    <Link :href="route('agenda.index')" class="min-w-0 flex-1">
                        <span class="block text-xs font-semibold text-amber-600">{{ r.estado }} · {{ r.hora_inicio }}</span>
                        <span class="block truncate font-semibold text-slate-900">{{ r.titulo }}</span>
                        <span class="block truncate text-slate-500">{{ r.cliente }}</span>
                    </Link>
                    <button type="button" class="text-slate-400 hover:text-slate-700" aria-label="Cerrar aviso" @click="descartar(r.clave)">
                        <X :size="16" />
                    </button>
                </div>
            </div>
        </Teleport>
    </div>
</template>