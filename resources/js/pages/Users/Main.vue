<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { users as usersIndex } from '@/routes/app';
import { useUserEditor } from '@/composables/useUserEditor';
import CenterModal from '@/components/ui/CenterModal.vue';
import UserEditor from '@/pages/Users/Partials/UserEditor.vue';
import UserTable from '@/pages/Users/Partials/UserTable.vue';

const props = defineProps({ users: { type: Object, required: true }, roles: Array, availablePermissions: Array, canManage: Boolean, filters: Object });
const searchTerm = ref(props.filters?.search ?? '');
const { editing, form, selectedRole, reset, edit, submit, deactivate } = useUserEditor(props.roles);
const updateFormField = (field, value) => { form[field] = value; };
const editorOpen = ref(false);
const openCreate = () => { reset(); editorOpen.value = true; };
const openEdit = (user) => { edit(user); editorOpen.value = true; };
const closeEditor = () => {
    if (form.processing) return;
    editorOpen.value = false;
    reset();
};
const save = () => submit(() => { editorOpen.value = false; });
const searchUsers = () => router.get(usersIndex().url, { search: searchTerm.value.trim() || undefined }, { preserveState: true, preserveScroll: true, replace: true });
</script>

<template>
    <Head title="Users" />
    <main class="mx-auto flex w-full max-w-[1440px] flex-col gap-6 p-4 md:p-8">
        <header class="space-y-1"><p class="text-sm text-muted-foreground">Access control</p><h1 class="text-2xl font-semibold tracking-tight">Users</h1><p class="text-sm text-muted-foreground">Role permissions and direct permissions are combined for each user.</p></header>
        <form class="flex flex-wrap gap-3" role="search" @submit.prevent="searchUsers">
            <input v-model="searchTerm" type="search" maxlength="100" placeholder="Search name or email" aria-label="Search users" class="h-11 min-w-56 flex-1 rounded-md border border-input bg-background px-3" />
            <button type="submit" class="h-11 rounded-md border border-border px-4 text-sm font-medium hover:bg-accent">Search</button>
        </form>
        <button v-if="canManage" type="button" class="h-11 self-start rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground" @click="openCreate">Add user</button>
        <UserTable :users="users" :can-manage="canManage" @edit="openEdit" @deactivate="deactivate" />
        <CenterModal
            :open="editorOpen"
            :title="editing ? 'Edit user' : 'Create user'"
            :description="editing ? 'Update the user account, assigned role, and direct permissions.' : 'Create an account and assign its role and permissions.'"
            size="xl"
            @update:open="(open) => open ? editorOpen = true : closeEditor()"
        >
            <UserEditor :form="form" :editing="editing" :roles="roles" :selected-role="selectedRole" :available-permissions="availablePermissions" @save="save" @cancel="closeEditor" @update:field="updateFormField" />
        </CenterModal>
    </main>
</template>
