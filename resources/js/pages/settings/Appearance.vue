<script setup>
import { Head } from '@inertiajs/vue3';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import Heading from '@/components/Heading.vue';
import PalettePicker from '@/components/PalettePicker.vue';
import Card from '@/components/ui/card/Card.vue';
import CardContent from '@/components/ui/card/CardContent.vue';
import CardDescription from '@/components/ui/card/CardDescription.vue';
import CardHeader from '@/components/ui/card/CardHeader.vue';
import CardTitle from '@/components/ui/card/CardTitle.vue';

defineOptions({ layout: { breadcrumbs: [{ title: 'Settings' }, { title: 'Appearance' }] } });
</script>

<template>
    <Head title="Appearance settings" />
    <div class="mx-auto w-full max-w-5xl space-y-6 mt-10">
        <Heading title="Appearance" description="Choose how the POS looks on this device." />
        <Card>
            <CardHeader>
                <CardTitle>Appearance mode</CardTitle>
                <CardDescription>Choose light, dark, or follow your operating system setting.</CardDescription>
            </CardHeader>
            <CardContent>
                <AppearanceTabs />
            </CardContent>
        </Card>
        <Card>
            <CardHeader>
                <CardTitle>Color palettes</CardTitle>
                <CardDescription>Pick from 24 palettes. Your choice is saved on this device and works with light and dark mode.</CardDescription>
            </CardHeader>
            <CardContent>
                <PalettePicker />
            </CardContent>
        </Card>
    </div>
</template>
