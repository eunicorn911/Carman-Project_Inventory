<script setup>
import { useForm, Link } from '@inertiajs/vue3';

const form = useForm({
  name: '',
  description: '',
  price: '',
  supplier_id: ''
});

const submit = () => {
  form.post('/products', {
    onSuccess: () => form.reset(),
  });
};
</script>

<template>
  <div class="p-6 max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Create New Product</h1>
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
        <button type="submit" :disabled="form.processing" class="flex-1 bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 font-medium transition disabled:opacity-50">
          {{ form.processing ? 'Creating...' : 'Create Product' }}
        </button>
      </div>
    </form>
  </div>
</template>
