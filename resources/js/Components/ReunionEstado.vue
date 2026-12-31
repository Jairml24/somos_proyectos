<script setup>
    import { computed, ref } from "vue";
    import { useForm } from "@inertiajs/vue3";
    import VButton from "@/Components/VButton.vue";
    import VModal from "@/Components/VModal.vue";
    import { usePermisos } from "@/composables/usePermisos";

    const props = defineProps({ reunion: { type: Object, required: true } });
    const { can } = usePermisos();

    const estados = {
        programada: { label: "Programada", clase: "bg-sky-100 text-sky-700" },
        realizada: { label: "Realizada", clase: "bg-emerald-100 text-emerald-700" },
        anulada: { label: "Anulada", clase: "bg-red-100 text-red-700" },
    };
    const actual = computed(() => estados[props.reunion.estado] ?? estados.programada);

    const abierto = ref(false);
    const form = useForm({ estado: "", motivo: "" });
    const anulando = computed(() => form.estado === "anulada");

    function abrir(estado) {
        form.estado = estado;
        form.motivo = "";
        form.clearErrors();
        abierto.value = true;
    }

    function guardar() {
        form.patch(route("agenda.estado", props.reunion.id), {
            preserveScroll: true,
            onSuccess: () => (abierto.value = false),
        });
    }
</script>

<template>
    <div class="mt-2 border-t border-slate-200 pt-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="rounded-full px-2 py-0.5 text-xs font-semibold" :class="actual.clase">{{ actual.label }}</span>

            <div v-if="can('agenda.editar')" class="flex gap-3 text-xs font-semibold">
                <template v-if="reunion.estado === 'programada'">
                    <button type="button" class="text-emerald-700" @click="abrir('realizada')">Realizada</button>
                    <button type="button" class="text-red-600" @click="abrir('anulada')">Anular</button>
                </template>
                <button v-else type="button" class="text-slate-500" @click="abrir('programada')">Reabrir</button>
            </div>
        </div>
        <p v-if="reunion.motivo" class="mt-1 text-xs text-slate-500">{{ reunion.motivo }}</p>

        <VModal v-model="abierto" size="sm" :title="anulando ? 'Anular reunión' : form.estado === 'realizada' ? 'Marcar como realizada' : 'Reabrir reunión'">
            <p v-if="form.estado === 'programada'" class="text-sm text-slate-600">La reunión volverá a estar programada.</p>
            <label v-else class="block text-sm font-medium text-gray-700">
                {{ anulando ? "Motivo de la anulación" : "Observación (opcional)" }}
                <textarea v-model="form.motivo" rows="3" maxlength="255" class="mt-1.5 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm font-normal"></textarea>
            </label>
            <p v-if="form.errors.motivo" class="mt-1 text-sm text-red-500">{{ form.errors.motivo }}</p>

            <template #footer>
                <VButton variant="secondary" @click="abierto = false">Cancelar</VButton>
                <VButton :variant="anulando ? 'danger' : 'success'" :disabled="form.processing || (anulando && !form.motivo.trim())" @click="guardar">
                    Confirmar
                </VButton>
            </template>
        </VModal>
    </div>
</template>