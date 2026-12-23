import { InspectorControls, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { useSelect } from '@wordpress/data';
import {
	PanelBody,
	ToggleControl,
	TextControl,
	RadioControl,
	RangeControl,
	Spinner,
} from '@wordpress/components';
import {
	ImageSelect,
	LinkSelect,
	Repeater,
	repeaterOnChange,
	ColorThemePanel,
} from '@capitola/editor-controls';
import apiFetch from '@wordpress/api-fetch';
import { addQueryArgs } from '@wordpress/url';
import { useState, useEffect } from '@wordpress/element';

export function Edit( props ) {
	const { attributes, setAttributes } = props;
	const {
		logo,
		useLogoColor,
		showUtilityMenu,
		showAccountIcon,
		showCartIcon,
		showPhoneLink,
		utilityLinks,
		scrolledStyle,
		dropdownSpeed,
		colorTheme,
		isExample,
	} = attributes;

	const [ themeOptions ] = useState( null );

	const [ wooActive, setWooActive ] = useState( null );

	const imageObject = useSelect(
		( select ) => {
			return logo
				? select( 'core' ).getEntityRecord( 'postType', 'attachment', logo )
				: undefined;
		},
		[ logo ]
	);

	const scrolledStyleHelps = {
		'--sticky-nav': 'The nav will stick to the top of the page when scrolled.',
		'--shrink-utility': 'The utility menu will shrink when scrolled.',
		'--scroll-up-reveal': 'The nav will scroll into view when the page is scrolled up.',
	};

	const blockProps = useBlockProps( {
		className: 'alignfull',
		style: {
			'--wp--custom--nav--dropdown-speed': `${ dropdownSpeed }s --theme-${ colorTheme }`,
		},
	} );

	const { children, ...innerBlocksProps } = useInnerBlocksProps(
		{
			className: 'wp-block-capitola-nav__menu-items',
		},
		{
			defaultBlock: { name: 'capitola/nav-link' },
			template: [ [ 'capitola/nav-link' ] ],
			orientation: 'horizontal',
			allowedBlocks: [
				'capitola/nav-link',
				'capitola/nav-dropdown',
				'capitola/nav-mega-nav',
			],
			directInsert: true,
		}
	);

	useEffect( () => {
		apiFetch( {
			path: addQueryArgs( '/wp/v2/plugins', {
				search: 'woocommerce/woocommerce',
				status: 'active',
			} ),
		} ).then( ( result ) => {
			setWooActive( result.length > 0 ? true : false );
		} );
	}, [] );

	return (
		<div { ...blockProps }>
			<InspectorControls>
				<PanelBody title="Logo" initialOpen={ true }>
					<ImageSelect
						label="Nav Logo"
						value={ logo }
						onChange={ ( value ) => {
							setAttributes( { logo: value.id } );
						} }
					/>
					<ToggleControl
						label="Use Logo Colors"
						checked={ useLogoColor }
						onChange={ ( value ) => {
							setAttributes( { useLogoColor: value } );
						} }
						help="Retain the logo's colors."
					/>
				</PanelBody>
				<PanelBody title="Animations" initialOpen={ true }>
					<RadioControl
						label="Scrolled Style"
						selected={ scrolledStyle }
						options={ [
							{
								label: 'Sticky',
								value: '--sticky-nav',
							},
							{
								label: 'Shrink Utility',
								value: '--shrink-utility',
							},
							{
								label: 'Scroll Up Reveal',
								value: '--scroll-up-reveal',
							},
						] }
						onChange={ ( value ) => {
							setAttributes( { scrolledStyle: value } );
						} }
						help={ scrolledStyleHelps[ scrolledStyle ] }
					/>
					<RangeControl
						label="Dropdown Speed"
						value={ dropdownSpeed }
						onChange={ ( value ) => {
							setAttributes( { dropdownSpeed: value } );
						} }
						withInputField={ false }
						min={ 0.0 }
						max={ 0.5 }
						step={ 0.1 }
						showTooltip={ true }
						help="Reveal speed in fractions of a second. Does not apply to mobile."
					/>
				</PanelBody>
				<PanelBody title="Utility Icon Links" initialOpen={ true }>
					<ToggleControl
						label="Show Utility Menu"
						checked={ showUtilityMenu }
						onChange={ ( value ) => {
							setAttributes( {
								showUtilityMenu: value,
							} );
						} }
					/>
					{ showUtilityMenu &&
						( () => {
							if ( wooActive === null ) {
								return <Spinner />;
							} else if ( wooActive ) {
								return (
									<>
										<ToggleControl
											label="Show Account Link"
											checked={ showAccountIcon }
											onChange={ ( value ) => {
												setAttributes( {
													showAccountIcon: value,
												} );
											} }
										/>
										<ToggleControl
											label="Show Cart Link"
											checked={ showCartIcon }
											onChange={ ( value ) => {
												setAttributes( {
													showCartIcon: value,
												} );
											} }
											help="Cart link only shows if there are itemns in the cart."
										/>
									</>
								);
							}
							return <></>;
						} )() }
					{ showUtilityMenu && (
						<ToggleControl
							label="Show Phone Link"
							checked={ showPhoneLink }
							onChange={ ( state ) => {
								setAttributes( { showPhoneLink: state } );
							} }
							help={
								themeOptions?.capitola_contact.phone
									? ''
									: 'Link will not appear unless you enter a contact phone number in the theme options.'
							}
						/>
					) }
				</PanelBody>
				{ showUtilityMenu && (
					<PanelBody title="Utility Links" initialOpen={ false }>
						<Repeater
							props={ props }
							attribute="utilityLinks"
							label="Link"
							pluralLabel="Links"
							newObject={ {
								title: '',
								link: {},
							} }
							fields={ ( index ) => {
								const attribute = 'utilityLinks';
								return [
									<TextControl
										key="title"
										label="Link Text"
										value={ props.attributes.utilityLinks[ index ].title }
										onChange={ ( value ) => {
											repeaterOnChange(
												attribute,
												'title',
												value,
												index,
												props
											);
										} }
									/>,
									<LinkSelect
										key="link"
										label="Link"
										value={ props.attributes.utilityLinks[ index ].link }
										onChange={ ( value ) => {
											repeaterOnChange(
												attribute,
												'link',
												value,
												index,
												props
											);
										} }
										onRemove={ () => {
											repeaterOnChange( attribute, 'link', {}, index, props );
										} }
									/>,
								];
							} }
						/>
					</PanelBody>
				) }
				<ColorThemePanel props={ props } />
			</InspectorControls>
			<nav
				className={ `wp-block-capitola-nav__background is-layout-constrained has-global-padding --theme-${ colorTheme }` }
			>
				<div className="wp-block-capitola-nav__grid alignwide">
					{ imageObject !== undefined &&
						imageObject.mime_type.startsWith( 'image/svg' ) &&
						! useLogoColor && (
							<div
								className="wp-block-capitola-nav__logo --has-svg-mask"
								style={ {
									aspectRatio:
										imageObject.media_details.width +
										'/' +
										imageObject.media_details.height,
									maskImage: 'url(' + imageObject.source_url + ')',
									WebkitMaskImage: 'url(' + imageObject.source_url + ')',
								} }
							>
								<img
									src={ imageObject.source_url }
									className="custom-logo"
									alt=""
								/>
							</div>
						) }
					{ imageObject !== undefined && useLogoColor && (
						<div className="wp-block-capitola-nav__logo">
							<img src={ imageObject.source_url } className="custom-logo" alt="" />
						</div>
					) }
					{ ( isExample || ! logo ) && <div className="wp-block-capitola-nav__logo" /> }
					<div className="wp-block-capitola-nav__menu">
						{ showUtilityMenu && (
							<ul className="wp-block-capitola-nav__utility-menu">
								{ utilityLinks.map( ( item, index ) => {
									return (
										<li
											key={ index }
											className="wp-block-capitola-nav__utility-menu-item"
										>
											<div className="wp-block-capitola-nav__utility-menu-item-link">
												{ item.title }
											</div>
										</li>
									);
								} ) }
								{ wooActive && showAccountIcon && (
									<li className="wp-block-capitola-nav__utility-menu-item">
										<div className="wp-block-capitola-nav__utility-menu-item-link --account">
											Account
										</div>
									</li>
								) }
								{ wooActive && showCartIcon && (
									<li className="wp-block-capitola-nav__utility-menu-item">
										<div className="wp-block-capitola-nav__utility-menu-item-link --cart">
											Cart
										</div>
									</li>
								) }
								{ showPhoneLink && themeOptions?.capitola_contact.phone && (
									<li className="wp-block-capitola-nav__utility-menu-item">
										<div className="wp-block-capitola-nav__utility-menu-item-link --phone">
											{ themeOptions.capitola_contact.phone }
										</div>
									</li>
								) }
							</ul>
						) }
						<div { ...innerBlocksProps }>
							{ children }
							<div className="wp-block-capitola-nav__search-trigger" />
						</div>
					</div>
					<button className="wp-block-capitola-nav__hamburger" type="button">
						<div className="wp-block-capitola-nav__burger-line"></div>
						<div className="wp-block-capitola-nav__burger-line"></div>
						<div className="wp-block-capitola-nav__burger-line"></div>
					</button>
				</div>
			</nav>
		</div>
	);
}
