<template>
    <div v-if="show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-sm mx-4">
            <div class="text-center">
                <div class="text-green-500 text-5xl mb-4">✓</div>
                <h3 class="text-xl font-semibold mb-2">Бронирование успешно!</h3>
                <p class="text-gray-600 mb-4">Мы ждем вас в указанное время</p>
                <button
                    @click="$emit('close')"
                    class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600"
                >
                    OK
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    show: Boolean
})

defineEmits(['close'])
</script>