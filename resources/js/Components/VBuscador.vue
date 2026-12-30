<script setup>
    import { computed, ref, watch } from "vue";
    import { useField } from "vee-validate";
    import { Search } from "lucide-vue-next";

    const props = defineProps({
        label: { type: String, default: "Buscar" },
        name: { type: String, required: true },
        rules: { type: String, default: "" },
        // [{ value, label, detalle? }]
        options: { type: Array, default: () => [] },
        placeholder: { type: String, default: "Escribe para buscar…" },
        modelValue: { type: [String, Number], default: "" },
        serverError: { type: String, default: "" },
    });

    const emit = defineEmits(["update:modelValue"]);

    const { value, errorMessage, meta, handleBlur } = useField(
        () => props.name,
        props.rules,
        { initialValue: props.modelValue ?? "", validateOnMount: false, label: props.label },
    );

    watch(value, (v) => emit("update:modelValue", v));
    watch(() => props.modelValue, (v) => (value.value = v ?? ""));

    const abierto = ref(false);
    const texto = ref("");
    const activo = ref(0); // opción resaltada
    const lista = ref(null);

    const seleccionada = computed(() => props.options.find((o) => o.value === value.value));
    const error = computed(() => (meta.touched && errorMessage.value) || props.serverError);

    // Ignora mayúsculas y tildes
    const normalizar = (s) => String(s ?? "").normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();

    const filtradas = computed(() => {
        const q = normalizar(texto.value.trim());
        return props.options.filter((o) => normalizar(`${o.label} ${o.detalle ?? ""}`).includes(q));
    });

    // La lista solo se abre al escribir
    function escribir(e) {
        texto.value = e.target.value;
        activo.value = 0;
        abierto.value = texto.value.trim() !== "";
        if (!texto.value) value.value = ""; // borrar el texto quita la selección
    }

    function elegir(opcion) {
        if (!opcion) return;
        value.value = opcion.value;
        abierto.value = false;
    }

    function mover(paso) {
        const total = filtradas.value.length;
        if (!abierto.value || !total) return;
        activo.value = (activo.value + paso + total) % total;
        lista.value?.children[activo.value]?.scrollIntoView({ block: "nearest" });
    }

    function salir(e) {
        abierto.value = false;
        handleBlur(e, true);
    }

    function escape(e) {
        if (!abierto.value) return;
        e.stopPropagation(); // cierra la lista, no el modal
        abierto.value = false;
    }
</script>

<template>
    <div class="w-full">
        <label :for="name" class="mb-1.5 block text-sm font-medium text-gray-700">{{ label }}</label>

        <div class="relative">
            <Search :size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
            <input
                :id="name"
                type="text"
                autocomplete="off"
                role="combobox"
                :aria-expanded="abierto"
                :value="abierto ? texto : seleccionada?.label ?? ''"
                :placeholder="placeholder"
                class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-9 pr-3 text-sm text-gray-900 shadow-sm outline-none transition focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20"
                :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500/20': error }"
                @focus="$event.target.select()"
                @input="escribir"
                @blur="salir"
                @keydown.down.prevent="mover(1)"
                @keydown.up.prevent="mover(-1)"
                @keydown.enter.prevent="abierto && elegir(filtradas[activo])"
                @keydown.esc="escape"
            />

            <ul
                v-show="abierto"
                ref="lista"
                role="listbox"
                class="absolute z-20 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white py-1 shadow-lg"
                @mousedown.prevent
            >
                <li
                    v-for="(o, i) in filtradas"
                    :key="o.value"
                    role="option"
                    :aria-selected="o.value === value"
                    class="cursor-pointer px-3 py-2 text-sm"
                    :class="i === activo ? 'bg-primary-50 text-primary-700' : 'text-gray-900'"
                    @mouseenter="activo = i"
                    @click="elegir(o)"
                >
                    <span class="block font-medium">{{ o.label }}</span>
                    <span v-if="o.detalle" class="block text-xs text-gray-500">{{ o.detalle }}</span>
                </li>
                <li v-if="!filtradas.length" class="px-3 py-2 text-sm text-gray-400">Sin resultados</li>
            </ul>
        </div>

        <span v-if="error" class="mt-1.5 block text-sm text-red-500">{{ error }}</span>
    </div>
</template>