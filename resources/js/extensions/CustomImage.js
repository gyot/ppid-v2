import Image from '@tiptap/extension-image';

const styleForImage = (attrs) => {
    const width = attrs.width || '100%';
    const align = attrs.align || 'center';
    const float = attrs.float || 'none';
    const styles = [`width:${width}`, 'max-width:100%', 'height:auto'];

    if (float === 'left' || float === 'right') {
        styles.push(`float:${float}`);
        styles.push(float === 'left' ? 'margin:0 1rem 1rem 0' : 'margin:0 0 1rem 1rem');
    } else {
        styles.push('display:block');

        if (align === 'center') {
            styles.push('margin:0 auto');
        } else if (align === 'right') {
            styles.push('margin-left:auto');
        } else {
            styles.push('margin-right:auto');
        }
    }

    return styles.join(';');
};

export default Image.extend({
    addAttributes() {
        return {
            ...this.parent?.(),
            width: {
                default: '100%',
                parseHTML: (element) => element.getAttribute('data-width') || element.getAttribute('width') || '100%',
            },
            align: {
                default: 'center',
                parseHTML: (element) => element.getAttribute('data-align') || 'center',
            },
            float: {
                default: 'none',
                parseHTML: (element) => element.getAttribute('data-float') || 'none',
            },
        };
    },

    addCommands() {
        return {
            ...this.parent?.(),
            updateImageAttributes:
                (attributes) =>
                ({ state, dispatch }) => {
                    const node = state.selection.node;

                    if (!node || node.type.name !== this.name) {
                        return false;
                    }

                    if (dispatch) {
                        dispatch(state.tr.setNodeMarkup(state.selection.from, undefined, {
                            ...node.attrs,
                            ...attributes,
                        }));
                    }

                    return true;
                },
        };
    },

    renderHTML({ HTMLAttributes }) {
        const attributes = {
            ...HTMLAttributes,
            'data-width': HTMLAttributes.width,
            'data-align': HTMLAttributes.align,
            'data-float': HTMLAttributes.float,
            style: styleForImage(HTMLAttributes),
        };

        return ['img', attributes];
    },
});
