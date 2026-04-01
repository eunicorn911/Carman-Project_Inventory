<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  products: Array
});
</script>

<template>
  <div class="p-8 bg-gray-900 text-white min-h-screen">
    <h1 class="text-3xl font-bold mb-6">Products</h1>
    
    <table class="w-full border-collapse">
      <thead>
        <tr class="border-b border-gray-700 text-left">
          <th class="p-3">Product</th>
          <th class="p-3">Price</th>
          <th class="p-3">Stock</th>
          <th class="p-3">Supplier</th>
          <th class="p-3 text-center">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="product in products" :key="product.id" class="border-b border-gray-800 hover:bg-gray-800">
          <td class="p-3">
            <div class="font-bold">{{ product.name }}</div>
            <div class="text-sm text-gray-400">{{ product.description }}</div>
          </td>
          <td class="p-3">${{ product.price }}</td>
          <td class="p-3">{{ product.inventory?.quantity || 0 }}</td>
          <td class="p-3">{{ product.supplier?.name }}</td>
          <td class="p-3">
            <div class="flex justify-center gap-4">
              <button class="text-blue-400 hover:underline">View</button>
              <Link :href="`/products/${product.id}/edit`" class="text-yellow-400 hover:underline">Edit</Link>
              <button class="text-red-500 hover:underline">Delete</button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3' // Import Link for SPA navigation
defineProps({ products: Array })
</script>