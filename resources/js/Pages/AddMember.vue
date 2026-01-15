<template>
  <AuthenticatedLayout>
    <div style="max-width: 400px; margin: 100px auto;">
    <h2>Add New Member</h2>

    <input
      type="text"
      v-model="name"
      placeholder="Member name"
      style="width: 100%; padding: 10px; margin-top: 10px;"
    />

    <input
      type="text"
      v-model="uniqueCode"
      placeholder="Unique code"
      style="width: 100%; padding: 10px; margin-top: 10px;"
    />

    <select v-model="subscriptionType"
      style="width: 100%; padding: 10px; margin-top: 10px;">
      <option value="">Select subscription</option>
      <option value="1_month">1 Month</option>
      <option value="3_months">3 Months</option>
      <option value="9_months">9 Months</option>
      <option value="1_year">1 Year</option>
    </select>
    

    <input type="date" v-model="startDate" style="width: 100%; padding: 10px; margin-top: 10px;" />


    <button
      @click="addMember"
      style="width: 100%; padding: 10px; margin-top: 10px;"
    >
      Add Member
    </button>

    <p v-if="message" style="margin-top: 10px;">
      {{ message }}
    </p>

    

  </div>
  </AuthenticatedLayout>
  
 
  
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

import { ref } from 'vue'
import axios from 'axios'

const name = ref('')
const uniqueCode = ref('')
const message = ref('')
const subscriptionType = ref('')
const startDate = ref(new Date().toISOString().substr(0, 10))

async function addMember() {
  if (!name.value || !uniqueCode.value) {
    message.value = 'All fields are required'
    return
  }

  try {
    const response = await axios.post('/members/create', {
      name: name.value,
      unique_code: uniqueCode.value,
      subscription_type: subscriptionType.value,
      start_date: startDate.value
    })

    message.value = response.data.message

    // clear inputs
    name.value = ''
    uniqueCode.value = ''
  } catch (error) {
    message.value = error.response?.data?.message || 'Error adding member'
  }
}
</script>
