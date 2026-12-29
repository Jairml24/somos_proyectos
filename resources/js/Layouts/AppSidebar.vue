<script setup>
    import { reactive, computed } from "vue";
    import { Link } from "@inertiajs/vue3";
    import { ChevronDown, X, DraftingCompass } from "lucide-vue-next";
    import { navigation } from "@/Config/navigation";
    import { usePermisos } from "@/composables/usePermisos";

    defineProps({
        open: { type: Boolean, default: true },
    });
    defineEmits(["close"]);

    const appName = import.meta.env.VITE_APP_NAME || 'Sistema'
    const { can } = usePermisos();

    // Solo se muestra lo que el usuario tiene permitido
    const links = computed(() =>
        navigation
            .map((link) =>
                link.children
                    ? { ...link, children: link.children.filter((c) => can(c.permiso)) }
                    : link
            )
            .filter((link) => (link.children ? link.children.length > 0 : can(link.permiso)))
    );

    // true/false por cada grupo (usamos el label como key)
    const openGroups = reactive({});

    function groupHasActiveChild(group) {
        return group.children?.some((child) => route().current(child.route)) ?? false;
    }

    // Auto-expandir el grupo si estamos parados en una de sus rutas hijas
    navigation.forEach((link) => {
        if (link.children) {
            openGroups[link.label] = groupHasActiveChild(link);
        }
    });

    function toggleGroup(label) {
        openGroups[label] = !openGroups[label];
    }

    const base = "flex w-full items-center gap-3 border-l-2 px-3 py-2.5 text-sm font-medium transition-colors";
    const activo = "border-amber-400 bg-white/10 text-white";
    const inactivo = "border-transparent text-slate-300 hover:bg-white/5 hover:text-white";
</script>

<template>
    <Transition
        enter-active-class="transition-opacity duration-200"
        leave-active-class="transition-opacity duration-200"
        enter-from-class="opacity-0"
        leave-to-class="opacity-0"
    >
        <div v-if="open" class="fixed inset-0 z-30 bg-black/40 lg:hidden" @click="$emit('close')" />
    </Transition>

    <aside
        class="fixed inset-y-0 left-0 z-40 flex shrink-0 flex-col overflow-hidden bg-slate-900 text-slate-100 transition-all duration-300 ease-in-out lg:static"
        :class="open ? 'w-64' : 'w-0'"
    >
        <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/10 px-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center border border-amber-400 text-amber-400">
                <DraftingCompass :size="20" />
            </span>
            <span class="flex-1 truncate text-base font-semibold">{{ appName }}</span>
            <button type="button" class="text-slate-400 hover:text-white lg:hidden" aria-label="Cerrar menú" @click="$emit('close')">
                <X :size="20" />
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto whitespace-nowrap p-3">
            <template v-for="link in links" :key="link.label">
                <!-- Link simple, sin hijos -->
                <Link
                    v-if="!link.children"
                    :href="route(link.route)"
                    :class="[base, route().current(link.route) ? activo : inactivo]"
                >
                    <component :is="link.icon" :size="18" class="shrink-0" :class="{ 'text-amber-400': route().current(link.route) }" />
                    <span>{{ link.label }}</span>
                </Link>

                <!-- Grupo con submenú -->
                <div v-else>
                    <button
                        type="button"
                        :class="[base, groupHasActiveChild(link) ? 'border-transparent text-white' : inactivo]"
                        @click="toggleGroup(link.label)"
                    >
                        <component :is="link.icon" :size="18" class="shrink-0" :class="{ 'text-amber-400': groupHasActiveChild(link) }" />
                        <span class="flex-1 text-left">{{ link.label }}</span>
                        <ChevronDown :size="16" class="shrink-0 transition-transform" :class="{ 'rotate-180': openGroups[link.label] }" />
                    </button>

                    <Transition
                        enter-active-class="transition-all duration-200 ease-out"
                        leave-active-class="transition-all duration-150 ease-in"
                        enter-from-class="max-h-0 opacity-0"
                        enter-to-class="max-h-96 opacity-100"
                        leave-from-class="max-h-96 opacity-100"
                        leave-to-class="max-h-0 opacity-0"
                    >
                        <div v-show="openGroups[link.label]" class="ml-5 mt-1 space-y-1 overflow-hidden border-l border-white/15 pl-3">
                            <Link
                                v-for="child in link.children"
                                :key="child.route"
                                :href="route(child.route)"
                                class="block px-3 py-1.5 text-sm transition-colors"
                                :class="route().current(child.route) ? 'bg-amber-400 font-medium text-slate-900' : 'text-slate-400 hover:bg-white/5 hover:text-white'"
                            >
                                {{ child.label }}
                            </Link>
                        </div>
                    </Transition>
                </div>
            </template>
        </nav>
    </aside>
</template>