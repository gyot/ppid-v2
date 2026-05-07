<template>
    <CrudResourcePage :config="categoryConfig" />
</template>

<script setup>
import CrudResourcePage from '@/components/admin/CrudResourcePage.vue';
import { categoryConfig } from '@/data/adminResources';
</script>
