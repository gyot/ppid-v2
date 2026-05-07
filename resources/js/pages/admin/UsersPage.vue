<template>
    <CrudResourcePage :config="userConfig" />
</template>

<script setup>
import CrudResourcePage from '@/components/admin/CrudResourcePage.vue';
import { userConfig } from '@/data/adminResources';
</script>
