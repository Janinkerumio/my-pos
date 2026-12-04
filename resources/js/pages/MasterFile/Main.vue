<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { masterfile as masterfileIndex } from '@/routes/app';
import { useMasterFileEditor } from '@/composables/useMasterFileEditor';
import CenterModal from '@/components/ui/CenterModal.vue';
import TypeNavigation from '@/pages/MasterFile/Partials/TypeNavigation.vue';
import RecordTable from '@/pages/MasterFile/Partials/RecordTable.vue';
import RecordEditor from '@/pages/MasterFile/Modals/RecordEditor.vue';

const props = defineProps({ types: { type: Array, default: () => [] }, selectedType: { type: String, default: null } });
const { selectedKey, selected, columns, editing, form, beginCreate, beginEdit, cancel, submit, deactivate } = useMasterFileEditor(() => props.types, () => props.selectedType);
const updateFormField = (field, value) => { form[field] = value; };
const editorOpen = ref(false);
const openCreate = () => { beginCreate(); editorOpen.value = true; };
const openEdit = (record) => { beginEdit(record); editorOpen.value = true; };
const closeEditor = () => {
    if (form.processing) return;
    editorOpen.value = false;
    cancel();
};
const save = () => submit(() => { editorOpen.value = false; });
const changeType = (key) => {
    editorOpen.value = false;
    router.get(masterfileIndex().url, { type: key }, { preserveState: true, preserveScroll: true, replace: true });
};
</script>

<template>
    <Head title="Master File" />
    <main class="mx-auto flex w-full max-w-[1440px] flex-col gap-6 p-4 md:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4"><div class="space-y-1"><p class="text-sm text-muted-foreground">Configuration</p><h1 class="text-2xl font-semibold tracking-tight">Master File</h1></div><button v-if="selected?.canManage" type="button" class="h-11 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground" @click="openCreate">Add {{ selected.label }}</button></header>
        <div class="grid gap-6 lg:grid-cols-[220px_minmax(0,1fr)]">
            <TypeNavigation :types="types" :selected-key="selectedKey" @select="changeType" />
            <RecordTable :selected="selected" :columns="columns" @edit="openEdit" @deactivate="deactivate" />
        </div>
        <CenterModal
            v-if="selected?.canManage"
            :open="editorOpen"
            :title="editing ? `Edit ${selected.label}` : `Add ${selected.label}`"
            :description="editing ? 'Update this master file record.' : 'Add a new master file record.'"
            size="lg"
            @update:open="(open) => open ? editorOpen = true : closeEditor()"
        >
            <RecordEditor :selected="selected" :form="form" :editing="editing" @save="save" @cancel="closeEditor" @update:field="updateFormField" />
        </CenterModal>
        <p v-if="!selected" class="rounded-lg border border-border bg-card p-6 text-sm text-muted-foreground">You do not have access to any Master File categories.</p>
    </main>
</template>
