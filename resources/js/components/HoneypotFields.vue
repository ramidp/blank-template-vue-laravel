<script setup>
import { onMounted } from 'vue';

/**
 * Hidden anti-spam fields for every public form.
 * Pass the useForm() object: it must include `website` and `form_started_at`.
 */
const props = defineProps({
    form: { type: Object, required: true },
});

onMounted(() => {
    // Time trap: the server rejects forms sent less than 3 seconds after this
    props.form.form_started_at = Date.now();
});
</script>

<template>
    <div class="honeypot" aria-hidden="true">
        <label>
            Leave this field empty
            <input v-model="form.website" type="text" name="website" tabindex="-1" autocomplete="off" />
        </label>
        <input v-model="form.form_started_at" type="hidden" name="form_started_at" />
    </div>
</template>
