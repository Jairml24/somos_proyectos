<script setup>
    import { computed, ref, watch, onBeforeUnmount } from "vue";

    const props = defineProps({
        label: { type: String, required: true },
        modelValue: { type: File, default: null },
        url: { type: String, default: null }, // imagen ya guardada
        quitar: { type: Boolean, default: false },
        serverError: { type: String, default: "" },
        disabled: { type: Boolean, default: false },
    });

    const emit = defineEmits(["update:modelValue", "update:quitar"]);
    const input = ref(null);
    const temporal = ref(null);

    const liberar = () => temporal.value && URL.revokeObjectURL(temporal.value);

    watch(
        () => props.modelValue,
        (archivo) => {
            liberar();
            temporal.value = archivo ? URL.createObjectURL(archivo) : null;
            if (!archivo && input.value) input.value.value = "";
        },
    );
    onBeforeUnmount(liberar);

    const vista = computed(() => temporal.value ?? (props.quitar ? null : props.url));

    function elegir(e) {
        emit("update:modelValue", e.target.files[0] ?? null);
        emit("update:quitar", false);
    }

    function eliminar() {
        emit("update:modelValue", null);
        emit("update:quitar", true);
    }
</script>

<template>
    <div class="flex items-center gap-4">
        <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-300 bg-slate-50">
            <img v-if="vista" :src="vista" :alt="label" class="h-full w-full object-contain" />
            <span v-else class="text-xs text-slate-400">Sin imagen</span>
        </div>

        <div class="space-y-1.5">
            <p class="text-sm font-medium text-gray-700">{{ label }} (opcional)</p>
            <template v-if="!disabled">
                <input
                    ref="input"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="block text-sm text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-primary-50 file:px-3 file:py-1.5 file:text-primary-700"
                    @change="elegir"
                />
                <button v-if="vista" type="button" class="text-xs font-semibold text-red-600" @click="eliminar">
                    Quitar imagen
                </button>
            </template>
            <p class="text-xs text-slate-500">JPG, PNG o WEBP, máximo 2 MB.</p>
            <p v-if="serverError" class="text-sm text-red-500">{{ serverError }}</p>
        </div>
    </div>
</template>