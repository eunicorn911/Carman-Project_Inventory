<script setup>
import { useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
  product: Object
});

const form = useForm({
  name: props.product.name,
  description: props.product.description || '',
  price: props.product.price,
  supplier_id: props.product.supplier_id
});

const submit = () => {
  form.put(`/products/${props.product.id}`);
};
</script>

<template>
  <div class="p-6 max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Edit Product</h1>
      <Link :href="route('products.index')" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
        Cancel
      </Link>
    </div>

    <form @submit.prevent="submit" class="space-y-6 bg-white p-8 rounded-xl shadow-lg border">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Product Name</label>
        <input v-model="form.name" type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
        <textarea v-model="form.description" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
      </div>

      <div class="grid grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Price</label>
          <input v-model="form.price" type="number" step="0.01" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Supplier ID</label>
          <input v-model="form.supplier_id" type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required />
        </div>
      </div>

      <div class="flex gap-4 pt-4">
        <button type="submit" :disabled="form.processing" class="flex-1 bg-green-600 text-white py-3 px-6 rounded-lg hover:bg-green-700 focus:ring-2 focus:ring-green-500 font-medium transition disabled:opacity-50">
          {{ form.processing ? 'Saving...' : 'Update Product' }}
        </button>
      </div>
    </form>
  </div>
</template>
