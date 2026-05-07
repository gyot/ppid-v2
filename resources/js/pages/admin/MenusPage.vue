<template>
    <CrudResourcePage :config="menuConfig" />
</template>

<script setup>
import CrudResourcePage from '@/components/admin/CrudResourcePage.vue';
import { menuConfig } from '@/data/adminResources';
</script>
