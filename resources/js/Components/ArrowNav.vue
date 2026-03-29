<template>
  <div
    class="ArrowNav"
    :class="'text-' + props.color"
    @click="handleClick"
  >
    <i :class="'fa fa-arrow-' + props.direction + ' ' + props.size"></i>
  </div>
</template>

<script setup>
const props = defineProps({
  routeFunction: Function,
  url: String,
  color: String,
  size: String,
  direction: String,
})

// fungsi fallback
function handleClick() {
  if (props.routeFunction) {
    props.routeFunction()
  } else if (props.url) {
    // fallback: misalnya redirect ke url
    window.location.href = props.url
  } else {
    console.warn('Tidak ada routeFunction atau url yang diberikan')
  }
}
</script>

<style scoped>
.ArrowNav {
  cursor: pointer;
  transition: all 0.3s ease;
}

.ArrowNav:hover {
  transform: scale(1.1);
}

.ArrowNav:active {
  transform: scale(0.9);
  opacity: 0.5;
}

.ArrowNav:disabled {
  cursor: not-allowed;
  opacity: 0.5;
}
</style>

