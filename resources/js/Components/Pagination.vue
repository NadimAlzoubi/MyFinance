<script setup>
import { router } from "@inertiajs/vue3";

const props = defineProps({
  links: Array,
  filters: Object,
});

const go = (url) => {
  if (!url) return;
  router.get(url, props.filters, { preserveState: true });
};
</script>

<template>
  <div class="mt-4 flex justify-center">
    <nav class="flex items-center space-x-1">
      <button
        v-for="(link, i) in links"
        :key="i"
        @click="go(link.url)"
        v-html="link.label"
        class="px-3 py-1 rounded text-sm"
        :class="[
          link.active
            ? 'bg-indigo-600 text-white'
            : link.url
            ? 'bg-gray-200 text-gray-700 hover:bg-gray-300'
            : 'text-gray-400 cursor-not-allowed'
        ]"
      ></button>
    </nav>
  </div>
</template>
