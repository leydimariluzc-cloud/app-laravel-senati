<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import { Pencil, Plus, Save, SquareX, Trash } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { onMounted, ref } from 'vue';

const categorias = ref([]);
const miNombre = ref('');
const mostrarModal = ref(false);

const formulario = ref({
    nombre: '',
    descripcion: '',
});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Categoria',
        href: dashboard().url,
    },
];

const listarCategoria = async () => {
    try {
        const respuesta = await axios.get('/categoria-data');
        if (respuesta.data.Success) {
            categorias.value = respuesta.data.holi;
            miNombre.value = respuesta.data.nombre;
        }
    } catch (error) {
        console.error("Error al listar categorías:", error);
    }
};

const abrirModal = () => {
    formulario.value = { nombre: '', descripcion: '' };
    mostrarModal.value = true;
};

const cerrarModal = () => {
    mostrarModal.value = false;
};

const enviarFormulario = async () => {
    try {
        const respuesta = await axios.post('/categoria-data', formulario.value);

        if (respuesta.data.Success) {
            Swal.fire({
                icon: "success",
                title: "Categoría registrada",
                text: "La categoría se guardó correctamente."
            });

            cerrarModal();
            listarCategoria();
        }
    } catch (error) {
        console.error("Error al enviar formulario:", error);
    }
};

const eliminarCategoria = async (id: number) => {
    Swal.fire({
        title: "¿Estás seguro?",
        text: "No podrás revertir esto",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar"
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const respuesta = await axios.delete(`/categoria-data/${id}`);

                Swal.fire({
                    title: "Eliminado",
                    text: "La categoría se eliminó correctamente",
                    icon: "success"
                });

                if (respuesta.data.Success) {
                    listarCategoria();
                }
            } catch (error) {
                console.error("Error al eliminar la categoría:", error);
            }
        }
    });
};

onMounted(listarCategoria);
</script>


<template>
    <Head title="Gestion Categoria" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col items-center justify-center">
            <p class="text-9x1 text-purple-300">GESTIÓN CATEGORÍA 😎</p>

            <small>{{ miNombre }}</small>
        </div>
        <div>
            <a
                class="group relative inline-flex items-center overflow-hidden rounded-sm border border-current px-8 py-3 text-purple-900"
                href="#"
                @click.prevent="abrirModal"
            >
                <span
                    class="absolute -start-full transition-all group-hover:start-4"
                >
                    Abrir
                    <Plus />
                </span>

                <span
                    class="text-sm font-medium transition-all group-hover:ms-4"
                >
                    <Plus />
                </span>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table
                class="min-w-full divide-y-2 divide-gray-200 dark:divide-gray-700"
            >
                <thead class="ltr:text-left rtl:text-right">
                    <tr class="*:font-medium *:text-gray-900 dark:*:text-white">
                        <th class="px-3 py-2 whitespace-nowrap">nombre</th>
                        <th class="px-3 py-2 whitespace-nowrap">descripcion</th>
                        <th class="px-3 py-2 whitespace-nowrap">estados</th>
                        <th class="px-3 py-2 whitespace-nowrap">opciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <tr
                        v-for="item in categorias"
                        :key="item.id"
                        class="*:text-gray-900 *:first:font-medium dark:*:text-white"
                    >
                        <td class="px-3 py-2 whitespace-nowrap">
                            {{ item.nombre }}
                        </td>
                        <td class="px-3 py-2 whitespace-nowrap">
                            {{ item.descripcion }}
                        </td>
                        <td class="px-3 py-2 whitespace-nowrap">
                            {{ item.estados }}
                        </td>
                        <td class="px-3 py-2 whitespace-nowrap">
                            <div class="flex flex-row gap-4">
                                <a
                                    class="inline-block rounded-sm border border-current px-8 py-3 text-sm font-medium text-purple-600 transition hover:scale-110 hover:rotate-2"
                                    @click=""
                                    href="#"
                                >
                                    <Pencil />
                                </a>

                                <a
                                    class="inline-block rounded-sm border border-current px-8 py-3 text-sm font-medium text-purple-600 transition hover:scale-110 hover:rotate-2"
                                    href="#"
                                    @click="eliminarCategoria(item.id)"
                                >
                                    <Trash />
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- modal registro categoria -->

        <div
            class="fixed inset-0 z-50 grid place-content-center bg-black/50 p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modalTitle"
            v-if="mostrarModal"
        >
            <div
                class="w-full max-w-md rounded-lg bg-white p-6 shadow-lg dark:bg-gray-900"
            >
                <h2
                    id="modalTitle"
                    class="text-xl font-bold text-gray-900 sm:text-2xl dark:text-white"
                >
                    Registrio Categoria
                </h2>
                <form class="mt-4" @submit.prevent="enviarFormulario">
                    <div>
                        <label for="nombre_categoria">
                            <span
                                class="text-sm font-medium text-gray-700 dark:text-gray-200"
                            >
                                Nombre Categoria
                            </span>

                            <input
                                type="text"
                                id="nombre_categoria"
                                v-model="formulario.nombre"
                                class="mt-0.5 w-full rounded border-gray-300 p-1 shadow-sm sm:text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                            />
                        </label>
                    </div>
                    <div>
                        <label for="descripcion">
                            <span
                                class="text-sm font-medium text-gray-700 dark:text-gray-200"
                            >
                                Descripción
                            </span>

                            <input
                                type="text"
                                id="descripcion"
                                v-model="formulario.descripcion"
                                class="mt-0.5 w-full rounded border-gray-300 p-1 shadow-sm sm:text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                            />
                        </label>
                    </div>

                    <label for="Confirm" class="mt-4 block">
                        <span
                            class="text-sm font-medium text-gray-700 dark:text-gray-200"
                        >
                            Please type "Confirm" to complete action
                        </span>
                        <input
                            type="text"
                            id="Confirm"
                            class="mt-0.5 w-full rounded border-gray-300 shadow-sm sm:text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                        />
                    </label>
                </form>
                <footer class="mt-6 flex justify-end gap-2">
                    <button
                        type="button"
                        class="flex items-center justify-center gap-2 rounded bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                        @click="cerrarModal"
                    >
                        <SquareX /> Cancelar
                    </button>

                    <button
                        type="button"
                        @click="enviarFormulario"
                        class="flex items-center justify-center gap-2 rounded bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                    >
                        <Save /> Guardar
                    </button>
                </footer>
            </div>
        </div>
    </AppLayout>
</template>
