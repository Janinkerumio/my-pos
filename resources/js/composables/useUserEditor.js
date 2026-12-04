import { computed, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import UsersController from '@/actions/App/Http/Controllers/UsersController';
import { useConfirmation } from '@/composables/useConfirmation';

export function useUserEditor(roles) {
    const { confirm } = useConfirmation();
    const editing = ref(null);
    const form = useForm({ name: '', email: '', password: '', pin: '', roles: [], permissions: [], is_active: true });
    const selectedRole = computed(() => roles.find((role) => role.name === form.roles[0]));

    function reset() {
        editing.value = null;
        form.defaults({ name: '', email: '', password: '', pin: '', roles: [], permissions: [], is_active: true });
        form.reset();
    }

    function edit(user) {
        editing.value = user;
        form.defaults({ name: user.name, email: user.email, password: '', pin: '', roles: [...user.roles], permissions: [...user.permissions], is_active: user.is_active });
        form.reset();
    }

    function submit(onSuccess = () => {}) {
        const payload = { ...form.data() };
        const options = { onSuccess: () => { reset(); onSuccess(); } };
        if (editing.value) {
            if (!payload.password) delete payload.password;
            if (!payload.pin) delete payload.pin;
            form.transform(() => payload).put(UsersController.update.url(editing.value.id), options);
        } else {
            form.transform(() => payload).post(UsersController.store.url(), options);
        }
    }

    async function deactivate(user) {
        const confirmed = await confirm({
            title: 'Deactivate user?',
            description: `Deactivate ${user.name}? They will no longer be able to sign in.`,
            confirmText: 'Deactivate user',
            variant: 'destructive',
        });

        if (confirmed) router.patch(UsersController.deactivate.url(user.id));
    }

    return { editing, form, selectedRole, reset, edit, submit, deactivate };
}
