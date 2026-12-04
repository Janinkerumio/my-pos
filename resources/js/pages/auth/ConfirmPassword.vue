<script setup>
import { Form, Head } from '@inertiajs/vue3';
import { store } from '@/routes/password/confirm';
import InputError from '@/components/InputError.vue';
import Button from '@/components/ui/button/Button.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import Spinner from '@/components/ui/spinner/Spinner.vue';

defineOptions({
    layout: {
        title: 'Confirm your password',
        description: 'This protected action needs your password to continue.',
    },
});
</script>

<template>
    <Head title="Confirm password" />
    <Form v-bind="store.form()" class="space-y-5" v-slot="{ errors, processing }">
        <div class="grid gap-2">
            <Label for="password">Password</Label>
            <Input id="password" name="password" type="password" autocomplete="current-password" required autofocus />
            <InputError :message="errors.password" />
        </div>
        <Button type="submit" class="w-full" :disabled="processing"><Spinner v-if="processing" />Confirm password</Button>
    </Form>
</template>
