import { computed, ref, watch } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import MasterFileController from '@/actions/App/Http/Controllers/MasterFileController';
import { useConfirmation } from '@/composables/useConfirmation';

export function useMasterFileEditor(types, selectedType) {
    const { confirm } = useConfirmation();
    const getTypes = typeof types === 'function' ? types : () => types;
    const getSelectedType = typeof selectedType === 'function' ? selectedType : () => selectedType;
    const selectedKey = ref(getSelectedType() ?? getTypes()[0]?.key ?? null);
    const selected = computed(() => getTypes().find((type) => type.key === selectedKey.value));
    const columns = computed(() => Object.keys(selected.value?.records?.data?.[0] ?? selected.value?.fields ?? {}).filter((key) => !['created_at', 'updated_at'].includes(key)));
    const editing = ref(null);
    const form = useForm({});

    watch(getSelectedType, (key) => {
        selectedKey.value = key ?? getTypes()[0]?.key ?? null;
        editing.value = null;
        form.reset();
    });

    function selectType(key) {
        selectedKey.value = key;
        editing.value = null;
        form.reset();
    }

    function beginCreate() {
        editing.value = null;
        form.defaults(Object.fromEntries(Object.keys(selected.value.fields).map((field) => [field, field === 'is_inclusive' ? true : ''])));
        form.reset();
    }

    function beginEdit(record) {
        editing.value = record;
        form.defaults(Object.fromEntries(Object.keys(selected.value.fields).map((field) => [field, record[field] ?? ''])));
        form.reset();
    }

    function cancel() {
        editing.value = null;
        form.reset();
        form.clearErrors();
    }

    function submit(onSuccess = () => {}) {
        const options = { onSuccess: () => { cancel(); onSuccess(); } };
        if (editing.value) form.put(MasterFileController.update.url({ type: selected.value.key, id: editing.value.id }), options);
        else form.post(MasterFileController.store.url(selected.value.key), options);
    }

    async function deactivate(record) {
        const confirmed = await confirm({
            title: 'Deactivate record?',
            description: `Deactivate ${record.name}?`,
            confirmText: 'Deactivate record',
            variant: 'destructive',
        });

        if (confirmed) router.patch(MasterFileController.deactivate.url({ type: selected.value.key, id: record.id }));
    }

    return { selectedKey, selected, columns, editing, form, selectType, beginCreate, beginEdit, cancel, submit, deactivate };
}
