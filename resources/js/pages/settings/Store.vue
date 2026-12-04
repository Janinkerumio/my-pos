<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import CenterModal from '@/components/ui/CenterModal.vue';
import storeProfileApi from '@/routes/api/settings/store-profile';

defineOptions({ layout: { breadcrumbs: [{ title: 'Settings' }, { title: 'Store profile' }] } });
const props = defineProps({ store: { type: Object, required: true } });
const editOpen = ref(false);
const form = useForm({
    name: props.store.name ?? '',
    address: props.store.address ?? '',
    operation_started_at: props.store.operation_started_at ?? '',
    owner_name: props.store.owner_name ?? '',
});
const openEditor = () => {
    form.defaults({
        name: props.store.name ?? '',
        address: props.store.address ?? '',
        operation_started_at: props.store.operation_started_at ?? '',
        owner_name: props.store.owner_name ?? '',
    }).reset().clearErrors();
    editOpen.value = true;
};
const closeEditor = () => {
    if (!form.processing) editOpen.value = false;
};
const save = () => form.patch(storeProfileApi.update().url, {
    preserveScroll: true,
    onSuccess: () => { editOpen.value = false; },
});
const displayDate = (value) => value
    ? new Intl.DateTimeFormat('en-PH', { dateStyle: 'long' }).format(new Date(`${value}T00:00:00`))
    : 'Not set';
</script>

<template>
    <Head title="Store profile settings" />
    <main class="mx-auto flex w-full max-w-5xl flex-1 flex-col gap-6 p-4 pt-8 md:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-sm text-muted-foreground">Settings</p>
                <h1 class="text-2xl font-semibold tracking-tight">Store profile</h1>
                <p class="text-sm text-muted-foreground">This information is used on the printed receipt. The owner name is kept in settings only.</p>
            </div>
            <button type="button" class="h-10 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground" @click="openEditor">Edit store information</button>
        </header>

        <section class="overflow-hidden rounded-xl border border-border bg-card">
            <div class="border-b border-border px-5 py-4">
                <h2 class="font-semibold">Receipt information</h2>
                <p class="mt-1 text-sm text-muted-foreground">Store name, address, and operating start date appear on receipts.</p>
            </div>
            <dl class="grid gap-5 p-5 sm:grid-cols-2">
                <div class="space-y-1"><dt class="text-sm text-muted-foreground">Store name</dt><dd class="font-medium">{{ store.name || 'Not set' }}</dd></div>
                <div class="space-y-1"><dt class="text-sm text-muted-foreground">Date operations started</dt><dd class="font-medium">{{ displayDate(store.operation_started_at) }}</dd></div>
                <div class="space-y-1 sm:col-span-2"><dt class="text-sm text-muted-foreground">Store address</dt><dd class="whitespace-pre-line font-medium">{{ store.address || 'Not set' }}</dd></div>
                <div class="space-y-1 sm:col-span-2"><dt class="text-sm text-muted-foreground">Owner</dt><dd class="font-medium">{{ store.owner_name || 'Not set' }}</dd><p class="text-xs text-muted-foreground">The owner name is not printed on receipts.</p></div>
            </dl>
        </section>
    </main>

    <CenterModal :open="editOpen" title="Edit store information" description="Update the business details used by the receipt print form." size="lg" @update:open="(open) => open ? editOpen = true : closeEditor()">
        <form class="flex flex-col gap-4" @submit.prevent="save">
            <label class="grid gap-2 text-sm font-medium">Store name<input v-model="form.name" required maxlength="160" autocomplete="organization" class="h-11 rounded-md border border-input bg-background px-3" /><span v-if="form.errors.name" class="font-normal text-destructive">{{ form.errors.name }}</span></label>
            <label class="grid gap-2 text-sm font-medium">Store address<textarea v-model="form.address" required maxlength="1000" rows="3" autocomplete="street-address" class="rounded-md border border-input bg-background px-3 py-2" /><span v-if="form.errors.address" class="font-normal text-destructive">{{ form.errors.address }}</span></label>
            <label class="grid gap-2 text-sm font-medium">Date operations started<input v-model="form.operation_started_at" required type="date" :max="new Date().toISOString().slice(0, 10)" class="h-11 rounded-md border border-input bg-background px-3" /><span v-if="form.errors.operation_started_at" class="font-normal text-destructive">{{ form.errors.operation_started_at }}</span></label>
            <label class="grid gap-2 text-sm font-medium">Owner name<input v-model="form.owner_name" required maxlength="160" autocomplete="name" class="h-11 rounded-md border border-input bg-background px-3" /><span v-if="form.errors.owner_name" class="font-normal text-destructive">{{ form.errors.owner_name }}</span><span class="font-normal text-muted-foreground">For internal store settings only; this is omitted from the receipt.</span></label>
            <div class="flex justify-end gap-2 border-t border-border pt-4"><button type="button" class="h-10 rounded-md border border-border px-4 text-sm" :disabled="form.processing" @click="closeEditor">Cancel</button><button type="submit" class="h-10 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground disabled:opacity-50" :disabled="form.processing">{{ form.processing ? 'Saving…' : 'Save changes' }}</button></div>
        </form>
    </CenterModal>
</template>
