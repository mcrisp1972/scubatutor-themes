import { addFilter } from '@wordpress/hooks';

addFilter(
	'blocks.registerBlockType',
	'capitola/heading_block_supports',
	( props, name ) => {
		if ( name !== 'core/heading' ) {
			return props;
		}

		const allowedVariations = props.variations?.filter( ( variation ) => {
			return variation.name !== 'stretchy-heading';
		} );

		return {
			...props,
			variations: allowedVariations,
			styles: [],
			supports: {
				...props.supports,
				align: [ 'wide' ],
				spacing: {
					...props.supports?.spacing,
					margin: [ 'top', 'bottom' ],
				},
			},
		};
	},
	900
);
