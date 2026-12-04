<script setup>
import { Form, Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { update } from '@/routes/password';
import InputError from '@/components/InputError.vue';
import Button from '@/components/ui/button/Button.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import Spinner from '@/components/ui/spinner/Spinner.vue';

defineOptions({
    layout: {
        title: 'Choose a new password',
        description: 'Use a strong password you do not use elsewhere.',
    },
});

const props = defineProps({
    token: { type: String, required: true },
    email: { type: String, required: true },
    passwordRules: { type: String, default: '' },
});
const emailValue = ref(props.email);
</script>

<template>
    <Head title="Reset password" />
    <Form v-bind="update.form()" :transform="(data) => ({ ...data, email: emailValue, token })" :reset-on-success="['password', 'password_confirmation']" class="space-y-5" v-slot="{ errors, processing }">
        <div class="grid gap-2">
            <Label for="email">Email address</Label>
            <Input id="email" v-model="emailValue" name="email" type="email" autocomplete="email" readonly />
            <InputError :message="errors.email" />
        </div>
        <div class="grid gap-2">
            <Label for="password">New password</Label>
            <Input id="password" name="password" type="password" autocomplete="new-password" :passwordrules="passwordRules" required autofocus />
            <InputError :message="errors.password" />
        </div>
        <div class="grid gap-2">
            <Label for="password_confirmation">Confirm new password</Label>
            <Input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required />
            <InputError :message="errors.password_confirmation" />
        </div>
        <Button type="submit" class="w-full" :disabled="processing"><Spinner v-if="processing" />Reset password</Button>
    </Form>
</template>
