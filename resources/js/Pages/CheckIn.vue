<template>
  <div style="max-width: 400px; margin: 100px auto;">
    <h1>Gym Check-In</h1>

    <input
      type="text"
      v-model="code"
      placeholder="Enter member code"
      style="width: 100%; padding: 10px; margin-top: 10px;"
    />

    <button
      @click="checkIn"
      style="margin-top: 10px; padding: 10px; width: 100%;"
    >
      Check In
    </button>

    <p v-if="message" style="margin-top: 10px;">
      {{ message }}
    </p>

    <div v-if="member" style="margin-top: 10px; padding: 10px; border: 1px solid #ccc;">
      <h3>Member Information</h3>
      <p>Name: {{ member.name }}</p>
      <p>Status: {{ member.status }}</p>
      <p>Start Date: {{ member.start_date }}</p>
      <p>Subscription Expires At: {{ member.expires_at }}</p>
    </div>

    
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const code = ref('')
const message = ref('')
const member = ref(null)

defineProps({
  members: Array
})

function checkIn() {
  if (!code.value) {
    message.value = 'Please enter a code'
    return
  }

  message.value = 'Checking in...'
  member.value = null

  axios.post('/check-in', {
    code: code.value
  })
  .then(response => {
    message.value = response.data.message
    if (response.data.member) {
      member.value = response.data.member
    }
  })
  .catch(error => {
    message.value =
      error.response?.data?.message || 'Something went wrong'
  })
}
</script>