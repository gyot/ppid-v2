<template>
    <component
        :is="tag"
        :to="to"
        :href="href"
        :target="target"
        class="inline-flex items-center justify-center rounded-2xl px-5 py-3 text-sm font-semibold transition duration-300"
        :class="computedClass"
    >
        <slot />
    </component>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    href: { type: String, default: null },
    to: { type: [String, Object], default: null },
    target: { type: String, default: null },
    variant: { type: String, default: 'primary' },
});

const tag = computed(() => (props.to ? 'RouterLink' : props.href ? 'a' : 'button'));

const computedClass = computed(() => ({
    'bg-brand-blue text-white shadow-soft hover:-translate-y-0.5 hover:bg-sky-600': props.variant === 'primary',
    'bg-white/15 text-white ring-1 ring-white/30 backdrop-blur hover:bg-white/20': props.variant === 'ghost',
    'border border-brand-blue/20 bg-white text-brand-blue hover:border-brand-blue/40 hover:bg-brand-blue/5 dark:border-brand-blue/40 dark:bg-slate-900 dark:text-sky-300':
        props.variant === 'secondary',
    'border border-white/15 bg-slate-950 text-white hover:bg-slate-800': props.variant === 'dark',
}));
</script>
