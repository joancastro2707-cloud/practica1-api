<template>
  <div class="min-vh-100 bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#">
          🛒 Control de Inventario — UPTex
        </a>
      </div>
    </nav>

    <div class="container">
      <ProductosList />
    </div>
  </div>
</template>

<script>
import ProductosList from './components/ProductosList.vue'

export default {
  name: 'App',
  components: {
    ProductosList
  }
}
</script>