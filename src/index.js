import { registerBlockType } from '@wordpress/blocks';
import Edit from './edit';
import metadata from '../block.json';

registerBlockType(metadata.name, {
	edit: Edit,
	// Dynamic block: PHP renders the front end, so save() returns null.
	save: () => null,
});
