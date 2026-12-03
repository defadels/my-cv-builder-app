<script setup lang="ts">
import type { HTMLAttributes } from 'vue';
import { FileText } from '@lucide/vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <FileText :class="className" v-bind="$attrs" aria-hidden="true" />
</template>
