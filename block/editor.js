import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
    PanelBody,
    TextControl,
    TextareaControl,
    Button,
    __experimentalDivider as Divider,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';
import metadata from './block.json';

registerBlockType( metadata.name, {
    edit: ( { attributes, setAttributes } ) => {
        const blockProps = useBlockProps( { className: 'nova-block-editor-wrap' } );

        const {
            sectorsTitle,
            sectorsBtnLabel,
            sectorsBtnUrl,
            insightsTitle,
            insightsSubtitle,
            insightsAllLabel,
            insightsAllUrl,
            quoteHeading,
            quoteBody,
            quoteAuthor,
            quoteImage,
            quoteBtnLabel,
            quoteBtnUrl,
            sectors,
            insights,
        } = attributes;

        const updateSector = ( index, value ) => {
            const updated = [ ...( sectors || [] ) ];
            updated[ index ] = { name: value };
            setAttributes( { sectors: updated } );
        };

        const addSector = () => {
            setAttributes( { sectors: [ ...( sectors || [] ), { name: '' } ] } );
        };

        const removeSector = ( index ) => {
            const updated = ( sectors || [] ).filter( ( _, i ) => i !== index );
            setAttributes( { sectors: updated } );
        };

        const updateInsight = ( index, field, value ) => {
            const updated = [ ...( insights || [] ) ];
            updated[ index ] = { ...updated[ index ], [ field ]: value };
            setAttributes( { insights: updated } );
        };

        const addInsight = () => {
            setAttributes( {
                insights: [
                    ...( insights || [] ),
                    { ins_image: '', ins_tag: '', ins_title: '', ins_url: '' },
                ],
            } );
        };

        const removeInsight = ( index ) => {
            const updated = ( insights || [] ).filter( ( _, i ) => i !== index );
            setAttributes( { insights: updated } );
        };

        return (
            <div { ...blockProps }>
                <InspectorControls>

                    { /* SECTORS */ }
                    <PanelBody title={ __( 'Sectors', 'nova-block' ) } initialOpen={ false }>
                        <TextControl
                            label={ __( 'Section Title', 'nova-block' ) }
                            value={ sectorsTitle }
                            onChange={ ( val ) => setAttributes( { sectorsTitle: val } ) }
                        />
                        <TextControl
                            label={ __( 'Button Label', 'nova-block' ) }
                            value={ sectorsBtnLabel }
                            onChange={ ( val ) => setAttributes( { sectorsBtnLabel: val } ) }
                        />
                        <TextControl
                            label={ __( 'Button URL', 'nova-block' ) }
                            value={ sectorsBtnUrl }
                            onChange={ ( val ) => setAttributes( { sectorsBtnUrl: val } ) }
                        />
                        <Divider />
                        <p style={ { fontSize: '12px', fontWeight: 600, marginBottom: '8px' } }>
                            { __( 'Sector List', 'nova-block' ) }
                        </p>
                        { ( sectors || [] ).map( ( sector, index ) => (
                            <div key={ index } style={ { display: 'flex', gap: '8px', marginBottom: '8px' } }>
                                <TextControl
                                    value={ sector.name }
                                    onChange={ ( val ) => updateSector( index, val ) }
                                    style={ { flex: 1 } }
                                />
                                <Button
                                    isDestructive
                                    variant="tertiary"
                                    onClick={ () => removeSector( index ) }
                                >
                                    { __( 'Remove', 'nova-block' ) }
                                </Button>
                            </div>
                        ) ) }
                        <Button variant="secondary" onClick={ addSector }>
                            { __( '+ Add Sector', 'nova-block' ) }
                        </Button>
                    </PanelBody>

                    { /* INSIGHTS */ }
                    <PanelBody title={ __( 'Insights', 'nova-block' ) } initialOpen={ false }>
                        <TextControl
                            label={ __( 'Section Title', 'nova-block' ) }
                            value={ insightsTitle }
                            onChange={ ( val ) => setAttributes( { insightsTitle: val } ) }
                        />
                        <TextControl
                            label={ __( 'Subtitle', 'nova-block' ) }
                            value={ insightsSubtitle }
                            onChange={ ( val ) => setAttributes( { insightsSubtitle: val } ) }
                        />
                        <TextControl
                            label={ __( 'Button Label', 'nova-block' ) }
                            value={ insightsAllLabel }
                            onChange={ ( val ) => setAttributes( { insightsAllLabel: val } ) }
                        />
                        <TextControl
                            label={ __( 'Button URL', 'nova-block' ) }
                            value={ insightsAllUrl }
                            onChange={ ( val ) => setAttributes( { insightsAllUrl: val } ) }
                        />
                        <Divider />
                        <p style={ { fontSize: '12px', fontWeight: 600, marginBottom: '8px' } }>
                            { __( 'Insight Cards', 'nova-block' ) }
                        </p>
                        { ( insights || [] ).map( ( ins, index ) => (
                            <div key={ index } style={ { border: '1px solid #ddd', padding: '12px', marginBottom: '12px' } }>
                                <TextControl
                                    label={ __( 'Tag', 'nova-block' ) }
                                    value={ ins.ins_tag }
                                    onChange={ ( val ) => updateInsight( index, 'ins_tag', val ) }
                                />
                                <TextControl
                                    label={ __( 'Title', 'nova-block' ) }
                                    value={ ins.ins_title }
                                    onChange={ ( val ) => updateInsight( index, 'ins_title', val ) }
                                />
                                <TextControl
                                    label={ __( 'Image URL', 'nova-block' ) }
                                    value={ ins.ins_image }
                                    onChange={ ( val ) => updateInsight( index, 'ins_image', val ) }
                                />
                                <TextControl
                                    label={ __( 'Link URL', 'nova-block' ) }
                                    value={ ins.ins_url }
                                    onChange={ ( val ) => updateInsight( index, 'ins_url', val ) }
                                />
                                <Button
                                    isDestructive
                                    variant="tertiary"
                                    onClick={ () => removeInsight( index ) }
                                >
                                    { __( 'Remove Card', 'nova-block' ) }
                                </Button>
                            </div>
                        ) ) }
                        <Button variant="secondary" onClick={ addInsight }>
                            { __( '+ Add Insight', 'nova-block' ) }
                        </Button>
                    </PanelBody>

                    { /* QUOTE */ }
                    <PanelBody title={ __( 'Quote', 'nova-block' ) } initialOpen={ false }>
                        <TextControl
                            label={ __( 'Heading', 'nova-block' ) }
                            value={ quoteHeading }
                            onChange={ ( val ) => setAttributes( { quoteHeading: val } ) }
                        />
                        <TextareaControl
                            label={ __( 'Body', 'nova-block' ) }
                            value={ quoteBody }
                            onChange={ ( val ) => setAttributes( { quoteBody: val } ) }
                        />
                        <TextControl
                            label={ __( 'Author', 'nova-block' ) }
                            value={ quoteAuthor }
                            onChange={ ( val ) => setAttributes( { quoteAuthor: val } ) }
                        />
                        <TextControl
                            label={ __( 'Image URL', 'nova-block' ) }
                            value={ quoteImage }
                            onChange={ ( val ) => setAttributes( { quoteImage: val } ) }
                        />
                        <TextControl
                            label={ __( 'Button Label', 'nova-block' ) }
                            value={ quoteBtnLabel }
                            onChange={ ( val ) => setAttributes( { quoteBtnLabel: val } ) }
                        />
                        <TextControl
                            label={ __( 'Button URL', 'nova-block' ) }
                            value={ quoteBtnUrl }
                            onChange={ ( val ) => setAttributes( { quoteBtnUrl: val } ) }
                        />
                    </PanelBody>

                </InspectorControls>

                <div className="nova-block-editor-wrap">
                    <div className="nb-editor-notice">
                        Nova Block — Edit content using the panel on the right. Preview updates automatically.
                    </div>
                    <ServerSideRender
                        block={ metadata.name }
                        attributes={ attributes }
                    />
                </div>
            </div>
        );
    },

    save: () => null,
} );