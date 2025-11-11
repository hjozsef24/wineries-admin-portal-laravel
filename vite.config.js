import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/scss/styles.scss',
                'resources/js/main.js',
                'resources/js/components/cultivationMethods.js',
                'resources/js/components/customAccordion.js',
                'resources/js/components/customDropdown.js',
                'resources/js/components/defaultFormControls.js',
                'resources/js/components/deleteUserModal.js',
                'resources/js/components/googleMaps.js',
                'resources/js/components/handleTabs.js',
                'resources/js/components/languagesModal.js',
                'resources/js/components/mobileMenu.js',
                'resources/js/components/openingHoursFormControls.js',
                'resources/js/components/passwordInputControls.js',
                'resources/js/components/removeUploadedFile.js',
                'resources/js/components/renderChipsFromCheckboxes.js',
                'resources/js/components/servicesFormControl.js',
                'resources/js/components/statisticsFormControl.js',
                'resources/js/components/timeTable.js',
                'resources/js/components/wineListModal.js',
            ],
            refresh: true,
        }),
    ],
});
