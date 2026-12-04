<script setup>
import { Form, Head } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import Button from '@/components/ui/button/Button.vue';
import Card from '@/components/ui/card/Card.vue';
import CardContent from '@/components/ui/card/CardContent.vue';
import CardDescription from '@/components/ui/card/CardDescription.vue';
import CardHeader from '@/components/ui/card/CardHeader.vue';
import CardTitle from '@/components/ui/card/CardTitle.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import { update } from '@/routes/api/settings/password';

defineOptions({ layout: { breadcrumbs: [{ title: 'Settings' }, { title: 'Password' }] } });
defineProps({ passwordRules: { type: String, default: '' } });
</script>

<template>
    <Head title="Password settings" />
    <div class="mx-auto w-full max-w-5xl space-y-6 mt-10">
        <Heading title="Password" description="Choose a strong password to protect your account." />
        <Card>
            <CardHeader>
                <CardTitle>Change password</CardTitle>
                <CardDescription>Enter your current password, then choose and confirm a new one.</CardDescription>
            </CardHeader>
            <CardContent>
                <Form v-bind="update.form()" :reset-on-success="['current_password', 'password', 'password_confirmation']" class="max-w-xl space-y-5" v-slot="{ errors, processing, recentlySuccessful }">
                    <div class="grid gap-2">
                        <Label for="current_password">Current password</Label>
                        <Input id="current_password" name="current_password" type="password" autocomplete="current-password" required />
                        <InputError :message="errors.current_password" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="password">New password</Label>
                        <Input id="password" name="password" type="password" autocomplete="new-password" :passwordrules="passwordRules" required />
                        <InputError :message="errors.password" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="password_confirmation">Confirm new password</Label>
                        <Input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required />
                        <InputError :message="errors.password_confirmation" />
                    </div>
                    <div class="flex items-center gap-4">
                        <Button type="submit" :disabled="processing"><Spinner v-if="processing" />Update password</Button>
                        <p v-if="recentlySuccessful" class="text-sm text-muted-foreground" role="status">Password updated.</p>
                    </div>
                </Form>
            </CardContent>
        </Card>
    </div>
</template>
