import { onBeforeUnmount, ref, watch } from 'vue';

/** Charts are drawn at their real size, so that their text and lines do not stretch */
export function useWidth() {
    const element = ref(null);
    const width = ref(0);
    const observer = new ResizeObserver(([entry]) => { width.value = entry.contentRect.width; });

    watch(element, (now, before) => {
        if (before) observer.unobserve(before);
        if (now) observer.observe(now);
    });

    onBeforeUnmount(() => observer.disconnect());

    return { element, width };
}
