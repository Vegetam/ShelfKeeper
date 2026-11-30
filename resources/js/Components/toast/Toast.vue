<script setup>
import { computed, watch } from 'vue';
import IconError from './IconError.vue';
import IconSuccess from './IconSuccess.vue';
import IconWarning from './IconWarning.vue';

const TYPES = ['success', 'warning', 'error'];
const POSITIONS = ['bottom-left', 'bottom-right', 'top-left', 'top-right'];
const ICONS = { success: IconSuccess, warning: IconWarning, error: IconError };
const HIDE_AFTER_MS = 3000;

const props = defineProps({
    message: { type: String, required: true },
    title: { type: String, default: null },
    show: { type: Boolean, default: false },
    type: { type: String, default: 'success', validator: (value) => ['success', 'warning', 'error'].includes(value) },
    position: { type: String, default: 'bottom-right' },
});

const emit = defineEmits(['hide']);

let hideTimer = null;
watch(
    () => props.show,
    (show) => {
        clearTimeout(hideTimer);
        if (show) {
            hideTimer = setTimeout(() => emit('hide'), HIDE_AFTER_MS);
        }
    },
);

const kind = computed(() => (TYPES.includes(props.type) ? props.type : 'success'));
const position = computed(() => (POSITIONS.includes(props.position) ? props.position : 'bottom-right'));
const transitionName = computed(() => (position.value.endsWith('left') ? 'ltr' : 'rtl'));
const title = computed(() => props.title ?? kind.value.charAt(0).toUpperCase() + kind.value.slice(1));
</script>

<template>
    <transition :name="transitionName">
        <div v-show="show" class="toast" :class="[`toast-${kind}`, position]" role="status">
            <div class="toast-icon flex items-center justify-center">
                <component :is="ICONS[kind]" />
            </div>
            <div class="toast-content">
                <div class="toast-title">{{ title }}</div>
                <div class="toast-message">{{ message }}</div>
            </div>
            <button type="button" class="toast-button" aria-label="Close notification" @click="emit('hide')">&times;</button>
        </div>
    </transition>
</template>

<style scoped>
  .toast {
    width: 400px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    box-shadow: 1px 5px 10px -5px rgba(0, 0, 0, 0.2);
    position: relative;
  }
  
  .toast::before {
    content: "";
    width: 4px;
    height: 100%;
    position: absolute;
    top: 0;
    left: 0;
  }
  
  .toast-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    padding: 7px;
  }
  
  .toast-success .toast-icon svg {
    fill: #ecfdf5;
  }
  
  .toast-success {
    background: #ecfdf5;
  }
  
  .toast-success::before,
  .toast-success .toast-icon {
    background: #34d399;
  }
  
  .toast-warning .toast-icon svg {
    fill: #fffbeb;
  }
  
  .toast-warning {
    background: #fffbeb;
  }
  
  .toast-warning::before,
  .toast-warning .toast-icon {
    background: #f59e0b;
  }
  
  .toast-error .toast-icon svg {
    fill: #f3f2f2;
  }
  
  .toast-error {
    background: #fef2f2;
  }
  
  .toast-error::before,
  .toast-error .toast-icon {
    background: #ef4444;
  }
  
  .toast-content {
    flex-grow: 1;
    margin: 0 1rem;
  }
  
  .toast-title {
    font-weight: 700;
    margin-bottom: 0.5rem;
  }
  
  .toast-message {
    font-size: 14px;
    color: #6b7280;
  }
  
  .toast-button {
    width: 1.5em;
    height: 1.5em;
    border: none;
    padding: 0;
    color: #9ca3af;
    opacity: 0.7;
    background: transparent;
    cursor: pointer;
    font-size: 1.5em;
  }
  
  .toast-button:hover {
    opacity: 1;
  }
  
  .bottom-left {
    position: fixed;
    left: 2rem;
    bottom: 2rem;
  }
  .top-left {
    position: fixed;
    left: 2rem;
    top: 2rem;
  }
  .bottom-right {
    position: fixed;
    right: 2rem;
    bottom: 2rem;
  }
  .top-right {
    position: fixed;
    right: 2rem;
    top: 2rem;
  }
  .rtl-enter-active,
  .rtl-leave-active,
  .ltr-enter-active,
  .ltr-leave-active {
    transition: all 0.5s ease-in-out;
  }
  .rtl-enter-from,
  .rtl-leave-to {
    transform: translateX(100%);
  }
  .ltr-enter-from,
  .ltr-leave-to {
    transform: translateX(-100%);
  }
  .rtl-leave-to,
  .ltr-leave-to {
    opacity: 0;
  }
</style>