<script setup>
import { Form, Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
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
import { update } from '@/routes/api/profile';

defineOptions({ layout: { breadcrumbs: [{ title: 'Settings' }, { title: 'Profile' }] } });
const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <Head title="Profile settings" />
    <div class="mx-auto w-full max-w-5xl space-y-6 mt-10">
        <Heading title="Profile" description="Update the name and email address associated with your account." />
        <Card>
            <CardHeader>
                <CardTitle>Personal information</CardTitle>
                <CardDescription>These details identify you in the POS workspace.</CardDescription>
            </CardHeader>
            <CardContent>
                <Form v-bind="update.form()" class="max-w-xl space-y-5" v-slot="{ errors, processing, recentlySuccessful }">
                    <div class="grid gap-2">
                        <Label for="name">Name</Label>
                        <Input id="name" name="name" :value="user.name" autocomplete="name" required autofocus />
                        <InputError :message="errors.name" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="email">Email address</Label>
                        <Input id="email" name="email" type="email" :value="user.email" autocomplete="email" required />
                        <InputError :message="errors.email" />
                    </div>
                    <div class="flex items-center gap-4">
                        <Button type="submit" :disabled="processing"><Spinner v-if="processing" />Save changes</Button>
                        <p v-if="recentlySuccessful" class="text-sm text-muted-foreground" role="status">Saved.</p>
                    </div>
                </Form>
            </CardContent>
        </Card>
    </div>
</template>
