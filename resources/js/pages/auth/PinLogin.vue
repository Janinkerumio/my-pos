<script setup>
import { Form, Head } from '@inertiajs/vue3';
import { store } from '@/routes/api/pin/login';
import InputError from '@/components/InputError.vue';
import Button from '@/components/ui/button/Button.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import Spinner from '@/components/ui/spinner/Spinner.vue';

defineOptions({ layout: { title: 'Cashier sign in', description: 'Sign in using your staff email and PIN.' } });
</script>

<template>
    <Head title="PIN sign in" />
    <Form v-bind="store.form()" class="space-y-5" v-slot="{ errors, processing }">
        <div class="grid gap-2"><Label for="email">Staff email</Label><Input id="email" name="email" type="email" autocomplete="username" required autofocus /><InputError :message="errors.email" /></div>
        <div class="grid gap-2"><Label for="pin">PIN</Label><Input id="pin" name="pin" type="password" inputmode="numeric" autocomplete="one-time-code" minlength="4" maxlength="8" pattern="[0-9]{4,8}" required /><InputError :message="errors.pin" /></div>
        <Button type="submit" class="w-full" :disabled="processing"><Spinner v-if="processing" />Sign in</Button>
    </Form>
</template>
