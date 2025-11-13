/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
 */
import { __ } from '@wordpress/i18n';

/**
 * React hook that is used to mark the block wrapper element.
 * It provides all the necessary props like the class name.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/#useblockprops
 */
import { useBlockProps, InspectorControls, InnerBlocks } from '@wordpress/block-editor';
import { PanelBody, TextControl, RangeControl, Button, ToggleControl } from '@wordpress/components';
import { useState } from '@wordpress/element';

/**
 * Lets webpack process CSS, SASS or SCSS files referenced in JavaScript files.
 * Those files can contain any CSS code that gets applied to the editor.
 *
 * @see https://www.npmjs.com/package/@wordpress/scripts#using-css
 */
import './editor.scss';

/**
 * The edit function describes the structure of your block in the context of the
 * editor. This represents what the editor will render when the block is used.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#edit
 *
 * @return {Element} Element to render.
 */
export default function Edit({ attributes, setAttributes }) {
	const { hasInitialContent, customCode, timeout } = attributes;
	const [newKey, setNewKey] = useState('');

	// Always show both slots in editor - toggle controls frontend rendering
	const TEMPLATE = [
		['core/group', {
			metadata: { name: 'initial-content' },
			className: 'konami-initial-slot',
			layout: { type: 'constrained' }
		}, [
			['core/paragraph', { placeholder: __('Add initial content (shown before code)...', 'konami-code-block') }]
		]],
		['core/group', {
			metadata: { name: 'revealed-content' },
			className: 'konami-revealed-slot',
			layout: { type: 'constrained' }
		}, [
			['core/paragraph', { placeholder: __('Add revealed content (shown after code is entered)...', 'konami-code-block') }]
		]]
	];

	const addKey = () => {
		if (newKey.trim()) {
			setAttributes({ customCode: [...customCode, newKey.trim()] });
			setNewKey('');
		}
	};

	const removeKey = (index) => {
		const newCode = [...customCode];
		newCode.splice(index, 1);
		setAttributes({ customCode: newCode });
	};

	const resetToDefault = () => {
		setAttributes({ customCode: [] });
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={__('Content Settings', 'konami-code-block')} initialOpen={true}>
					<ToggleControl
						label={__('Show initial content on frontend', 'konami-code-block')}
						help={hasInitialContent
							? __('Initial content will be displayed before the Konami code is entered.', 'konami-code-block')
							: __('Initial content will NOT be shown on the frontend. Nothing appears until the code is activated.', 'konami-code-block')
						}
						checked={hasInitialContent}
						onChange={(value) => setAttributes({ hasInitialContent: value })}
					/>
				</PanelBody>

				<PanelBody title={__('Konami Code Settings', 'konami-code-block')} initialOpen={false}>
					<p>{__('Leave empty to use the classic Konami code (↑↑↓↓←→←→BA).', 'konami-code-block')}</p>

					<div style={{ marginBottom: '16px' }}>
						<strong>{__('Custom Key Sequence:', 'konami-code-block')}</strong>
						{customCode.length > 0 ? (
							<div style={{ marginTop: '8px' }}>
								{customCode.map((key, index) => (
									<div key={index} style={{ display: 'flex', alignItems: 'center', marginBottom: '4px' }}>
										<span style={{ flex: 1, padding: '4px 8px', background: '#f0f0f0', borderRadius: '3px' }}>
											{index + 1}. {key}
										</span>
										<Button
											isDestructive
											isSmall
											onClick={() => removeKey(index)}
											style={{ marginLeft: '8px' }}
										>
											{__('Remove', 'konami-code-block')}
										</Button>
									</div>
								))}
								<Button isSecondary onClick={resetToDefault} style={{ marginTop: '8px' }}>
									{__('Reset to Classic Konami Code', 'konami-code-block')}
								</Button>
							</div>
						) : (
							<p style={{ marginTop: '8px', fontStyle: 'italic' }}>
								{__('Using classic Konami code', 'konami-code-block')}
							</p>
						)}
					</div>

					<div style={{ display: 'flex', gap: '8px' }}>
						<TextControl
							label={__('Add Key', 'konami-code-block')}
							value={newKey}
							onChange={setNewKey}
							placeholder={__('e.g., ArrowUp, a, Enter', 'konami-code-block')}
							help={__('Press Enter or click Add', 'konami-code-block')}
							onKeyDown={(e) => {
								if (e.key === 'Enter') {
									e.preventDefault();
									addKey();
								}
							}}
						/>
					</div>
					<Button isPrimary onClick={addKey} style={{ marginTop: '8px' }}>
						{__('Add Key to Sequence', 'konami-code-block')}
					</Button>

					<hr style={{ margin: '16px 0' }} />

					<RangeControl
						label={__('Timeout (ms)', 'konami-code-block')}
						value={timeout}
						onChange={(value) => setAttributes({ timeout: value })}
						min={500}
						max={5000}
						step={100}
						help={__('Time between key presses before resetting the sequence', 'konami-code-block')}
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...useBlockProps({ className: hasInitialContent ? '' : 'initial-content-disabled' }) }>
				<InnerBlocks
					template={TEMPLATE}
					templateLock={false}
				/>
			</div>
		</>
	);
}
