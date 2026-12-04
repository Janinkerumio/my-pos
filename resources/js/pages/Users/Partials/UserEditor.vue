<script setup>
import SearchableSelect from '@/components/ui/SearchableSelect.vue';

defineProps({ form: { type: Object, required: true }, editing: { type: Object, default: null }, roles: Array, selectedRole: { type: Object, default: null }, availablePermissions: Array });
const emit = defineEmits(['save', 'cancel', 'update:field']);
const update = (field, value) => emit('update:field', field, value);
</script>

<template>
        <form class="grid gap-4 sm:grid-cols-2" @submit.prevent="$emit('save')">
            <label class="grid gap-2 text-sm">Name<input :value="form.name" @input="update('name', $event.target.value)" required class="h-11 rounded-md border border-input bg-background px-3" /><span v-if="form.errors.name" class="text-xs text-destructive">{{ form.errors.name }}</span></label>
            <label class="grid gap-2 text-sm">Email<input :value="form.email" @input="update('email', $event.target.value)" type="email" required class="h-11 rounded-md border border-input bg-background px-3" /><span v-if="form.errors.email" class="text-xs text-destructive">{{ form.errors.email }}</span></label>
            <label class="grid gap-2 text-sm">{{ editing ? 'New password (optional)' : 'Password' }}<input :value="form.password" @input="update('password', $event.target.value)" type="password" :required="!editing" minlength="12" autocomplete="new-password" class="h-11 rounded-md border border-input bg-background px-3" /><span v-if="form.errors.password" class="text-xs text-destructive">{{ form.errors.password }}</span></label>
            <label class="grid gap-2 text-sm">{{ editing ? 'New PIN (optional)' : 'PIN (optional)' }}<input :value="form.pin" @input="update('pin', $event.target.value)" type="password" inputmode="numeric" minlength="4" maxlength="8" pattern="[0-9]{4,8}" class="h-11 rounded-md border border-input bg-background px-3" /><span v-if="form.errors.pin" class="text-xs text-destructive">{{ form.errors.pin }}</span></label>
            <label class="grid gap-2 text-sm">Role<SearchableSelect :model-value="form.roles[0] || ''" :options="roles.map((role) => ({ value: role.name, label: role.name }))" placeholder="Select a role" search-placeholder="Search roles..." @update:model-value="update('roles', [$event])" /><span v-if="form.errors.roles" class="text-xs text-destructive">{{ form.errors.roles }}</span></label>
            <label v-if="editing" class="flex items-center gap-3 pt-7 text-sm"><input :checked="form.is_active" @change="update('is_active', $event.target.checked)" type="checkbox" class="size-4 accent-primary" />Account active</label>
            <fieldset v-if="selectedRole && selectedRole.permissions.length" class="grid gap-3 border-t border-border pt-4 sm:col-span-2">
                <legend class="px-1 text-sm font-medium">Direct permissions</legend><div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4"><label v-for="permission in availablePermissions" :key="permission" class="flex items-center gap-2 rounded-md border border-border px-3 py-2 text-xs"><input :checked="form.permissions.includes(permission)" @change="update('permissions', $event.target.checked ? [...form.permissions, permission] : form.permissions.filter((item) => item !== permission))" type="checkbox" :value="permission" class="size-4 accent-primary" />{{ permission }}</label></div><p v-if="form.errors.permissions" class="text-xs text-destructive">{{ form.errors.permissions }}</p>
            </fieldset>
            <div class="flex justify-end gap-2 border-t border-border pt-4 sm:col-span-2"><button type="button" class="h-11 rounded-md border border-border px-4 text-sm" :disabled="form.processing" @click="$emit('cancel')">Cancel</button><button class="h-11 rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground disabled:opacity-50" :disabled="form.processing">{{ form.processing ? 'Saving…' : (editing ? 'Save changes' : 'Create user') }}</button></div>
        </form>
</template>
