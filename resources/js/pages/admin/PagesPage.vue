<template>
    <CrudResourcePage :config="pageConfig" />
</template>

<script setup>
import CrudResourcePage from '@/components/admin/CrudResourcePage.vue';
import { pageConfig } from '@/data/adminResources';
</script>
