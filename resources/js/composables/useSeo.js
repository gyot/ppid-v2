import { isReactive, isRef, onMounted, watch } from 'vue';
import { applySeo } from '@/utils/seo';

export const useSeo = (source) => {
    const sync = () => applySeo(typeof source === 'function' ? source() : source);

    onMounted(sync);

    if (typeof source === 'function' || isRef(source) || isReactive(source)) {
        watch(source, sync, { deep: true });
    }
};
