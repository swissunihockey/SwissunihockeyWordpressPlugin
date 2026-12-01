
(function (wp) {
    'use strict';

    if (!wp || !wp.data || !wp.domReady) {
        return;
    }

    wp.domReady(function () {

        const requiredBlocks = [
            'swissunihockey/web-components',
            'core/shortcode'
        ];

        let updating = false;

        function enableBlocks() {

            if (updating) {
                return;
            }

            const editor = wp.data.select('core/block-editor');

            if (!editor || !editor.getSettings) {
                return;
            }

            const settings = editor.getSettings();

            if (!settings || !Array.isArray(settings.allowedBlockTypes)) {
                return;
            }

            const allowedBlocks = settings.allowedBlockTypes;

            const missingBlocks = requiredBlocks.filter(
                block => !allowedBlocks.includes(block)
            );

            if (missingBlocks.length === 0) {
                return;
            }

            updating = true;

            try {
                wp.data.dispatch('core/block-editor').updateSettings({
                    allowedBlockTypes: [
                        ...new Set([
                            ...allowedBlocks,
                            ...missingBlocks
                        ])
                    ]
                });
            } finally {
                updating = false;
            }
        }

        wp.data.subscribe(enableBlocks, 'core/block-editor');

        enableBlocks();
    });

})(window.wp);
