<script setup>
import { Form, Head } from '@inertiajs/vue3';
import { store } from '@/routes/login';
import { login as pinLogin } from '@/routes/pin';
import { request as forgotPassword } from '@/routes/password';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import Button from '@/components/ui/button/Button.vue';
import Checkbox from '@/components/ui/checkbox/Checkbox.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import Spinner from '@/components/ui/spinner/Spinner.vue';

defineOptions({
    layout: {
        title: 'Log in to your account',
        description: 'Enter your email and password to continue.',
    },
});

defineProps({
    status: { type: String, default: '' },
    canResetPassword: { type: Boolean, default: false },
});
</script>

<template>
    <Head title="Log in" />
    <p v-if="status" class="rounded-md bg-primary/10 px-3 py-2 text-center text-sm font-medium text-primary">{{ status }}</p>

    <Form v-bind="store.form()" :reset-on-success="['password']" class="space-y-5" v-slot="{ errors, processing }">
        <div class="grid gap-2">
            <Label for="email">Email address</Label>
            <Input id="email" name="email" type="email" autocomplete="username" placeholder="name@example.com" required autofocus />
            <InputError :message="errors.email" />
        </div>
        <div class="grid gap-2">
            <div class="flex items-center justify-between gap-3">
                <Label for="password">Password</Label>
                <TextLink v-if="canResetPassword" :href="forgotPassword()" class="text-xs">Forgot password?</TextLink>
            </div>
            <Input id="password" name="password" type="password" autocomplete="current-password" placeholder="Password" required />
            <InputError :message="errors.password" />
        </div>
        <label class="flex items-center gap-2 text-sm text-muted-foreground">
            <Checkbox id="remember" name="remember" value="1" />
            Remember me
        </label>
        <Button type="submit" class="w-full" :disabled="processing">
            <Spinner v-if="processing" />
            Log in
        </Button>
    </Form>
    <p class="pt-2 text-center text-sm text-muted-foreground">
        Cashier terminal?
        <TextLink :href="pinLogin().url">Sign in with your PIN</TextLink>
    </p>
</template>
