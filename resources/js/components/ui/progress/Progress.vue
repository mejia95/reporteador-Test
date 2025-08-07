<script setup lang="ts">
import type { HTMLAttributes } from 'vue'
import { reactiveOmit } from '@vueuse/core'
import {
  ProgressIndicator,
  ProgressRoot,
  type ProgressRootProps,
} from 'reka-ui'
import { cn } from '@/lib/utils'

const props = withDefaults(
  defineProps<ProgressRootProps & { class?: HTMLAttributes['class'], indeterminate?: boolean }>(),
  {
    modelValue: 0,
    indeterminate: false,
  },
)

const delegatedProps = reactiveOmit(props, 'class')
</script>

<template>
  <ProgressRoot
    data-slot="progress"
    v-bind="delegatedProps"
    :class="
      cn(
        'bg-primary/20 relative h-2 w-full overflow-hidden rounded-full',
        props.class,
      )
    "
  >
    <template v-if="props.indeterminate">
      <div
        class="absolute left-0 top-0 h-full w-1/3 bg-primary animate-indeterminate rounded-full"
        style="min-width: 80px;"
      ></div>
    </template>
    <template v-else>
      <ProgressIndicator
        data-slot="progress-indicator"
        class="bg-primary h-full w-full flex-1 transition-all"
        :style="`transform: translateX(-${100 - (props.modelValue ?? 0)}%);`"
      />
    </template>
  </ProgressRoot>
</template>

<style scoped>
@keyframes indeterminate {
  0% {
    left: -40%;
    width: 30%;
  }
  50% {
    left: 35%;
    width: 40%;
  }
  100% {
    left: 100%;
    width: 30%;
  }
}
.animate-indeterminate {
  position: absolute;
  animation: indeterminate 1.2s infinite cubic-bezier(0.4, 0, 0.2, 1);
}
</style>
