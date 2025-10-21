<template>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-4xl mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Бронирование услуг</h1>

            <div v-if="step === 1" class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Выберите услугу</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div
                        v-for="service in services"
                        :key="service.id"
                        class="border rounded-lg p-4 hover:border-blue-500 cursor-pointer"
                        @click="selectService(service)"
                    >
                        <h3 class="font-semibold">{{ service.title }}</h3>
                        <p class="text-sm text-gray-600">
                            {{ formatTime(service.time_from) }} - {{ formatTime(service.time_to) }}
                        </p>
                        <div class="mt-2">
                            <div
                                v-for="variant in service.variants"
                                :key="variant.id"
                                class="text-sm text-gray-700"
                            >
                                {{ variant.duration_in_minutes }} мин - {{ variant.price }} руб.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="step === 2" class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex items-center mb-4">
                    <button @click="step = 1" class="text-blue-600 hover:text-blue-800 mr-4">
                        ← Назад
                    </button>
                    <h2 class="text-xl font-semibold">Выберите дату и время</h2>
                </div>

                <div class="mb-6">
                    <h3 class="font-semibold mb-2">{{ selectedService.title }}</h3>
                    <select v-model="selectedVariantId" class="border rounded p-2 w-full">
                        <option
                            v-for="variant in selectedService.variants"
                            :key="variant.id"
                            :value="variant.id"
                        >
                            {{ variant.duration_in_minutes }} минут - {{ variant.price }} руб.
                        </option>
                    </select>
                </div>

                <div class="mb-6">
                    <h3 class="font-semibold mb-4">Текущая неделя</h3>
                    <div class="grid grid-cols-7 gap-2">
                        <div
                            v-for="day in weekDays"
                            :key="day.date"
                            :class="[
                                'text-center p-3 rounded cursor-pointer border',
                                selectedDate === day.date ? 'bg-blue-500 text-white' : 'bg-white hover:bg-gray-50'
                            ]"
                            @click="selectDate(day.date)"
                        >
                            <div class="font-semibold">{{ day.dayName }}</div>
                            <div class="text-sm">{{ day.date }}</div>
                        </div>
                    </div>
                </div>

                <div v-if="selectedDate && availableSlots.length > 0">
                    <h3 class="font-semibold mb-4">Доступное время на {{ selectedDate }}</h3>
                    <div class="grid grid-cols-4 gap-2">
                        <button
                            v-for="slot in availableSlots"
                            :key="slot"
                            @click="selectTime(slot)"
                            class="bg-green-500 text-white p-3 rounded hover:bg-green-600"
                        >
                            {{ slot }}
                        </button>
                    </div>
                </div>

                <div v-else-if="selectedDate" class="text-gray-500 text-center py-4">
                    Нет доступных слотов на выбранную дату
                </div>
            </div>

            <div v-if="step === 3" class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center mb-4">
                    <button @click="step = 2" class="text-blue-600 hover:text-blue-800 mr-4">
                        ← Назад
                    </button>
                    <h2 class="text-xl font-semibold">Данные для бронирования</h2>
                </div>

                <form @submit.prevent="submitBooking">
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Услуга:</label>
                        <p class="font-semibold">{{ selectedService.title }} - {{ selectedVariant.duration_in_minutes }} минут</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Дата и время:</label>
                        <p class="font-semibold">{{ selectedDate }} в {{ selectedTime }}</p>
                    </div>

                    <div class="mb-4">
                        <label for="client_name" class="block text-gray-700 mb-2">Имя:</label>
                        <input
                            type="text"
                            id="client_name"
                            v-model="form.client_name"
                            required
                            class="border rounded p-2 w-full"
                        >
                    </div>

                    <div class="mb-4">
                        <label for="client_phone" class="block text-gray-700 mb-2">Телефон:</label>
                        <input
                            type="tel"
                            id="client_phone"
                            v-model="form.client_phone"
                            required
                            class="border rounded p-2 w-full"
                        >
                    </div>

                    <button
                        type="submit"
                        :disabled="loading"
                        class="bg-blue-500 text-white p-3 rounded hover:bg-blue-600 disabled:opacity-50 w-full"
                    >
                        {{ loading ? 'Бронируем...' : 'Забронировать' }}
                    </button>
                </form>
            </div>
        </div>

        <SuccessModal
            :show="showSuccessModal"
            @close="resetBooking"
        />
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import axios from 'axios'
import SuccessModal from './SuccessModal.vue'

const props = defineProps({
    services: Array
})

const step = ref(1)
const selectedService = ref(null)
const selectedVariantId = ref(null)
const selectedDate = ref(null)
const selectedTime = ref(null)
const availableSlots = ref([])
const loading = ref(false)
const showSuccessModal = ref(false)

const form = ref({
    client_name: '',
    client_phone: ''
})

const weekDays = computed(() => {
    const days = []
    const today = new Date()
    const startOfWeek = new Date(today)
    startOfWeek.setDate(today.getDate() - today.getDay() + 1)

    for (let i = 0; i < 7; i++) {
        const date = new Date(startOfWeek)
        date.setDate(startOfWeek.getDate() + i)

        days.push({
            date: date.toISOString().split('T')[0],
            dayName: ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'][i]
        })
    }

    return days
})

const selectedVariant = computed(() => {
    if (!selectedService.value || !selectedVariantId.value) return null
    return selectedService.value.variants.find(v => v.id === selectedVariantId.value)
})

function formatTime(time) {
    return time.substring(0, 5)
}

function selectService(service) {
    selectedService.value = service
    selectedVariantId.value = service.variants[0]?.id || null
    step.value = 2
}

function selectDate(date) {
    selectedDate.value = date
    loadAvailableSlots()
}

function selectTime(time) {
    selectedTime.value = time
    step.value = 3
}

async function loadAvailableSlots() {
    if (!selectedDate.value || !selectedVariantId.value) return

    try {
        const response = await axios.get('/available-slots', {
            params: {
                service_variant_id: selectedVariantId.value,
                date: selectedDate.value
            }
        })

        availableSlots.value = response.data.slots
    } catch (error) {
        console.error('Ошибка загрузки слотов:', error)
        availableSlots.value = []

        if (error.response?.data?.errors) {
            const errors = Object.values(error.response.data.errors).flat()
            alert(errors.join('\n'))
        }
    }
}

async function submitBooking() {
    loading.value = true

    try {
        const response = await axios.post('/bookings', {
            service_variant_id: selectedVariantId.value,
            date: selectedDate.value,
            time: selectedTime.value,
            ...form.value
        })

        if (response.data.success) {
            showSuccessModal.value = true
        } else {
            alert(response.data.message)
        }
    } catch (error) {
        if (error.response?.data?.errors) {
            const errors = Object.values(error.response.data.errors).flat()
            alert(errors.join('\n'))
        } else if (error.response?.data?.message) {
            alert(error.response.data.message)
        } else {
            alert('Произошла ошибка при бронировании')
        }
        console.error(error)
    } finally {
        loading.value = false
    }
}

function resetBooking() {
    step.value = 1
    selectedService.value = null
    selectedVariantId.value = null
    selectedDate.value = null
    selectedTime.value = null
    availableSlots.value = []
    form.value = {
        client_name: '',
        client_phone: ''
    }
    showSuccessModal.value = false

    router.visit('/')
}

watch(selectedVariantId, () => {
    if (selectedDate.value) {
        loadAvailableSlots()
    }
})
</script>