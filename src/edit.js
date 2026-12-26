import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl, ToggleControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

/**
 * Editor UI for the Latest Posts block.
 *
 * The block is dynamic: this component only collects settings in the
 * sidebar, and the actual post list is rendered by PHP
 * (guru_render_latest_posts_block) both here and on the front end.
 * That keeps one source of truth for the markup.
 */
export default function Edit({ attributes, setAttributes }) {
	const { postsToShow, showExcerpt } = attributes;
	const blockProps = useBlockProps();

	return (
		<>
			<InspectorControls>
				<PanelBody title={__('Post settings', 'guru-latest-posts')}>
					<RangeControl
						label={__('Number of posts', 'guru-latest-posts')}
						value={postsToShow}
						onChange={(value) =>
							setAttributes({ postsToShow: value })
						}
						min={1}
						max={12}
					/>
					<ToggleControl
						label={__('Show excerpt', 'guru-latest-posts')}
						checked={showExcerpt}
						onChange={(value) =>
							setAttributes({ showExcerpt: value })
						}
					/>
				</PanelBody>
			</InspectorControls>

			<div {...blockProps}>
				<ServerSideRender
					block="guru/latest-posts"
					attributes={attributes}
				/>
			</div>
		</>
	);
}
