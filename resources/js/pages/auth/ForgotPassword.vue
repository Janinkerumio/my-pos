<script setup>
import { Form, Head } from '@inertiajs/vue3';
import { email } from '@/routes/password';
import { login } from '@/routes';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import Button from '@/components/ui/button/Button.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import Spinner from '@/components/ui/spinner/Spinner.vue';

defineOptions({
    layout: {
        title: 'Reset your password',
        description: 'Enter your email address and we will send a reset link.',
    },
});

defineProps({ status: { type: String, default: '' } });
</script>

<template>
    <Head title="Forgot password" />
    <p v-if="status" class="rounded-md bg-primary/10 px-3 py-2 text-center text-sm font-medium text-primary">{{ status }}</p>
    <Form v-bind="email.form()" class="space-y-5" v-slot="{ errors, processing }">
        <div class="grid gap-2">
            <Label for="email">Email address</Label>
            <Input id="email" name="email" type="email" autocomplete="email" placeholder="name@example.com" required autofocus />
            <InputError :message="errors.email" />
        </div>
        <Button type="submit" class="w-full" :disabled="processing"><Spinner v-if="processing" />Send reset link</Button>
    </Form>
    <p class="text-center text-sm text-muted-foreground">Remembered your password? <TextLink :href="login()">Log in</TextLink></p>
</template>
