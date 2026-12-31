<script setup>
    import { computed, ref } from "vue";
    import { useForm } from "@inertiajs/vue3";
    import { Pencil, Plus, Power, Trash2 } from "lucide-vue-next";
    import AppLayout from "@/Layouts/AppLayout.vue";
    import VButton from "@/Components/VButton.vue";
    import VInput from "@/Components/VInput.vue";
    import VSelect from "@/Components/VSelect.vue";
    import VForm from "@/Components/VForm.vue";
    import VModal from "@/Components/VModal.vue";
    import VConfirm from "@/Components/VConfirm.vue";
    import { usePermisos } from "@/composables/usePermisos";

    defineProps({ formas: { type: Array, required: true } });

    const { can } = usePermisos();
    const opcionesCuotas = Array.from({ length: 12 }, (_, i) => ({ value: i + 1, label: `${i + 1}` }));

    // Reparte 100 % en partes iguales; la última cuota absorbe el redondeo
    function repartir(n) {
        const base = Math.floor(10000 / n);
        return Array.from({ length: n }, (_, i) => ({
            porcentaje: String((i === n - 1 ? 10000 - base * (n - 1) : base) / 100),
        }));
    }

    const aNumero = (v) => String(v).replace(",", ".");

    const form = useForm({ nombre: "", cuotas: repartir(1) });
    const mostrarForm = ref(false);
    const editando = ref(null);
    const formKey = ref(0);

    const total = computed(
        () => form.cuotas.reduce((s, c) => s + Math.round((Number(aNumero(c.porcentaje)) || 0) * 100), 0) / 100,
    );

    function cambiarCuotas(n) {
        if (Number(n) !== form.cuotas.length) form.cuotas = repartir(Number(n));
    }

    function abrirForm(forma = null) {
        editando.value = forma?.id ?? null;
        form.defaults({
            nombre: forma?.nombre ?? "",
            cuotas: forma?.cuotas.length
                ? forma.cuotas.map((c) => ({ porcentaje: String(Number(c.porcentaje)) }))
                : repartir(1),
        });
        form.reset();
        form.clearErrors();
        formKey.value++;
        mostrarForm.value = true;
    }

    function guardar() {
        const opciones = { preserveScroll: true, onSuccess: () => (mostrarForm.value = false) };

        form.transform((d) => ({
            ...d,
            cuotas: d.cuotas.map((c) => ({ porcentaje: aNumero(c.porcentaje) })),
        }));

        if (editando.value) form.put(route("formas_pago.update", editando.value), opciones);
        else form.post(route("formas_pago.store"), opciones);
    }

    const seleccionado = ref(null);
    const mostrarEstado = ref(false);
    const mostrarEliminar = ref(false);
    const accion = useForm({});

    function pedir(tipo, forma) {
        seleccionado.value = forma;
        if (tipo === "estado") mostrarEstado.value = true;
        else mostrarEliminar.value = true;
    }

    function confirmarEstado() {
        accion.patch(route("formas_pago.estado", seleccionado.value.id), {
            preserveScroll: true,
            onSuccess: () => (mostrarEstado.value = false),
        });
    }

    function confirmarEliminar() {
        accion.delete(route("formas_pago.destroy", seleccionado.value.id), {
            preserveScroll: true,
            onSuccess: () => (mostrarEliminar.value = false),
        });
    }
</script>

<template>
    <AppLayout title="Formas de pago">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-slate-500">{{ formas.length }} registradas</p>
            <VButton v-if="can('formas_pago.crear')" variant="success" class="inline-flex items-center gap-2" @click="abrirForm()">
                <Plus :size="16" :stroke-width="2.5" />
                Nueva forma de pago
            </VButton>
        </div>

        <div v-if="!formas.length" class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
            Todavía no hay formas de pago.
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <article
                v-for="f in formas"
                :key="f.id"
                class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md"
                :class="{ 'opacity-60': !f.activo }"
            >
                <header class="mb-4 flex items-start justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-slate-900">{{ f.nombre }}</h2>
                        <p class="text-xs text-slate-500">{{ f.cuotas.length }} {{ f.cuotas.length === 1 ? "cuota" : "cuotas" }}</p>
                    </div>
                    <span
                        class="rounded-full px-2.5 py-0.5 text-xs font-semibold"
                        :class="f.activo ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600'"
                    >
                        {{ f.activo ? "Activo" : "Inactivo" }}
                    </span>
                </header>

                <!-- Barra de reparto -->
                <div class="mb-4 flex h-2.5 gap-0.5 overflow-hidden rounded-full bg-slate-100">
                    <div
                        v-for="(c, i) in f.cuotas"
                        :key="c.id"
                        :class="i % 2 ? 'bg-primary-400' : 'bg-primary-600'"
                        :style="{ width: `${c.porcentaje}%` }"
                    />
                </div>

                <ul class="flex-1 divide-y divide-slate-100 text-sm">
                    <li v-for="c in f.cuotas" :key="c.id" class="flex justify-between py-2">
                        <span class="text-slate-600">Cuota {{ c.numero }}</span>
                        <span class="font-semibold text-slate-900">{{ Number(c.porcentaje) }} %</span>
                    </li>
                    <li v-if="!f.cuotas.length" class="py-2 text-amber-600">Sin cuotas: edítala para asignarlas.</li>
                </ul>

                <footer class="mt-4 flex justify-end gap-1 border-t border-slate-100 pt-3">
                    <button v-if="can('formas_pago.editar')" type="button" title="Editar" class="rounded-md p-2 text-primary-600 hover:bg-primary-50" @click="abrirForm(f)">
                        <Pencil :size="16" />
                    </button>
                    <button v-if="can('formas_pago.estado')" type="button" :title="f.activo ? 'Desactivar' : 'Activar'" class="rounded-md p-2 hover:bg-slate-100" :class="f.activo ? 'text-amber-600' : 'text-emerald-600'" @click="pedir('estado', f)">
                        <Power :size="16" />
                    </button>
                    <button v-if="can('formas_pago.eliminar')" type="button" title="Eliminar" class="rounded-md p-2 text-red-600 hover:bg-red-50" @click="pedir('eliminar', f)">
                        <Trash2 :size="16" />
                    </button>
                </footer>
            </article>
        </div>

        <VModal v-model="mostrarForm" :title="editando ? 'Editar forma de pago' : 'Nueva forma de pago'">
            <VForm id="form-forma" :key="formKey" class="space-y-4" @submit="guardar">
                <div class="grid gap-4 sm:grid-cols-[1fr_140px]">
                    <VInput label="Forma de pago" name="nombre" rules="required|max:100" v-model="form.nombre" :server-error="form.errors.nombre" />
                    <VSelect label="N.° de cuotas" name="numero_cuotas" rules="required" :options="opcionesCuotas" :model-value="form.cuotas.length" @update:model-value="cambiarCuotas" />
                </div>

                <div class="grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-3">
                    <VInput
                        v-for="(c, i) in form.cuotas"
                        :key="i"
                        v-model="c.porcentaje"
                        :label="`Cuota ${i + 1} (%)`"
                        :name="`porcentaje_${i}`"
                        rules="required"
                        :server-error="form.errors[`cuotas.${i}.porcentaje`]"
                    />
                </div>

                <div
                    class="flex justify-between rounded-lg px-4 py-2 text-sm font-semibold"
                    :class="total === 100 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600'"
                >
                    <span>{{ total === 100 ? "Reparto completo" : "Debe sumar 100 %" }}</span>
                    <span>{{ total }} %</span>
                </div>
                <p v-if="form.errors.cuotas" class="text-sm text-red-500">{{ form.errors.cuotas }}</p>
            </VForm>

            <template #footer>
                <VButton variant="secondary" @click="mostrarForm = false">Cancelar</VButton>
                <VButton variant="success" type="submit" form="form-forma" :disabled="form.processing || total !== 100">
                    {{ editando ? "Guardar cambios" : "Registrar" }}
                </VButton>
            </template>
        </VModal>

        <VConfirm
            v-model="mostrarEstado"
            :title="seleccionado?.activo ? 'Desactivar forma de pago' : 'Activar forma de pago'"
            :confirm-text="seleccionado?.activo ? 'Desactivar' : 'Activar'"
            :variant="seleccionado?.activo ? 'danger' : 'success'"
            :loading="accion.processing"
            @confirm="confirmarEstado"
        >
            Se {{ seleccionado?.activo ? "desactivará" : "activará" }}
            <span class="font-semibold text-slate-900">{{ seleccionado?.nombre }}</span>.
        </VConfirm>

        <VConfirm v-model="mostrarEliminar" title="Eliminar forma de pago" confirm-text="Eliminar" :loading="accion.processing" @confirm="confirmarEliminar">
            Se eliminará <span class="font-semibold text-slate-900">{{ seleccionado?.nombre }}</span>.
            Esta acción no se puede deshacer.
        </VConfirm>
    </AppLayout>
</template>