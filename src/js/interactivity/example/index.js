import { store, getContext } from '@wordpress/interactivity';

store( 'aldiaz-shop/example', {
	actions: {
		toggle() {
			const context = getContext();
			context.isOpen = ! context.isOpen;
		},
	},
} );
