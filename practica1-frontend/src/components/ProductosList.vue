<template>
  <div class="row">
    <div class="col-md-4 mb-4">
      <div class="card shadow-sm">
        <div class="card-header text-white" :class="editando ? 'bg-warning text-dark' : 'bg-primary'">
          <h5 class="mb-0">{{ editando ? 'Editar Producto' : 'Nuevo Producto' }}</h5>
        </div>
        <div class="card-body">
          <div v-if="mensaje.texto" :class="['alert', mensaje.clase]" class="alert py-2">
            {{ mensaje.texto }}
          </div>

          <form @submit.prevent="guardarProducto">
            <div class="mb-3">
              <label class="form-label">Nombre:</label>
              <input v-model="form.nombre" type="text" class="form-control" required placeholder="Ej. Teclado Mecánico">
            </div>
            <div class="mb-3">
              <label class="form-label">Descripción:</label>
              <textarea v-model="form.descripcion" class="form-control" rows="2" placeholder="Opcional..."></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Precio ($):</label>
              <input v-model.number="form.precio" type="number" step="0.01" class="form-control" required min="0">
            </div>
            <div class="mb-3">
              <label class="form-label">Stock:</label>
              <input v-model.number="form.stock" type="number" class="form-control" required min="0">
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-success fw-bold">
                {{ editando ? 'Actualizar Cambios' : 'Guardar Producto' }}
              </button>
              <button v-if="editando" type="button" @click="cancelarEdicion" class="btn btn-secondary btn-sm">
                Cancelar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
          <h5 class="mb-0">Inventario de Productos</h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Descripción</th>
                  <th>Precio</th>
                  <th>Stock</th>
                  <th class="text-center">Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="prod in productos" :key="prod.id">
                  <td>{{ prod.id }}</td>
                  <td class="fw-bold">{{ prod.nombre }}</td>
                  <td class="text-muted">{{ prod.descripcion || 'Sin descripción' }}</td>
                  <td>${{ prod.precio }}</td>
                  <td>
                    <span class="badge" :class="prod.stock > 5 ? 'bg-info' : 'bg-danger'">
                      {{ prod.stock }} pzs
                    </span>
                  </td>
                  <td class="text-center">
                    <button @click="cargarDatosEditar(prod)" class="btn btn-sm btn-warning me-1">✏️</button>
                    <button @click="eliminar(prod.id)" class="btn btn-sm btn-danger">🗑️</button>
                  </td>
                </tr>
                <tr v-if="productos.length === 0">
                  <td colspan="6" class="text-center py-4 text-muted">No hay productos en la base de datos.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { getProductos, createProducto, updateProducto, deleteProducto } from '../services/productoService'

export default {
  name: 'ProductosList',
  data() {
    return {
      productos: [],
      editando: false,
      idSeleccionado: null,
      form: { nombre: '', descripcion: '', precio: 0, stock: 0 },
      mensaje: { texto: '', clase: '' }
    }
  },
  methods: {
    async listar() {
      try {
        const res = await getProductos()
        this.productos = res.data
      } catch (err) {
        this.mostrarFeedback('Error al conectar con la API', 'alert-danger')
      }
    },
    async guardarProducto() {
      try {
        if (this.editando) {
          await updateProducto(this.idSeleccionado, this.form)
          this.mostrarFeedback('¡Producto actualizado con éxito!', 'alert-success')
        } else {
          await createProducto(this.form)
          this.mostrarFeedback('¡Producto registrado con éxito!', 'alert-success')
        }
        this.limpiarFormulario()
        this.listar()
      } catch (err) {
        this.mostrarFeedback('Error al guardar datos, revisa las validaciones.', 'alert-danger')
      }
    },
    async eliminar(id) {
      if (confirm('¿Estás seguro de que deseas eliminar este producto?')) {
        try {
          await deleteProducto(id)
          this.mostrarFeedback('Producto eliminado.', 'alert-warning')
          this.listar()
          if (this.idSeleccionado === id) this.cancelarEdicion()
        } catch (err) {
          this.mostrarFeedback('No se pudo eliminar el producto.', 'alert-danger')
        }
      }
    },
    cargarDatosEditar(prod) {
      this.editando = true
      this.idSeleccionado = prod.id
      this.form = { ...prod }
    },
    cancelarEdicion() {
      this.limpiarFormulario()
    },
    limpiarFormulario() {
      this.editando = false
      this.idSeleccionado = null
      this.form = { nombre: '', descripcion: '', precio: 0, stock: 0 }
    },
    mostrarFeedback(texto, clase) {
      this.mensaje = { texto, clase }
      setTimeout(() => { this.mensaje.texto = '' }, 4000)
    }
  },
  mounted() {
    this.listar()
  }
}
</script>