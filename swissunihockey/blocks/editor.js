
(function (wp) {
    'use strict';

    const h = wp.element.createElement;
    const { SelectControl, TextControl } = wp.components;

    const config = {
        'uniho-club-games': ['club-id', 'season'],
        'uniho-club-team-games': ['club-id', 'season', 'page-size'],
        'uniho-team-games': ['team-id', 'season', 'page-size'],
        'uniho-league-games': ['team-id', 'game-class', 'league', 'season', 'group'],
        'uniho-ranking': ['team-id', 'season', 'league', 'game-class', 'group', 'view'],
        'uniho-mobiliar-topscorer': ['season', 'club-id', 'view-type'],
        'uniho-teams': ['team-id', 'mode', 'season', 'club-id', 'league', 'game-class'],
        'uniho-team': ['team-id'],
        'uniho-team-players': ['team-id'],
        'uniho-team-statistics': ['team-id'],
        'uniho-team-visitors': ['team-id', 'season', 'league', 'game-class']
    };

    const names = [
        'Vereinsspiele',
        'Teamspiele nach Verein',
        'Teamspiele',
        'Ligaspiele',
        'Rangliste',
        'Mobiliar Topscorer',
        'Teamübersicht',
        'Teamdetails',
        'Spielerliste',
        'Teamstatistiken',
        'Zuschauerstatistiken'
    ];

    wp.blocks.registerBlockType('swissunihockey/web-components', {

        keywords: [
            'swissunihockey',
            'swiss unihockey',
            'swissunihockey web components',
            'unihockey',
            'floorball',
            'web components',
            'rangliste',
            'spielplan',
            'resultate',
            'topscorer',
            'statistiken',
            'ranking',
            'fixtures',
            'standings'
        ],

        edit: function (props) {

            const { component, values } = props.attributes;
            const blockProps = wp.blockEditor.useBlockProps();

            return h(
                'div',
                blockProps,

                h('h3', null, 'Swissunihockey Web Components'),

                h(SelectControl, {
                    label: 'Web Component',
                    value: component,

                    options: Object.keys(config).map((key, i) => ({
                        label: names[i],
                        value: key
                    })),

                    onChange: key => props.setAttributes({
                        component: key,
                        values: key === 'uniho-teams'
                            ? { mode: 'by_club' }
                            : {}
                    })
                }),

                ...(config[component] || []).map(key =>
                    h(TextControl, {
                        key: key,
                        label: key,
                        value: values[key] || '',

                        help: key === 'season'
                            ? 'Leer = Standardsaison'
                            : key === 'mode'
                                ? 'z. B. by_club'
                                : undefined,

                        onChange: value => props.setAttributes({
                            values: {
                                ...values,
                                [key]: value
                            }
                        })
                    })
                ),

                h('p', null,
                    h('a', {
                        href: 'https://www.swissunihockey.ch/de/administration/services/vereins-ids-finder-fuer-web-component/',
                        target: '_blank',
                        rel: 'noopener noreferrer'
                    }, 'Vereins- und Team-IDs finden')
                ),

                h(
                    'p',
                    null,
                    'Die Web Component wird in der Seitenvorschau und auf der veröffentlichten Seite angezeigt.'
                )
            );
        },

        save: function () {
            return null;
        }
    });

})(window.wp);
