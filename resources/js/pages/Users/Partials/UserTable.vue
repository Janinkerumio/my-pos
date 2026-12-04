<script setup>
import ListPagination from '@/components/ListPagination.vue';

defineProps({ users: { type: Object, required: true }, canManage: Boolean });
defineEmits(['edit', 'deactivate']);
</script>

<template>
    <section class="overflow-hidden rounded-lg border border-border bg-card">
        <div class="border-b border-border px-5 py-4"><h2 class="font-semibold">Team accounts</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-muted/50 text-xs uppercase tracking-wide text-muted-foreground"><tr><th class="px-4 py-3">User</th><th class="px-4 py-3">Role</th><th class="px-4 py-3">Extra permissions</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y divide-border">
                    <tr v-for="user in users.data" :key="user.id">
                        <td class="px-4 py-3"><p class="font-medium">{{ user.name }}</p><p class="text-xs text-muted-foreground">{{ user.email }}</p></td><td class="px-4 py-3">{{ user.roles.join(', ') || 'No role' }}</td><td class="max-w-sm px-4 py-3 text-xs text-muted-foreground">{{ user.permissions.join(', ') || '—' }}</td><td class="px-4 py-3">{{ user.is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="space-x-3 whitespace-nowrap px-4 py-3"><template v-if="canManage"><button type="button" class="text-primary hover:underline" @click="$emit('edit', user)">Edit</button><button v-if="user.is_active" type="button" class="text-destructive hover:underline" @click="$emit('deactivate', user)">Deactivate</button></template><span v-else class="text-muted-foreground">View only</span></td>
                    </tr>
                    <tr v-if="users.data.length === 0"><td colspan="5" class="px-4 py-10 text-center text-muted-foreground">No users match this search.</td></tr>
                </tbody>
            </table>
        </div>
        <ListPagination :paginator="users" label="Users" />
    </section>
</template>
