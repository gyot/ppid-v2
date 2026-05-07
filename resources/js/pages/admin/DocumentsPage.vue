<template>
    <CrudResourcePage :config="documentConfig" />
</template>

<script setup>
import CrudResourcePage from '@/components/admin/CrudResourcePage.vue';
import { documentConfig } from '@/data/adminResources';
</script>
