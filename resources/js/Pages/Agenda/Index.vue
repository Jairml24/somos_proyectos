<script setup>
    import { computed, ref } from "vue";
    import { useForm } from "@inertiajs/vue3";
    import { Building2, ChevronLeft, ChevronRight, Clock, MapPin, Plus, Video } from "lucide-vue-next";
    import AppLayout from "@/Layouts/AppLayout.vue";
    import VButton from "@/Components/VButton.vue";
    import VInput from "@/Components/VInput.vue";
    import VForm from "@/Components/VForm.vue";
    import VModal from "@/Components/VModal.vue";
    import VConfirm from "@/Components/VConfirm.vue";
    import VBuscador from "@/Components/VBuscador.vue";
    import ClienteModal from "@/Components/ClienteModal.vue";
    import ReunionEstado from "@/Components/ReunionEstado.vue";
    import { usePermisos } from "@/composables/usePermisos";

    const props = defineProps({
        reuniones: { type: Array, required: true },
        clientes: { type: Array, required: true },
        ubicaciones: { type: Array, required: true },
    });

    const { can } = usePermisos();

    const modalidades = [
        { value: "virtual", label: "Virtual", icono: Video },
        { value: "estudio", label: "En el estudio", icono: Building2 },
        { value: "fuera", label: "Fuera", icono: MapPin },
    ];
    const modalidad = (valor) => modalidades.find((m) => m.value === valor) ?? modalidades[1];

    const soles = (n) => new Intl.NumberFormat("es-PE", { style: "currency", currency: "PEN" }).format(n);

    // Fecha local YYYY-MM-DD (toISOString cambiaría el día por la zona horaria)
    const iso = (d) =>
        `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
    const hoy = iso(new Date());
    const dia = (f) => f.slice(0, 10);

    // ---------- Calendario ----------
    const mes = ref(new Date(new Date().getFullYear(), new Date().getMonth(), 1));
    const elegido = ref(hoy);

    const tituloMes = computed(() => mes.value.toLocaleDateString("es-PE", { month: "long", year: "numeric" }));
    const tituloDia = computed(() =>
        new Date(`${elegido.value}T00:00`).toLocaleDateString("es-PE", { weekday: "long", day: "numeric", month: "long" }),
    );

    const porDia = computed(() => {
        const grupos = {};
        for (const r of props.reuniones) (grupos[dia(r.fecha)] ??= []).push(r);
        return grupos;
    });

    // 6 semanas empezando en lunes
    const celdas = computed(() => {
        const y = mes.value.getFullYear();
        const m = mes.value.getMonth();
        const desfase = (mes.value.getDay() + 6) % 7;
        return Array.from({ length: 42 }, (_, i) => {
            const d = new Date(y, m, 1 - desfase + i);
            return { fecha: iso(d), numero: d.getDate(), delMes: d.getMonth() === m };
        });
    });

    function moverMes(n) {
        mes.value = new Date(mes.value.getFullYear(), mes.value.getMonth() + n, 1);
    }

    function irHoy() {
        mes.value = new Date(new Date().getFullYear(), new Date().getMonth(), 1);
        elegido.value = hoy;
    }

    // ---------- Formulario ----------
    const vacio = {
        modalidad: "estudio",
        cliente_id: "",
        titulo: "",
        fecha: "",
        hora_inicio: "09:00",
        hora_fin: "10:00",
        cobrado: "",
        monto: "",
        ubicacion_id: "",
        lugar: "",
        apuntes: "",
    };
    const form = useForm({ ...vacio });
    const mostrarForm = ref(false);
    const editando = ref(null);
    const formKey = ref(0);

    const opcionesCliente = computed(() =>
        props.clientes
            .filter((c) => c.activo || c.id === form.cliente_id)
            .map((c) => ({ value: c.id, label: c.nombre, detalle: c.numero_documento })),
    );

    const opcionesUbicacion = computed(() =>
        props.ubicaciones
            .filter((u) => u.activo || u.id === form.ubicacion_id)
            .map((u) => ({ value: u.id, label: u.distrito, detalle: `${u.provincia} · ${u.region}` })),
    );

    // Para mostrar provincia y región de lo elegido
    const ubicacionElegida = computed(() => props.ubicaciones.find((u) => u.id === form.ubicacion_id));

    // Solo números, un punto y máximo dos decimales
    function escribirMonto(e) {
        const limpio = e.target.value.replace(",", ".").replace(/[^\d.]/g, "");
        form.monto = limpio.match(/^\d{0,8}(\.\d{0,2})?/)[0];
        e.target.value = form.monto;
    }

    function abrirForm(r = null) {
        editando.value = r?.id ?? null;
        const datos = Object.fromEntries(Object.keys(vacio).map((k) => [k, r ? r[k] ?? "" : vacio[k]]));
        datos.fecha = r ? dia(r.fecha) : elegido.value;
        form.defaults(datos);
        form.reset();
        form.clearErrors();
        formKey.value++;
        mostrarForm.value = true;
    }

    function guardar() {
        const opciones = {
            preserveScroll: true,
            onSuccess: () => {
                elegido.value = form.fecha;
                mes.value = new Date(`${form.fecha.slice(0, 7)}-01T00:00`);
                mostrarForm.value = false;
            },
        };

        if (editando.value) form.put(route("agenda.update", editando.value), opciones);
        else form.post(route("agenda.store"), opciones);
    }

    // ---------- Cliente nuevo ----------
    const mostrarCliente = ref(false);

    function clienteCreado(numero) {
        const nuevo = props.clientes
            .filter((c) => c.numero_documento === numero)
            .sort((a, b) => b.id - a.id)[0];

        if (nuevo) form.cliente_id = nuevo.id;
    }

    // ---------- Eliminar ----------
    const seleccionada = ref(null);
    const mostrarEliminar = ref(false);
    const accion = useForm({});

    function pedirEliminar(r) {
        seleccionada.value = r;
        mostrarEliminar.value = true;
    }

    function eliminar() {
        accion.delete(route("agenda.destroy", seleccionada.value.id), {
            preserveScroll: true,
            onSuccess: () => (mostrarEliminar.value = false),
        });
    }
</script>

<template>
    <AppLayout title="Agenda">
        <div class="grid gap-4 lg:grid-cols-[1fr_20rem]">
            <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <header class="mb-4 flex items-center justify-between gap-2">
                    <h2 class="text-lg font-semibold capitalize text-slate-900">{{ tituloMes }}</h2>
                    <div class="flex items-center gap-1">
                        <button type="button" class="rounded-lg p-2 hover:bg-slate-100" aria-label="Mes anterior" @click="moverMes(-1)">
                            <ChevronLeft :size="18" />
                        </button>
                        <VButton variant="secondary" @click="irHoy">Hoy</VButton>
                        <button type="button" class="rounded-lg p-2 hover:bg-slate-100" aria-label="Mes siguiente" @click="moverMes(1)">
                            <ChevronRight :size="18" />
                        </button>
                    </div>
                </header>

                <div class="grid grid-cols-7 pb-2 text-center text-xs font-semibold uppercase text-slate-400">
                    <span v-for="d in ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom']" :key="d">{{ d }}</span>
                </div>

                <div class="grid grid-cols-7 gap-1">
                    <button
                        v-for="c in celdas"
                        :key="c.fecha"
                        type="button"
                        class="flex min-h-16 min-w-0 flex-col items-stretch gap-1 rounded-xl border p-1.5 text-left transition sm:min-h-24"
                        :class="[
                            c.fecha === elegido ? 'border-primary-500 ring-2 ring-primary-500/20' : 'border-slate-100 hover:bg-slate-50',
                            c.delMes ? 'text-slate-700' : 'bg-slate-50 text-slate-300',
                        ]"
                        @click="elegido = c.fecha"
                    >
                        <span
                            class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-semibold"
                            :class="{ 'bg-primary-600 text-white': c.fecha === hoy }"
                        >
                            {{ c.numero }}
                        </span>
                        <span
                            v-for="r in (porDia[c.fecha] ?? []).slice(0, 2)"
                            :key="r.id"
                            class="truncate rounded-md px-1.5 py-0.5 text-[11px] font-medium"
                            :class="{
                                'bg-primary-50 text-primary-700': r.estado === 'programada',
                                'bg-emerald-50 text-emerald-700': r.estado === 'realizada',
                                'bg-slate-100 text-slate-400 line-through': r.estado === 'anulada',
                            }"
                        >
                            {{ r.hora_inicio }} <span class="hidden sm:inline">{{ r.cliente }}</span>
                        </span>
                        <span v-if="(porDia[c.fecha]?.length ?? 0) > 2" class="text-[11px] text-slate-400">
                            +{{ porDia[c.fecha].length - 2 }} más
                        </span>
                    </button>
                </div>
            </section>

            <aside class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <h3 class="mb-3 font-semibold capitalize text-slate-900">{{ tituloDia }}</h3>
                <VButton v-if="can('agenda.crear')" variant="success" class="mb-4 inline-flex w-full items-center justify-center gap-2" @click="abrirForm()">
                    <Plus :size="16" /> Agendar reunión
                </VButton>

                <p v-if="!porDia[elegido]" class="text-sm text-slate-400">No hay reuniones este día.</p>

                <article v-for="r in porDia[elegido]" :key="r.id" class="mb-3 rounded-xl border-l-4 border-primary-500 bg-slate-50 p-3 text-sm">
                    <p class="flex items-center gap-1.5 text-xs font-semibold text-primary-700">
                        <Clock :size="13" /> {{ r.hora_inicio }} – {{ r.hora_fin }}
                    </p>
                    <p class="mt-1 font-semibold text-slate-900">{{ r.titulo }}</p>
                    <p class="text-slate-600">{{ r.cliente }}<span v-if="r.telefono"> · {{ r.telefono }}</span></p>

                    <p class="mt-2 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1 rounded-full bg-white px-2 py-0.5 text-xs font-medium text-slate-600 ring-1 ring-slate-200">
                            <component :is="modalidad(r.modalidad).icono" :size="12" /> {{ modalidad(r.modalidad).label }}
                        </span>
                        <span
                            v-if="r.modalidad === 'fuera'"
                            class="rounded-full px-2 py-0.5 text-xs font-semibold"
                            :class="r.cobrado ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'"
                        >
                            {{ r.cobrado ? "Cobrado" : "No cobrado" }}
                            <template v-if="r.cobrado && r.monto"> · {{ soles(r.monto) }}</template>
                        </span>
                    </p>
                    <template v-if="r.modalidad === 'fuera'">
                        <p v-if="r.lugar" class="mt-1 text-slate-600">{{ r.lugar }}</p>
                        <p v-if="r.ubicacion" class="text-xs text-slate-500">{{ r.ubicacion }}</p>
                    </template>

                    <p v-if="r.apuntes" class="mt-2 whitespace-pre-line text-slate-600">{{ r.apuntes }}</p>
                    <ReunionEstado :reunion="r" />
                    <div class="mt-2 flex gap-3 text-xs font-semibold">
                        <button v-if="can('agenda.editar')" type="button" class="text-primary-700" @click="abrirForm(r)">Editar</button>
                        <button v-if="can('agenda.eliminar')" type="button" class="text-red-600" @click="pedirEliminar(r)">Eliminar</button>
                    </div>
                </article>
            </aside>
        </div>

        <VModal v-model="mostrarForm" size="lg" :title="editando ? 'Editar reunión' : 'Agendar reunión'">
            <VForm id="form-reunion" :key="formKey" class="grid gap-4 sm:grid-cols-3" @submit="guardar">
                <fieldset class="sm:col-span-3">
                    <legend class="mb-1.5 text-sm font-medium text-gray-700">¿Dónde será la reunión?</legend>
                    <div class="grid grid-cols-3 gap-2">
                        <label
                            v-for="m in modalidades"
                            :key="m.value"
                            class="flex cursor-pointer flex-col items-center gap-1 rounded-xl border p-3 text-center text-sm font-medium transition has-[:focus-visible]:ring-2"
                            :class="form.modalidad === m.value ? 'border-primary-500 bg-primary-50 text-primary-700' : 'border-gray-300 text-gray-600 hover:bg-gray-50'"
                        >
                            <input v-model="form.modalidad" type="radio" name="modalidad" :value="m.value" class="sr-only" />
                            <component :is="m.icono" :size="20" />
                            {{ m.label }}
                        </label>
                    </div>
                    <span v-if="form.errors.modalidad" class="mt-1.5 block text-sm text-red-500">{{ form.errors.modalidad }}</span>
                </fieldset>

                <div v-if="form.modalidad === 'fuera'" class="grid gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:col-span-3">
                    <fieldset>
                        <legend class="mb-1.5 text-sm font-medium text-gray-700">¿La visita es cobrada?</legend>
                        <div class="flex gap-6 text-sm text-gray-700">
                            <label class="flex cursor-pointer items-center gap-2">
                                <input v-model="form.cobrado" type="radio" name="cobrado" :value="true" /> Cobrado
                            </label>
                            <label class="flex cursor-pointer items-center gap-2">
                                <input v-model="form.cobrado" type="radio" name="cobrado" :value="false" /> No cobrado
                            </label>
                        </div>
                        <span v-if="form.errors.cobrado" class="mt-1.5 block text-sm text-red-500">{{ form.errors.cobrado }}</span>
                    </fieldset>

                    <div v-if="form.cobrado === true">
                        <label for="monto" class="mb-1.5 block text-sm font-medium text-gray-700">Monto</label>
                        <div class="relative sm:w-48">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">S/</span>
                            <input
                                id="monto"
                                type="text"
                                inputmode="decimal"
                                placeholder="0.00"
                                :value="form.monto"
                                class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-9 pr-3 text-right text-sm shadow-sm outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20"
                                :class="{ 'border-red-500': form.errors.monto }"
                                @input="escribirMonto"
                            />
                        </div>
                        <span v-if="form.errors.monto" class="mt-1.5 block text-sm text-red-500">{{ form.errors.monto }}</span>
                    </div>

                    <div>
                        <VBuscador label="Ubicación (distrito)" name="ubicacion_id" rules="required" placeholder="Escribe el distrito…" :options="opcionesUbicacion" v-model="form.ubicacion_id" :server-error="form.errors.ubicacion_id" />
                        <p v-if="ubicacionElegida" class="mt-1.5 text-xs text-slate-500">
                            Provincia: <b>{{ ubicacionElegida.provincia }}</b> · Región: <b>{{ ubicacionElegida.region }}</b>
                        </p>
                    </div>

                    <VInput label="Dirección exacta" name="lugar" rules="required|max:150" v-model="form.lugar" :server-error="form.errors.lugar" />
                </div>

                <div class="flex items-start gap-2 sm:col-span-3">
                    <VBuscador class="min-w-0 flex-1" label="Cliente" name="cliente_id" rules="required" :options="opcionesCliente" v-model="form.cliente_id" :server-error="form.errors.cliente_id" />
                    <VButton v-if="can('clientes.crear')" variant="secondary" type="button" class="mt-[1.6rem] shrink-0" @click="mostrarCliente = true">
                        + Nuevo
                    </VButton>
                </div>
                <VInput class="sm:col-span-3" label="Asunto" name="titulo" rules="required|max:150" v-model="form.titulo" :server-error="form.errors.titulo" />
                <VInput label="Fecha" name="fecha" type="date" rules="required" v-model="form.fecha" :server-error="form.errors.fecha" />
                <VInput label="Desde" name="hora_inicio" type="time" rules="required" v-model="form.hora_inicio" :server-error="form.errors.hora_inicio" />
                <VInput label="Hasta" name="hora_fin" type="time" rules="required" v-model="form.hora_fin" :server-error="form.errors.hora_fin" />
                <label class="text-sm font-medium text-gray-700 sm:col-span-3">
                    Apuntes (¿de qué tratará?)
                    <textarea v-model="form.apuntes" rows="4" maxlength="2000" class="mt-1.5 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-normal"></textarea>
                    <span v-if="form.errors.apuntes" class="text-red-500">{{ form.errors.apuntes }}</span>
                </label>
            </VForm>

            <template #footer>
                <VButton variant="secondary" @click="mostrarForm = false">Cancelar</VButton>
                <VButton variant="success" type="submit" form="form-reunion" :disabled="form.processing">Guardar</VButton>
            </template>
        </VModal>

        <ClienteModal v-model="mostrarCliente" @creado="clienteCreado" />

        <VConfirm v-model="mostrarEliminar" title="Eliminar reunión" confirm-text="Eliminar" :loading="accion.processing" @confirm="eliminar">
            Se eliminará la reunión <span class="font-semibold">{{ seleccionada?.titulo }}</span>.
        </VConfirm>
    </AppLayout>
</template>