<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Members
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                

                <table class="min-w-full mt-6 bg-white border">
    <thead class="bg-gray-100">
        <tr>
            <th class="border px-4 py-2">ID</th>
            <th class="border px-4 py-2">Name</th>
            <th class="border px-4 py-2">Code</th>
            <th class="border px-4 py-2">Subscription</th>
            <th class="border px-4 py-2">Status</th>
            <th class="border px-4 py-2">Start Date</th>
            <th class="border px-4 py-2">Expires At</th>
            <th class="border px-4 py-2">Actions</th>
        </tr> 
    </thead>

    <tbody>
        <tr v-for="member in members" :key="member.id">
            <td class="border px-4 py-2">{{ member.id }}</td>
            <td class="border px-4 py-2">{{ member.name }}</td>
            <td class="border px-4 py-2">{{ member.unique_code }}</td>
            <td class="border px-4 py-2">{{ member.subscription_type }}</td>
            <td class="border px-4 py-2">{{ member.status }}</td>
            <td class="border px-4 py-2">{{ member.start_date }}</td>
            <td class="border px-4 py-2">{{ member.expires_at }}</td>
            <td class="border px-4 py-2"><DangerButton>Delete</DangerButton> <SecondaryButton>Edit</SecondaryButton></td>
        </tr>
    </tbody>
</table>

                
            </div>
        </div>
    </AuthenticatedLayout>
</template>
<script setup> 
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

import { Head } from '@inertiajs/vue3';
import { ref } from 'vue'
import axios from 'axios'
defineProps({
    members: Array
});
</script>