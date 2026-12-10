/*
 *                    ....
 *                  .:   '':.
 *                  ::::     ':..
 *                  ::.         ''..
 *       .:'.. ..':.:::'    . :.   '':.
 *      :.   ''     ''     '. ::::.. ..:
 *      ::::.        ..':.. .''':::::  .
 *      :::::::..    '..::::  :. ::::  :
 *      ::'':::::::.    ':::.'':.::::  :
 *      :..   ''::::::....':     ''::  :
 *      :::::.    ':::::   :     .. '' .
 *   .''::::::::... ':::.''   ..''  :.''''.
 *   :..:::'':::::  :::::...:''        :..:
 *   ::::::. '::::  ::::::::  ..::        .
 *   ::::::::.::::  ::::::::  :'':.::   .''
 *   ::: '::::::::.' '':::::  :.' '':  :
 *   :::   :::::::::..' ::::  ::...'   .
 *   :::  .::::::::::   ::::  ::::  .:'
 *    '::'  '':::::::   ::::  : ::  :
 *              '::::   ::::  :''  .:
 *               ::::   ::::    ..''
 *               :::: ..:::: .:''
 *                 ''''  '''''
 *
 *
 * AUTOMAD
 *
 * Copyright (c) 2021-2026 by Marc Anton Dahmen
 * https://marcdahmen.de
 *
 * See LICENSE.md for license information.
 */

/**
 * The enum with all classes used for HTML elements that are used by components.
 */
export const enum CSS {
	active = 'am-active',
	focus = 'am-focus',
	validate = 'am-validate',

	alert = 'am-c-alert',
	alertDanger = 'am-c-alert--danger',
	alertIcon = 'am-c-alert__icon',
	alertText = 'am-c-alert__text',

	badge = 'am-e-badge',
	badgeMuted = 'am-e-badge--muted',

	baseHomeH1 = 'am-e-base-home-h1',
	baseHomeH2 = 'am-e-base-home-h2',

	breadcrumbs = 'am-c-breadcrumbs',
	breadcrumbsItem = 'am-c-breadcrumbs__item',

	button = 'am-e-button',
	buttonDanger = 'am-e-button--danger',
	buttonPrimary = 'am-e-button--primary',
	buttonIcon = 'am-e-button--icon',
	buttonLoading = 'am-e-button--loading',
	buttonOutline = 'am-e-button--outline',

	card = 'am-c-card',
	cardHover = 'am-c-card--hover',
	cardActive = 'am-c-card--active',
	cardHeader = 'am-c-card__header',
	cardHeaderDropdown = 'am-c-card__header-dropdown',
	cardTeaser = 'am-c-card__teaser',
	cardTitle = 'am-c-card__title',
	cardDelete = 'am-c-card__delete',
	cardBody = 'am-c-card__body',
	cardBodyLarge = 'am-c-card__body--large',
	cardButtons = 'am-c-card__buttons',
	cardIcon = 'am-c-card__icon',
	cardIconNarrow = 'am-c-card__icon--narrow',
	cardState = 'am-c-card__state',
	cardForm = 'am-c-card__form',
	cardFormButtons = 'am-c-card__form-buttons',
	cardFooter = 'am-c-card__footer',
	cardList = 'am-c-card__list',
	cardListItem = 'am-c-card__list-item',
	cardListItemFaded = 'am-c-card__list-item--faded',

	checkbox = 'am-f-checkbox',

	codeEditor = 'am-f-code-editor',
	codeEditorStack = 'am-f-code-editor__stack',
	codeEditorHighlight = 'am-f-code-editor__highlight',
	codeEditorInput = 'am-f-code-editor__input',

	componentEditor = 'am-c-component-editor',
	componentEditorGhost = 'am-c-component-editor--ghost',
	componentEditorChosen = 'am-c-component-editor--chosen',
	componentEditorDrag = 'am-c-component-editor--drag',
	componentEditorHeader = 'am-c-component-editor__header',
	componentEditorName = 'am-c-component-editor__name',
	componentEditorTools = 'am-c-component-editor__tools',
	componentEditorHandle = 'am-c-component-editor__handle',
	componentEditorDetails = 'am-c-component-editor__details',
	componentEditorMain = 'am-c-component-editor__main',

	componentsStickySection = 'am-c-components__sticky-section',
	componentsHint = 'am-c-components__hint',

	contents = 'am-e-contents',

	customIconCheckbox = 'am-f-custom-icon-checkbox',

	cursorPointer = 'am-u-cursor-pointer',

	dashboardThemeToggle = 'am-c-dashboard-theme-toggle',
	dashboardThemeToggleButton = 'am-c-dashboard-theme-toggle__button',
	dashboardThemeToggleButtonActive = 'am-c-dashboard-theme-toggle__button--active',

	displayNone = 'am-u-display-none',
	displaySmall = 'am-u-display-small',
	displaySmallNone = 'am-u-display-small-none',
	displayMedium = 'am-u-display-medium',
	displayMediumNone = 'am-u-display-medium-none',
	displayLastNone = 'am-u-display-last-none',

	dropdown = 'am-c-dropdown',
	dropdownOpen = 'am-c-dropdown--open',
	dropdownRight = 'am-c-dropdown--right',
	dropdownContent = 'am-c-dropdown__content',
	dropdownDivider = 'am-c-dropdown__divider',
	dropdownItems = 'am-c-dropdown__items',
	dropdownItemsAutocomplete = 'am-c-dropdown__items--autocomplete',
	dropdownLink = 'am-c-dropdown__link',
	dropdownLabel = 'am-c-dropdown__label',

	dropdownArrow = 'am-e-dropdown-arrow',

	editorAiAssistance = 'am-c-editor-ai-assistance',
	editorAiAssistanceHidden = 'am-c-editor-ai-assistance--hidden',
	editorAiAssistancePending = 'am-c-editor-ai-assistance--pending',
	editorAiAssistanceToggle = 'am-c-editor-ai-assistance__toggle',
	editorAiAssistanceForm = 'am-c-editor-ai-assistance__form',
	editorAiAssistanceFormFooter = 'am-c-editor-ai-assistance__form-footer',
	editorAiAssistancePrompt = 'am-c-editor-ai-assistance__prompt',
	editorAiAssistanceSelection = 'am-c-editor-ai-assistance__selection',
	editorAiAssistanceSelect = 'am-c-editor-ai-assistance__select',
	editorAiAssistanceButton = 'am-c-editor-ai-assistance__button',
	editorAiAssistanceButtonDisabled = 'am-c-editor-ai-assistance__button--disabled',
	editorAiAssistanceSelectedEditor = 'am-c-editor-ai-assistance-selected-editor',
	editorAiAssistanceSelectedBlock = 'am-c-editor-ai-assistance-selected-block',

	editorBlockButtons = 'am-c-ed-bl-buttons',
	editorBlockButtonsEdit = 'am-c-ed-bl-buttons__edit',
	editorBlockButtonsButton = 'am-c-ed-bl-buttons__button',

	editorBlockCallout = 'am-c-ed-bl-callout',
	editorBlockCalloutTitle = 'am-c-ed-bl-callout__title',
	editorBlockCalloutText = 'am-c-ed-bl-callout__text',

	editorBlockComponent = 'am-c-ed-bl-component',
	editorBlockComponentDetails = 'am-c-ed-bl-component__details',
	editorBlockComponentSummary = 'am-c-ed-bl-component__summary',
	editorBlockComponentContent = 'am-c-ed-bl-component__content',
	editorBlockComponentOverlay = 'am-c-ed-bl-component__overlay',

	editorBlockDelimiter = 'am-c-ed-bl-delimiter',

	editorBlockEmbed = 'am-c-ed-bl-embed',

	editorBlockHeader = 'am-c-ed-bl-header',

	editorBlockImage = 'am-c-ed-bl-image',
	editorBlockImageButtons = 'am-c-ed-bl-image__buttons',

	editorBlockParagraph = 'am-c-ed-bl-paragraph',

	editorBlockQuote = 'am-c-ed-bl-quote',
	editorBlockQuoteText = 'am-c-ed-bl-quote__text',
	editorBlockQuoteCaption = 'am-c-ed-bl-quote__caption',

	editorBlockCollapsibleSection = 'am-c-ed-bl-collapsible-section',
	editorBlockCollapsibleSectionLabel = 'am-c-ed-bl-collapsible-section__label',
	editorBlockCollapsibleSectionEditor = 'am-c-ed-bl-collapsible-section__editor',

	editorBlockLayoutSection = 'am-c-ed-bl-layout-section',
	editorBlockLayoutSectionLabel = 'am-c-ed-bl-layout-section__label',
	editorBlockLayoutSectionToolbar = 'am-c-ed-bl-layout-section__toolbar',
	editorBlockLayoutSectionToolbarSection = 'am-c-ed-bl-layout-section__toolbar-section',
	editorBlockLayoutSectionEditor = 'am-c-ed-bl-layout-section__editor',
	editorBlockLayoutSectionRadios = 'am-c-ed-bl-layout-section__radios',
	editorBlockLayoutSectionRadio = 'am-c-ed-bl-layout-section__radio',
	editorBlockLayoutSectionRadioActive = 'am-c-ed-bl-layout-section__radio--active',
	editorBlockLayoutSectionStyles = 'am-c-ed-bl-layout-section__styles',
	editorBlockLayoutSectionStylesAreaTopLeft = 'am-c-ed-bl-layout-section__styles-area--top-left',
	editorBlockLayoutSectionStylesAreaTopRight = 'am-c-ed-bl-layout-section__styles-area--top-right',
	editorBlockLayoutSectionStylesAreaBottomLeft = 'am-c-ed-bl-layout-section__styles-area--bottom-left',
	editorBlockLayoutSectionStylesAreaBottomRight = 'am-c-ed-bl-layout-section__styles-area--bottom-right',

	editorBlockVideo = 'am-c-ed-bl-video',
	editorBlockVideoList = 'am-c-ed-bl-video__list',
	editorBlockVideoListItem = 'am-c-ed-bl-video__list-item',

	editorBlockTex = 'am-c-ed-bl-tex',
	editorBlockTexReadOnly = 'am-c-ed-bl-tex--readonly',
	editorBlockTexPlaceholder = 'am-c-ed-bl-tex--placeholder',

	editorTunesLayout = 'am-c-ed-tu-layout',
	editorTunesLayoutOption = 'am-c-ed-tu-layout__option',
	editorTunesLayoutOptionActive = 'am-c-ed-tu-layout__option--active',
	editorTunesAttributeBadges = 'am-c-ed-tu-attribute-badges',

	editorStyleBase = 'am-style',

	feedFieldSelect = 'am-c-feed-field-select',
	feedFieldSelectMuted = 'am-c-feed-field-select--muted',
	feedFieldSelectArrows = 'am-c-feed-field-select__arrows',
	feedFieldSelectItem = 'am-c-feed-field-select__item',
	feedFieldSelectItemGhost = 'am-c-feed-field-select__item--ghost',
	feedFieldSelectItemChosen = 'am-c-feed-field-select__item--chosen',
	feedFieldSelectItemDrag = 'am-c-feed-field-select__item--drag',

	field = 'am-c-field',
	fieldEnvDefined = 'am-c-field--env-defined',
	fieldLabel = 'am-c-field__label',

	filter = 'am-c-filter',
	filterInput = 'am-c-filter__input',
	filterKeyCombo = 'am-c-filter__key-combo',

	flex = 'am-u-flex',
	flexAlignBaseline = 'am-u-flex--align-baseline',
	flexAlignCenter = 'am-u-flex--align-center',
	flexAlignEnd = 'am-u-flex--align-end',
	flexColumn = 'am-u-flex--column',
	flexBetween = 'am-u-flex--between',
	flexCenter = 'am-u-flex--center',
	flexGap = 'am-u-flex--gap',
	flexGapLarge = 'am-u-flex--gap-large',
	flexWrap = 'am-u-flex--wrap',
	flexItemGrow = 'am-u-flex__item-grow',

	focalPoint = 'am-c-focal-point',
	focalPointWrapper = 'am-c-focal-point__wrapper',
	focalPointPicker = 'am-c-focal-point__picker',
	focalPointMarker = 'am-c-focal-point__marker',

	formGroup = 'am-f-group',
	formGroupItem = 'am-f-group__item',
	formGroupIcon = 'am-f-group__icon',

	grid = 'am-l-grid',
	gridAuto = 'am-l-grid--auto',

	iconText = 'am-c-icon-text',
	iconFixedWidth = 'am-u-icon-fixed-width',

	img = 'am-e-img',
	imgError = 'am-e-img__error',

	imageCollection = 'am-c-image-collection',
	imageCollectionGrid = 'am-c-image-collection__grid',
	imageCollectionItem = 'am-c-image-collection__item',
	imageCollectionItemDrag = 'am-c-image-collection__item--drag',
	imageCollectionItemGhost = 'am-c-image-collection__item--ghost',
	imageCollectionItemChosen = 'am-c-image-collection__item--chosen',
	imageCollectionImage = 'am-c-image-collection__image',
	imageCollectionDelete = 'am-c-image-collection__delete',
	imageCollectionAdd = 'am-c-image-collection__add',

	imageCollectionGroup = 'am-c-image-collection-group',

	imagePicker = 'am-c-image-picker',
	imagePickerItem = 'am-c-image-picker__item',
	imagePickerSelectButton = 'am-c-image-picker__select-button',

	imageSelect = 'am-c-image-select',
	imageSelectPreview = 'am-c-image-select__preview',
	imageSelectCombo = 'am-c-image-select__combo',

	input = 'am-f-input',
	inputTitle = 'am-f-input--title',
	inputTotp = 'am-f-input--totp',
	inputResetCode = 'am-f-input--reset-code',
	inputCombo = 'am-f-input-combo',
	inputComboColor = 'am-f-input-combo__color',
	inputComboButton = 'am-f-input-combo__button',

	keyCombo = 'am-e-key-combo',

	layoutCentered = 'am-l-centered',
	layoutCenteredWide = 'am-l-centered--wide',
	layoutCenteredNavbar = 'am-l-centered__navbar',
	layoutCenteredMain = 'am-l-centered__main',
	layoutCenteredContent = 'am-l-centered__content',

	layoutDashboard = 'am-l-dashboard',
	layoutDashboardNavbar = 'am-l-dashboard__navbar',
	layoutDashboardNavbarLeft = 'am-l-dashboard__navbar--left',
	layoutDashboardNavbarRight = 'am-l-dashboard__navbar--right',
	layoutDashboardSidebar = 'am-l-dashboard__sidebar',
	layoutDashboardSidebarNavbar = 'am-l-dashboard__sidebar-navbar',
	layoutDashboardSidebarOpen = 'am-body-sidebar-open',
	layoutDashboardSidebarBackdrop = 'am-l-dashboard__sidebar-backdrop',
	layoutDashboardMain = 'am-l-dashboard__main',
	layoutDashboardSection = 'am-l-dashboard__section',
	layoutDashboardSectionBreadcrumbs = 'am-l-dashboard__section--breadcrumbs',
	layoutDashboardSectionBreadcrumbsHidden = 'am-l-dashboard__section--breadcrumbs-hidden',
	layoutDashboardSectionSticky = 'am-l-dashboard__section--sticky',
	layoutDashboardContent = 'am-l-dashboard__content',
	layoutDashboardContentNarrow = 'am-l-dashboard__content--narrow',
	layoutDashboardContentRow = 'am-l-dashboard__content--row',
	layoutDashboardFooter = 'am-l-dashboard__footer',

	layoutInPage = 'am-l-inpage',
	layoutInPageNavbar = 'am-l-inpage__navbar',
	layoutInPageMain = 'am-l-inpage__main',
	layoutInPageContent = 'am-l-inpage__content',

	link = 'am-e-link',

	mdEditor = 'am-c-md-editor',
	mdEditorFocus = 'am-c-md-editor--focus',

	menu = 'am-c-menu',
	menuItem = 'am-c-menu__item',
	menuItemIcon = 'am-c-menu__item--icon',

	modal = 'am-c-modal',
	modalDialog = 'am-c-modal__dialog',
	modalDialogLarge = 'am-c-modal__dialog--large',
	modalDialogSmall = 'am-c-modal__dialog--small',
	modalDialogTotp = 'am-c-modal__dialog--totp',
	modalDialogFullscreen = 'am-c-modal__dialog--fullscreen',
	modalHeader = 'am-c-modal__header',
	modalClose = 'am-c-modal__close',
	modalBody = 'am-c-modal__body',
	modalFooter = 'am-c-modal__footer',
	modalFooterSticky = 'am-c-modal__footer--sticky',
	modalSpinner = 'am-c-modal__spinner',
	modalSpinnerIcon = 'am-c-modal__spinner-icon',
	modalSpinnerText = 'am-c-modal__spinner-text',

	modalField = 'am-c-modal-field',
	modalFieldHeader = 'am-c-modal-field__header',
	modalFieldToggle = 'am-c-modal-field__toggle',

	modalJumpbarInput = 'am-c-modal__jumpbar-input',
	modalJumpbarItems = 'am-c-modal__jumpbar-items',
	modalJumpbarLink = 'am-c-modal__jumpbar-link',
	modalJumpbarDivider = 'am-c-modal__jumpbar-divider',
	modalJumpbarDividerSystem = 'am-c-modal__jumpbar-divider-system',
	modalJumpbarDividerPackages = 'am-c-modal__jumpbar-divider-packages',

	nav = 'am-c-nav',
	navItem = 'am-c-nav__item',
	navItemActive = 'am-c-nav__item--active',
	navLabel = 'am-c-nav__label',
	navLink = 'am-c-nav__link',

	navbar = 'am-c-navbar',
	navbarItem = 'am-c-navbar__item',
	navbarItemGlyph = 'am-c-navbar__item--glyph',
	navbarGroup = 'am-c-navbar__group',

	notify = 'am-c-notify',
	notifyDanger = 'am-c-notify--danger',
	notifyNode = 'am-c-notify__node',
	notifyIcon = 'am-c-notify__icon',
	notifyText = 'am-c-notify__text',
	notifyClose = 'am-c-notify__close',

	numberUnit = 'am-f-number-unit',

	overflowHidden = 'am-u-overflow-hidden',

	platformSelect = 'am-f-platform-select',
	platformSelectOption = 'am-f-platform-select__option',
	platformSelectIcon = 'am-f-platform-select__icon',
	platformSelectActiveIcon = 'am-f-platform-select__active-icon',

	preview = 'am-c-preview',
	previewHeader = 'am-c-preview__header',
	previewActions = 'am-c-preview__actions',
	previewButton = 'am-c-preview__button',
	previewButtonActive = 'am-c-preview__button--active',
	previewFrame = 'am-c-preview__frame',
	previewGroup = 'am-c-preview__group',
	previewViewport = 'am-c-preview__viewport',
	previewViewportLoaded = 'am-c-preview__viewport--loaded',

	richText = 'am-e-rich-text',

	responsiveImageSettings = 'am-c-responsive-image-settings',
	responsiveImageSettingsAreaBreakpointsHelp = 'am-c-responsive-image-settings__area--breakpoints-help',
	responsiveImageSettingsAreaBreakpoints = 'am-c-responsive-image-settings__area--breakpoints',
	responsiveImageSettingsAreaFocalPointHelp = 'am-c-responsive-image-settings__area--focal-point-help',
	responsiveImageSettingsAreaFocalPoint = 'am-c-responsive-image-settings__area--focal-point',
	responsiveImageSettingsAreaPreview = 'am-c-responsive-image-settings__area--preview',
	responsiveImageSettingsPreview = 'am-c-responsive-image-settings__preview',
	responsiveImageSettingsPreviewItem = 'am-c-responsive-image-settings__preview-item',

	root = 'am-c-root',
	rootLoading = 'am-c-root--loading',
	rootPending = 'am-c-root--pending',

	select = 'am-f-select',
	selectInline = 'am-f-select--inline',

	spinner = 'am-c-spinner',

	switcherSection = 'am-c-switcher-section',
	switcherSectionActive = 'am-c-switcher-section--active',

	textActive = 'am-u-text-active',
	textDanger = 'am-u-text-danger',
	textLink = 'am-u-text-link',
	textMono = 'am-u-text-mono',
	textMuted = 'am-u-text-muted',
	textParagraph = 'am-u-text-paragraph',
	textLimitRows = 'am-u-text-limit-rows',
	textTruncateLeft = 'am-u-text-truncate-left',
	textWrapPretty = 'am-u-text-wrap-pretty',

	toggle = 'am-f-toggle',
	toggleButton = 'am-f-toggle--button',
	toggleLarge = 'am-f-toggle--large',
	toggleSelect = 'am-f-toggle--select',
	toggleOn = 'am-f-toggle--on',
	toggleOff = 'am-f-toggle--off',
	toggleDefaultOn = 'am-f-toggle--default-on',

	totp = 'am-c-totp',
	totpQr = 'am-c-totp__qr',
	totpSecret = 'am-c-totp__secret',

	tree = 'am-c-tree',
	treeCollapse = 'am-c-tree__collapse',
	treeLabel = 'am-c-tree__label',
	treeNode = 'am-c-tree__node',
	treeNodeDragging = 'am-c-tree__node--dragging',
	treeNodeDropAfter = 'am-c-tree__node--drop-after',
	treeNodeDropBefore = 'am-c-tree__node--drop-before',
	treeNodeDropInside = 'am-c-tree__node--drop-inside',
	treeNodeHover = 'am-c-tree__node--hover',
	treeSubnodes = 'am-c-tree__subnodes',

	upload = 'am-c-upload',
	uploadDropzone = 'am-c-upload__dropzone',
	uploadPreviews = 'am-c-upload__previews',

	userSelectNone = 'am-u-user-select-none',
}
